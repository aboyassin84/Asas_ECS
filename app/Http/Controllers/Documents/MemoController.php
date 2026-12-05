<?php
namespace App\Http\Controllers\Documents;

    use App\Http\Controllers\Controller;
    use App\Models\Document;
    use App\Models\DocumentReceipt;
    use App\Models\Notification;
    use App\Support\SecureUpload;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\DB;

    class MemoController extends Controller
    {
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

        public function storeMemo(Request $request)
{
 $request->validate([
    'title' => 'required|string|max:200',
    'content' => 'required|string',
    'recipients' => 'required|array|min:1',
    'recipients.*' => 'exists:users,id',
    ...SecureUpload::rules(),
    'cc_recipients' => 'nullable|array',
    'cc_recipients.*' => 'exists:users,id',
], [
    // رسائل مخصصة بالعربية
    'title.required' => 'حقل العنوان مطلوب.',
    'title.string' => 'حقل العنوان يجب أن يكون نصًا.',
    'title.max' => 'لا يمكن أن يتجاوز العنوان 200 حرفًا.',
    
    'content.required' => 'حقل المحتوى مطلوب.',
    'content.string' => 'حقل المحتوى يجب أن يكون نصًا.',
    
    'recipients.required' => 'يجب تحديد مستلم واحد على الأقل.',
    'recipients.array' => 'حقل المستلمين يجب أن يكون قائمة.',
    'recipients.min' => 'يجب اختيار مستلم واحد على الأقل.',
    'recipients.*.exists' => 'أحد المستلمين المحددين غير موجود في النظام.',
    
    'attachments.*.file' => 'كل مرفق يجب أن يكون ملفًا صالحًا.',
    'attachments.*.mimes' => 'المرفق المحدد غير مدعوم. يُسمح فقط بـ: PDF، JPG، JPEG، PNG، DOC، DOCX، XLS، XLSX.',
    'attachments.*.max' => 'حجم الملف يتجاوز الحد المسموح (10 ميجابايت).',
    
    'cc_recipients.array' => 'حقل النسخة (CC) يجب أن يكون قائمة.',
    'cc_recipients.*.exists' => 'أحد الأشخاص في النسخة (CC) غير موجود في النظام.',
]);
    try {
        DB::beginTransaction();

        // توليد الرقم
        $serial = $this->generateDocumentNumber('صادر', 'GEN');

        $recipients = array_values(array_unique(array_map('intval', $request->recipients)));
        $ccRecipients = array_values(array_unique(array_map('intval', $request->cc_recipients ?? [])));

        $document = Document::create([
            'title' => $request->title,
            'type' => 'صادر',
            'document_number' => $serial,
            'sender_id' => Auth::id(),
            'recipient_type' => 'user',
            'recipient_ids' => $recipients,
            'cc_recipients' => $ccRecipients,
            'status' => 'مرسلة',
            'category' => 'عام',
            'department' => Auth::user()->department,
            'branch' => 'الرئيسي',
            'issued_at' => now(),
            'data' => [
                'content' => $request->content,
            ],
        ]);

        SecureUpload::storeMany($request->file('attachments'), 'documents/' . date('Y/m'), $document->id);

        // إنشاء الإيصالات والإشعارات للمستلمين الأساسيين
        foreach ($recipients as $userId) {
            DocumentReceipt::create([
                'document_id' => $document->id,
                'user_id' => $userId,
                'recipient_type' => 'to', // ← إضافة نوع المستلم
            ]);

            Notification::create([
                'user_id' => $userId,
                'type' => 'document_received',
                'data' => json_encode([
                    'document_id' => $document->id,
                    'document_number' => $serial,
                    'title' => $document->title,
                    'sender' => Auth::user()->name,
                    'sender_id' => Auth::id(),
                ]),
                'read_at' => null,
            ]);
        }

        // ↓↓↓ إضافة جديدة: إنشاء إشعارات وإيصالات لمستلمي CC ↓↓↓
        foreach ($ccRecipients as $userId) {
            DocumentReceipt::create([
                'document_id' => $document->id,
                'user_id' => $userId,
                'recipient_type' => 'cc', // ← تمييز أنها CC
            ]);

            Notification::create([
                'user_id' => $userId,
                'type' => 'document_received',
                'data' => json_encode([
                    'document_id' => $document->id,
                    'document_number' => $serial,
                    'title' => $document->title,
                    'sender' => Auth::user()->name,
                    'sender_id' => Auth::id(),
                    'is_cc' => true, // ← إضافة لتمييز CC
                ]),
                'read_at' => null,
            ]);
        }

        DB::commit();
        return redirect()->route('documents.sent')->with('success', 'تم إرسال المذكرة بنجاح! رقمها: ' . $serial);
    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()->with('error', 'خطأ: ' . $e->getMessage());
    }
}
        public function showMemo(Document $document)
        {
            $this->authorizeAccess($document);
            
            
            
            return view('documents.show_memo', compact('document'));
        }


        // =============== دالة مساعدة مشتركة ===============
        // في دالة authorizeAccess - عدل الشرط فقط
private function authorizeAccess(Document $document)
{
    $userId = (int) Auth::id();
    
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
        \Illuminate\Support\Facades\Log::warning('memo receipt update skipped', [
            'document_id' => $document->id,
            'user_id' => $userId,
            'error' => $e->getMessage(),
        ]);
    }

    $this->markNotificationsAsRead($userId, $document->id);
}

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
    }