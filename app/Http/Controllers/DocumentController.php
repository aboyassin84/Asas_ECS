<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\DocumentReceipt;
use App\Models\Notification;
use App\Models\Reply;
use App\Models\Template;
use App\Models\DocumentAttachment;
use App\Http\Controllers\Documents\HrDocumentController;
use App\Http\Controllers\Documents\MemoController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

use Illuminate\Support\Str;

class DocumentController extends Controller
{

    // قائمة الوثائق الصادر
    public function sent(Request $request)
    {
        $query = Document::where('sender_id', Auth::id())
            ->where('type', 'صادر')
            ->with(['template', 'template.documentType', 'receipts']);

        // فلتر التاريخ
        $dateFrom = Carbon::parse($request->input('date_from', now()->startOfMonth()))->startOfDay();
        $dateTo = Carbon::parse($request->input('date_to', now()))->endOfDay();
        $query->whereBetween('issued_at', [$dateFrom, $dateTo]);

        // فلتر المستلم
        if ($request->filled('recipient')) {
            $query->whereJsonUser('recipient_ids', $request->input('recipient'));
        }

        $documents = $query->orderBy('created_at', 'desc')->get();

        // جلب قائمة المستلمين المحتملين (لعرضهم في الفلتر)
        $recipientIds = Document::where('sender_id', Auth::id())
            ->where('type', 'صادر')
            ->pluck('recipient_ids')
            ->flatten()
            ->unique()
            ->filter()
            ->map('intval');

        $recipients = User::whereIn('id', $recipientIds)->where('status', 'active')->get();

        return view('documents.sent', compact('documents', 'recipients'));
    }

   public function show(Document $document)
{
    $category = $document->category;
    $title = $document->title;

    if ($category === 'موارد بشرية') {

        if (str_contains($title, 'تعيين')) {
            return app(HrDocumentController::class)->showHiring($document);

        } elseif (str_contains($title, 'إنهاء خدمة') || str_contains($title, 'إخلاء طرف')) {
            return app(HrDocumentController::class)->showEndOfService($document);

        } elseif (str_contains($title, 'إذن انصراف')) {
            return app(HrDocumentController::class)->showPermission($document);

        } elseif (str_contains($title, 'رجوع للعمل')) {
            // 👈 الحالة الجديدة: مستندات "عودة عمل"
            return $this->showDefault($document);
        }

    } elseif ($category === 'عام') {
        return app(MemoController::class)->showMemo($document);
    }

    // صفحة افتراضية (fallback)
    return view('documents.show_default', compact('document'));
}




    // توليد الرقم التسلسلي
    private function generateDocumentNumber($type, $branch = null)
    {
        $prefix = $type === 'صادر' ? 'S' : 'I';
        $branchCode = $branch ? strtoupper(substr($branch, 0, 3)) . '-' : '';
        $year = now()->year;
        $last = Document::where('document_number', 'like', "{$prefix}-{$branchCode}{$year}-%")
            ->orderBy('id', 'desc')
            ->first();

        $number = $last ? (int)explode('-', $last->document_number)[3] + 1 : 1;
        return sprintf("%s-%s%s-%05d", $prefix, $branchCode, $year, $number);
    }

   public function inbox(Request $request)
{
    $userId = Auth::id();

    // ١. الوثائق المرسلة إليك كمستلم أساسي (بما فيها ما أرسلته لنفسك)
    $documentIdsFromReceipts = DocumentReceipt::where('user_id', $userId)
        ->where(function ($q) {
            $q->where('recipient_type', 'to')
                ->orWhereNull('recipient_type');
        })
        ->pluck('document_id');

    $documentIdsAsRecipient = Document::whereJsonUser('recipient_ids', $userId)->pluck('id');

    // ٢. الردود الموجهة إليك تحديدًا
    $documentIdsFromReplies = Reply::whereJsonUser('recipient_ids', $userId)
        ->where('user_id', '!=', $userId)
        ->pluck('document_id')
        ->unique();

    $allDocumentIds = $documentIdsFromReceipts
        ->merge($documentIdsAsRecipient)
        ->merge($documentIdsFromReplies)
        ->unique();

    $query = Document::whereIn('id', $allDocumentIds)
        ->with(['sender', 'receipts', 'replies', 'replies.user']);

    // فلتر التاريخ
    $dateFrom = Carbon::parse($request->input('date_from', now()->startOfMonth()))->startOfDay();
    $dateTo = Carbon::parse($request->input('date_to', now()))->endOfDay();
    $query->whereBetween('issued_at', [$dateFrom, $dateTo]);

    // فلتر المرسل
    if ($request->filled('sender')) {
        $query->where('sender_id', $request->input('sender'));
    }

    $documents = $query->orderBy('issued_at', 'desc')->get();

    // جلب قائمة المرسلين المحتملين
    $senderIds = Document::whereIn('id', $allDocumentIds)->pluck('sender_id')->unique();
    $senders = User::whereIn('id', $senderIds)->where('status', 'active')->get();

    $unreadDocuments = Notification::where('user_id', $userId)
        ->where('type', 'document_received')
        ->whereNull('read_at')
        ->count();

    $unreadReplies = Notification::where('user_id', $userId)
        ->where('type', 'reply_received')
        ->whereNull('read_at')
        ->count();

    return view('documents.inbox', compact('documents', 'unreadDocuments', 'unreadReplies', 'senders'));
}

    public function print(Document $document)
    {
        return view('documents.print', compact('document'));
    }

    public function archive()
    {
        $userId = Auth::id();

        $documents = Document::onlyTrashed()
            ->where(function ($query) use ($userId) {
                $query->where('sender_id', $userId)
                    ->orWhereHas('receipts', function ($receipts) use ($userId) {
                        $receipts->where('user_id', $userId);
                    });
            })
            ->with(['sender', 'receipts', 'replies'])
            ->orderByDesc('deleted_at')
            ->get();

        $senders = User::whereIn('id', $documents->pluck('sender_id')->unique())->where('status', 'active')->get();
        $unreadDocuments = 0;
        $unreadReplies = 0;

        return view('documents.inbox', compact('documents', 'unreadDocuments', 'unreadReplies', 'senders'));
    }
    


    public function showDefault(Document $document)
    {
        $this->authorizeAccess($document);
        return view('documents.show_return_to_work', compact('document'));
    }

// دالة مساعدة للتحقق من الصلاحية وتحديث القراءة
private function authorizeAccess(Document $document)
{
    $userId = (int) Auth::id();

    // تحميل الردود + مرفقات الردود
    $document->loadMissing('replies.attachments');

    // التحقق من صلاحية الوصول ← أضفنا التحقق من CC هنا
    $isSender = $userId === (int) $document->sender_id;
    $isOriginalRecipient = in_array($userId, array_map('intval', $document->recipient_ids ?? []));
    $isCCRecipient = in_array($userId, array_map('intval', $document->cc_recipients ?? [])); // ← إضافة جديدة
    $isReplyRecipient = $document->replies->contains(function ($reply) use ($userId) {
        return in_array($userId, $reply->recipient_ids ?? []);
    });

    // ← عدل الشرط ليشمل CC
    if (!$isSender && !$isOriginalRecipient && !$isCCRecipient && !$isReplyRecipient) {
        abort(403, 'غير مصرح لك');
    }

    if (\App\Support\Impersonation::active()) {
        return;
    }

    if (! $isOriginalRecipient && ! $isCCRecipient) {
        return;
    }

    try {
        $receipt = \App\Models\DocumentReceipt::firstOrCreate(
            [
                'document_id' => $document->id,
                'user_id' => $userId,
            ],
            [
                'recipient_type' => $isOriginalRecipient ? 'to' : 'cc',
            ]
        );

        $updates = [];
        if (!$receipt->received_at) $updates['received_at'] = now();
        if (!$receipt->read_at) $updates['read_at'] = now();
        if (!empty($updates)) $receipt->update($updates);
    } catch (\Throwable $e) {
        Log::warning('document receipt update skipped', [
            'document_id' => $document->id,
            'user_id' => $userId,
            'error' => $e->getMessage(),
        ]);
    }

    $this->markNotificationsAsRead($userId, $document->id);
}

    // دالة مساعدة لقراءة الإشعارات
    private function markNotificationsAsRead($userId, $documentId)
    {
        $types = ['document_received', 'reply_received'];
        foreach ($types as $type) {
            \App\Models\Notification::where('user_id', $userId)
                ->where('type', $type)
                ->whereNull('read_at')
                ->get()
                ->each(function ($note) use ($documentId) {
                    $data = is_string($note->data) ? json_decode($note->data, true) : $note->data;
                    if (is_array($data) && isset($data['document_id']) && (string)$data['document_id'] === (string)$documentId) {
                        $note->update(['read_at' => now()]);
                    }
                });
        }
    }
    public function open(DocumentAttachment $attachment)
    {
        $ext = strtolower((string) pathinfo($attachment->original_name, PATHINFO_EXTENSION));
        $kind = match (true) {
            in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'], true) => 'image',
            $ext === 'pdf' => 'pdf',
            in_array($ext, ['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'], true) => 'office',
            default => 'other',
        };

        $signedUrl = \App\Support\PublicStorage::temporaryUrl($attachment);

        return view('documents.attachment-preview', compact('attachment', 'ext', 'kind', 'signedUrl'));
    }

    public function signed()
    {
        $attachment = \App\Support\PublicStorage::attachmentFromToken(request('t'));
        abort_unless($attachment, 404, 'الملف غير موجود أو انتهت صلاحية الرابط.');

        return \App\Support\PublicStorage::response(
            $attachment->file_path,
            $attachment->original_name,
            false,
            $attachment->mime_type
        );
    }

    public function download(DocumentAttachment $attachment): StreamedResponse
    {
        return \App\Support\PublicStorage::response(
            $attachment->file_path,
            $attachment->original_name,
            ! request()->boolean('inline'),
            $attachment->mime_type
        );
    }

    public function media(string $path): StreamedResponse
    {
        $path = \App\Support\PublicStorage::normalize($path);
        $attachment = DocumentAttachment::query()
            ->where('file_path', $path)
            ->orWhere('file_path', 'like', '%/'.basename($path))
            ->first();

        return \App\Support\PublicStorage::response(
            $path,
            $attachment?->original_name,
            false,
            $attachment?->mime_type
        );
    }


/**
 * صفحة الـ CC الخاصة
 */
public function cc(Request $request)
{
    $userId = Auth::id();

    // جلب الوثائق التي يكون المستخدم فيها مستلم CC
    $query = Document::whereJsonUser('cc_recipients', $userId)
        ->with(['sender', 'receipts' => function($query) use ($userId) {
            $query->where('user_id', $userId);
        }]);

    // فلتر التاريخ
    $dateFrom = Carbon::parse($request->input('date_from', now()->startOfMonth()))->startOfDay();
    $dateTo = Carbon::parse($request->input('date_to', now()))->endOfDay();
    $query->whereBetween('issued_at', [$dateFrom, $dateTo]);

    // فلتر المرسل
    if ($request->filled('sender')) {
        $query->where('sender_id', $request->input('sender'));
    }

    $documents = $query->orderBy('issued_at', 'desc')->get();

    // جلب قائمة المرسلين المحتملين
    $senderIds = $documents->pluck('sender_id')->unique();
    $senders = User::whereIn('id', $senderIds)->where('status', 'active')->get();

    // إحصائية الوثائق غير المقروءة في الـ CC
    $unreadCCDocuments = $documents->filter(function($doc) use ($userId) {
        $receipt = $doc->receipts->first();
        return !$receipt || !$receipt->read_at;
    })->count();

    return view('documents.cc', compact('documents', 'unreadCCDocuments', 'senders'));
}

}