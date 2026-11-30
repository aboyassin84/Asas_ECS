<?php

namespace App\Http\Controllers\Documents;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\DocumentReceipt;
use App\Models\Notification;
use App\Models\DocumentAttachment;
use App\Support\SecureUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class HrDocumentController extends Controller
{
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

     public function showHiring(Document $document)
    {
        $this->authorizeAccess($document);
        return view('documents.show_hiring', compact('document'));
    }
    
   public function storeHrHiring(Request $request)
{
    $request->validate([
        'employee_name' => 'required|string|max:100',
        'job_title' => 'required|string|max:100',
        'start_date' => 'required|date',
        'employee_id' => 'nullable|string|max:50',
        'marital_status' => 'nullable|string|in:أعزب,متزوج,مطلق,أرمل',
        'nationality' => 'nullable|string|max:100',
        'passport_number' => 'nullable|string|max:50',
        'phone_number' => 'nullable|string|max:20',
        'department' => 'nullable|string|max:100',
        'birth_date' => 'nullable|date',
        'qualification' => 'nullable|string|max:255',
        'address' => 'nullable|string|max:255',
        'salary' => 'nullable|numeric|min:0',
        'shift_start' => 'nullable|date_format:H:i',
        'shift_end' => 'nullable|date_format:H:i',
        'recipients' => 'required|array|min:1',
        'recipients.*' => 'exists:users,id',
        'cc_recipients' => 'nullable|array', // ← إضافة جديدة
        'cc_recipients.*' => 'exists:users,id', // ← إضافة جديدة
        'on_probation' => 'nullable|boolean',
        'notes' => 'nullable|string|max:1000',
        ...SecureUpload::rules(),
    ]);

    try {
        DB::beginTransaction();

        $serial = $this->generateDocumentNumber('صادر', 'HR');

        $content = "تم تعيين السيد/ {$request->employee_name} في منصب {$request->job_title}";
        $content .= $request->department ? " في قسم {$request->department}" : '';
        $content .= $request->salary ? " براتب شهري قدره {$request->salary} دينار" : '';
        $content .= "، اعتبارًا من تاريخ {$request->start_date}.";
        $content .= ($request->shift_start && $request->shift_end) ? " الوردية: من {$request->shift_start} إلى {$request->shift_end}." : '';
        if ($request->on_probation) {
            $content .= " هذا التعيين يخضع لفترة تجربة.";
        }

                    $title = 'قرار تعيين';
            if ($request->on_probation) {
                $title .= ' (تجريبي)';
            }
            $title .= ' - ' . $request->employee_name;

        $document = Document::create([
            'title' => $title,
            'type' => 'صادر',
            'document_number' => $serial,
            'sender_id' => Auth::id(),
            'recipient_ids' => $request->recipients,
            'cc_recipients' => $request->cc_recipients ?? [], // ← إضافة جديدة
            'status' => 'مرسلة',
            'category' => 'موارد بشرية',
            'department' => 'موارد بشرية',
            'branch' => 'الرئيسي',
            'recipient_type' => 'user',
            'issued_at' => now(),
            'data' => [
                'employee_name' => $request->employee_name,
                'job_title' => $request->job_title,
                'start_date' => $request->start_date,
                'employee_id' => $request->employee_id,
                'marital_status' => $request->marital_status,
                'nationality' => $request->nationality,
                'passport_number' => $request->passport_number,
                'phone_number' => $request->phone_number,
                'department' => $request->department,
                'birth_date' => $request->birth_date,
                'qualification' => $request->qualification,
                'address' => $request->address,
                'salary' => $request->salary,
                'shift_start' => $request->shift_start,
                'shift_end' => $request->shift_end,
                'on_probation' => (bool) $request->on_probation,
                'notes' => $request->notes,
                'content' => $content,
            ],
        ]);

        // رفع المرفقات...
        SecureUpload::storeMany($request->file('attachments'), 'documents/' . date('Y/m'), $document->id);

        // إنشاء إيصالات + إشعارات للمستلمين الأساسيين...
        foreach ($request->recipients as $userId) {
            DocumentReceipt::create([
                'document_id' => $document->id,
                'user_id' => $userId,
                'recipient_type' => 'to', // ← إضافة جديدة
                'received_at' => now(),
                'read_at' => null,
            ]);

            Notification::create([
                'user_id' => $userId,
                'type' => 'document_received',
                'data' => [
                    'document_id' => $document->id,
                    'document_number' => $serial,
                    'title' => $document->title,
                    'sender' => Auth::user()->name,
                    'sender_id' => Auth::id(),
                ],
                'read_at' => null,
            ]);
        }

        // ↓↓↓ إضافة جديدة: إنشاء إشعارات وإيصالات لمستلمي CC ↓↓↓
        foreach ($request->cc_recipients ?? [] as $userId) {
            DocumentReceipt::create([
                'document_id' => $document->id,
                'user_id' => $userId,
                'recipient_type' => 'cc', // ← تمييز أنها CC
                'received_at' => now(),
                'read_at' => null,
            ]);

            Notification::create([
                'user_id' => $userId,
                'type' => 'document_received',
                'data' => [
                    'document_id' => $document->id,
                    'document_number' => $serial,
                    'title' => $document->title,
                    'sender' => Auth::user()->name,
                    'sender_id' => Auth::id(),
                    'is_cc' => true, // ← إضافة لتمييز CC
                ],
                'read_at' => null,
            ]);
        }

        DB::commit();
        return redirect()->route('documents.sent')->with('success', 'تم إرسال قرار التعيين بنجاح! رقمها: ' . $serial);
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Error creating hiring document: ' . $e->getMessage());
        return redirect()->back()->with('error', 'حدث خطأ أثناء الإرسال: ' . $e->getMessage());
    }
}

    public function showEndOfService(Document $document)
    {
        $this->authorizeAccess($document);
        return view('documents.show_end_of_service', compact('document'));
    }
    
    public function storeEndOfService(Request $request)
{
    $request->validate([
        'employee_name' => 'required|string|max:100',
        'employee_id' => 'required|string|max:50',
        'job_title' => 'required|string|max:100',
        'nationality' => 'nullable|string|max:100',
        'identity_proof' => 'nullable|string|max:50',
        'start_date' => 'nullable|date',
        'end_date' => 'nullable|date',
        'salary' => 'nullable|numeric|min:0',
        'recipients' => 'required|array|min:1',
        'recipients.*' => 'exists:users,id',
        'cc_recipients' => 'nullable|array', // ← إضافة جديدة
        'cc_recipients.*' => 'exists:users,id', // ← إضافة جديدة
        ...SecureUpload::rules(),
    ], [
        'employee_name.required' => 'اسم الموظف مطلوب.',
        'employee_id.required' => 'الرقم الوظيفي مطلوب.',
        'job_title.required' => 'المسمى الوظيفي مطلوب.',
        'recipients.required' => 'يجب اختيار مستلم واحد على الأقل.',
        'attachments.*.mimes' => 'المرفقات يجب أن تكون من نوع PDF, JPG, JPEG, PNG, DOC, أو DOCX.',
        'attachments.*.max' => 'حجم المرفق يجب ألا يتجاوز 10 ميجابايت.',
    ]);

    try {
        DB::beginTransaction();

        // توليد الرقم التسلسلي
        $serial = $this->generateDocumentNumber('صادر', 'HR');

        // إنشاء نص المحتوى تلقائيًا
        $content = "تم إنهاء خدمة السيد/{$request->employee_name} في منصب {$request->job_title}";
        $content .= $request->employee_id ? " (الرقم الوظيفي: {$request->employee_id})" : '';
        $content .= $request->nationality ? "، الجنسية: {$request->nationality}" : '';
        $content .= $request->identity_proof ? "، إثبات شخصي: {$request->identity_proof}" : '';
        $content .= $request->start_date ? "، بداية العمل: {$request->start_date}" : '';
        $content .= $request->end_date ? "، نهاية العمل: {$request->end_date}" : '';
        $content .= $request->salary ? "، براتب شهري قدره {$request->salary} دينار" : '';
        $content .= ".";

        // إنشاء الوثيقة
        $document = Document::create([
            'title' => 'قرار إنهاء خدمة - ' . $request->employee_name,
            'type' => 'صادر',
            'document_number' => $serial,
            'sender_id' => Auth::id(),
            'recipient_ids' => $request->recipients,
            'cc_recipients' => $request->cc_recipients ?? [], // ← إضافة جديدة
            'status' => 'مرسلة',
            'category' => 'موارد بشرية',
            'department' => 'موارد بشرية',
            'branch' => 'الرئيسي',
            'recipient_type' => 'user',
            'issued_at' => now(),
            'data' => [
                'employee_name' => $request->employee_name,
                'employee_id' => $request->employee_id,
                'job_title' => $request->job_title,
                'nationality' => $request->nationality,
                'identity_proof' => $request->identity_proof,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'salary' => $request->salary,
                'content' => $content,
            ],
        ]);

        SecureUpload::storeMany($request->file('attachments'), 'documents/' . date('Y/m'), $document->id);

        // إنشاء إيصالات + إشعارات للمستلمين الأساسيين
        foreach ($request->recipients as $userId) {
            DocumentReceipt::create([
                'document_id' => $document->id,
                'user_id' => $userId,
                'recipient_type' => 'to', // ← إضافة جديدة
                'received_at' => now(),
                'read_at' => null,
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
                ], JSON_UNESCAPED_UNICODE),
                'read_at' => null,
            ]);
        }

        // ↓↓↓ إضافة جديدة: إنشاء إشعارات وإيصالات لمستلمي CC ↓↓↓
        foreach ($request->cc_recipients ?? [] as $userId) {
            DocumentReceipt::create([
                'document_id' => $document->id,
                'user_id' => $userId,
                'recipient_type' => 'cc', // ← تمييز أنها CC
                'received_at' => now(),
                'read_at' => null,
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
                ], JSON_UNESCAPED_UNICODE),
                'read_at' => null,
            ]);
        }

        DB::commit();
        return redirect()->route('documents.sent')->with('success', 'تم إرسال قرار إنهاء الخدمة بنجاح! رقمها: ' . $serial);
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Error creating end of service document: ' . $e->getMessage());
        return redirect()->back()->with('error', 'حدث خطأ أثناء الإرسال: ' . $e->getMessage());
    }
}
    public function showPermission(Document $document)
    {
        $this->authorizeAccess($document);
        return view('documents.show_permission_leave', compact('document'));
    }
    public function storeHrPermission(Request $request)
{
    $request->validate([
        'employee_name' => 'required|string|max:100',
        'permission_duration' => 'required|string|max:50',
        'permission_type' => 'required|string|max:100',
        'permission_date' => 'required|date',
        'start_time' => 'required|date_format:H:i',
        'end_time' => 'required|date_format:H:i',
        'permission_reason' => 'required|string|max:500',
        'approved_by' => 'required|string|max:100',
        'employee_id' => 'nullable|string|max:50',
        'department' => 'nullable|string|max:100',
        'job_title' => 'nullable|string|max:100',
        'recipients' => 'required|array|min:1',
        'recipients.*' => 'exists:users,id',
        'cc_recipients' => 'nullable|array', // ← إضافة جديدة
        'cc_recipients.*' => 'exists:users,id', // ← إضافة جديدة
        ...SecureUpload::rules(),
    ], [
        'employee_name.required' => 'اسم الموظف مطلوب.',
        'permission_duration.required' => 'مدة الانصراف مطلوبة.',
        'permission_type.required' => 'نوع الإذن مطلوب.',
        'permission_date.required' => 'تاريخ الإذن مطلوب.',
        'start_time.required' => 'وقت البدء مطلوب.',
        'end_time.required' => 'وقت الانتهاء مطلوب.',
        'permission_reason.required' => 'سبب الإذن مطلوب.',
        'approved_by.required' => 'جهة الموافقة مطلوبة.',
        'recipients.required' => 'يجب اختيار مستلم واحد على الأقل.',
    ]);

    try {
        DB::beginTransaction();

        // توليد الرقم التسلسلي
        $serial = $this->generateDocumentNumber('صادر', 'HR');

        // إنشاء نص المحتوى تلقائيًا
        $content = "تم منح الموظف / {$request->employee_name} أذن انصراف مدة {$request->permission_duration}.\n\n";
        $content .= "وقت الانصراف:\n";
        $content .= "من: {$request->start_time}\n";
        $content .= "إلى: {$request->end_time}\n\n";
        $content .= "نوع الإذن: {$request->permission_type}\n";
        $content .= "بسبب: {$request->permission_reason}\n\n";
        $content .= "وتم الموافقة على الإذن عن طريق {$request->approved_by}.";

        // إنشاء الوثيقة
        $document = Document::create([
            'title' => 'إذن انصراف - ' . $request->employee_name,
            'type' => 'صادر',
            'document_number' => $serial,
            'sender_id' => Auth::id(),
            'recipient_ids' => $request->recipients,
            'cc_recipients' => $request->cc_recipients ?? [], // ← إضافة جديدة
            'status' => 'مرسلة',
            'category' => 'موارد بشرية',
            'department' => 'موارد بشرية',
            'branch' => 'الرئيسي',
            'recipient_type' => 'user',
            'issued_at' => now(),
            'data' => [
                'employee_name' => $request->employee_name,
                'employee_id' => $request->employee_id,
                'department' => $request->department,
                'job_title' => $request->job_title,
                'permission_duration' => $request->permission_duration,
                'permission_type' => $request->permission_type,
                'permission_date' => $request->permission_date,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'permission_reason' => $request->permission_reason,
                'approved_by' => $request->approved_by,
                'content' => $content,
            ],
        ]);

        SecureUpload::storeMany($request->file('attachments'), 'documents/' . date('Y/m'), $document->id);

        // إنشاء إيصالات + إشعارات للمستلمين الأساسيين
        foreach ($request->recipients as $userId) {
            DocumentReceipt::create([
                'document_id' => $document->id,
                'user_id' => $userId,
                'recipient_type' => 'to', // ← إضافة جديدة
                'received_at' => now(),
                'read_at' => null,
            ]);

            Notification::create([
                'user_id' => $userId,
                'type' => 'document_received',
                'data' => [
                    'document_id' => $document->id,
                    'document_number' => $serial,
                    'title' => $document->title,
                    'sender' => Auth::user()->name,
                    'sender_id' => Auth::id(),
                ],
                'read_at' => null,
            ]);
        }

        // ↓↓↓ إضافة جديدة: إنشاء إشعارات وإيصالات لمستلمي CC ↓↓↓
        foreach ($request->cc_recipients ?? [] as $userId) {
            DocumentReceipt::create([
                'document_id' => $document->id,
                'user_id' => $userId,
                'recipient_type' => 'cc', // ← تمييز أنها CC
                'received_at' => now(),
                'read_at' => null,
            ]);

            Notification::create([
                'user_id' => $userId,
                'type' => 'document_received',
                'data' => [
                    'document_id' => $document->id,
                    'document_number' => $serial,
                    'title' => $document->title,
                    'sender' => Auth::user()->name,
                    'sender_id' => Auth::id(),
                    'is_cc' => true, // ← إضافة لتمييز CC
                ],
                'read_at' => null,
            ]);
        }

        DB::commit();
        return redirect()->route('documents.sent')->with('success', 'تم إرسال إذن الانصراف بنجاح! رقمه: ' . $serial);
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Error creating permission document: ' . $e->getMessage());
        return redirect()->back()->with('error', 'حدث خطأ أثناء الإرسال: ' . $e->getMessage());
    }
}


public function storeReturnToWork(Request $request)
{
    $request->validate([
        'employee_name' => 'required|string|max:100',
        'employee_id' => 'required|string|max:50',
        'previous_job_title' => 'required|string|max:100',
        'new_job_title' => 'required|string|max:100',
        'return_reason' => 'required|string|max:500',
        'previous_end_date' => 'required|date',
        'return_date' => 'required|date',
        'department' => 'nullable|string|max:100',
        'project' => 'nullable|string|max:100',
        'salary' => 'nullable|numeric|min:0',
        'notes' => 'nullable|string|max:1000',
        'recipients' => 'required|array|min:1',
        'recipients.*' => 'exists:users,id',
        'cc_recipients' => 'nullable|array',
        'cc_recipients.*' => 'exists:users,id',
        ...SecureUpload::rules(),
    ], [
        'employee_name.required' => 'اسم الموظف مطلوب.',
        'employee_id.required' => 'الرقم الوظيفي مطلوب.',
        'previous_job_title.required' => 'المسمى الوظيفي السابق مطلوب.',
        'new_job_title.required' => 'المسمى الوظيفي الجديد مطلوب.',
        'return_reason.required' => 'سبب الرجوع مطلوب.',
        'previous_end_date.required' => 'تاريخ ترك العمل السابق مطلوب.',
        'return_date.required' => 'تاريخ الرجوع للعمل مطلوب.',
        'recipients.required' => 'يجب اختيار مستلم واحد على الأقل.',
    ]);

    try {
        DB::beginTransaction();

        // توليد الرقم التسلسلي
        $serial = $this->generateDocumentNumber('صادر', 'HR');

        // إنشاء نص المحتوى تلقائيًا
        $content = "طلب رجوع الموظف / {$request->employee_name} للعمل مرة أخرى.\n\n";
        $content .= "البيانات الأساسية:\n";
        $content .= "- الرقم الوظيفي: {$request->employee_id}\n";
        $content .= "- المسمى الوظيفي السابق: {$request->previous_job_title}\n";
        $content .= "- المسمى الوظيفي الجديد: {$request->new_job_title}\n";
        $content .= "- تاريخ ترك العمل السابق: {$request->previous_end_date}\n";
        $content .= "- تاريخ الرجوع للعمل: {$request->return_date}\n";
        
        if ($request->department) {
            $content .= "- القسم: {$request->department}\n";
        }
        
        if ($request->project) {
            $content .= "- المشروع: {$request->project}\n";
        }
        
        if ($request->salary) {
            $content .= "- الراتب: {$request->salary} دينار\n";
        }
        
        $content .= "\nسبب الرجوع:\n{$request->return_reason}\n";
        
        if ($request->notes) {
            $content .= "\nملاحظات إضافية:\n{$request->notes}";
        }

        // إنشاء الوثيقة
        $document = Document::create([
            'title' => 'طلب رجوع للعمل - ' . $request->employee_name,
            'type' => 'صادر',
            'document_number' => $serial,
            'sender_id' => Auth::id(),
            'recipient_ids' => $request->recipients,
            'cc_recipients' => $request->cc_recipients ?? [],
            'status' => 'مرسلة',
            'category' => 'موارد بشرية',
            'department' => 'موارد بشرية',
            'branch' => 'الرئيسي',
            'recipient_type' => 'user',
            'issued_at' => now(),
            'data' => [
                'employee_name' => $request->employee_name,
                'employee_id' => $request->employee_id,
                'previous_job_title' => $request->previous_job_title,
                'new_job_title' => $request->new_job_title,
                'return_reason' => $request->return_reason,
                'previous_end_date' => $request->previous_end_date,
                'return_date' => $request->return_date,
                'department' => $request->department,
                'project' => $request->project,
                'salary' => $request->salary,
                'notes' => $request->notes,
                'content' => $content,
            ],
        ]);

        SecureUpload::storeMany($request->file('attachments'), 'documents/' . date('Y/m'), $document->id);

        // إنشاء إيصالات + إشعارات للمستلمين الأساسيين
        foreach ($request->recipients as $userId) {
            DocumentReceipt::create([
                'document_id' => $document->id,
                'user_id' => $userId,
                'recipient_type' => 'to',
                'received_at' => now(),
                'read_at' => null,
            ]);

            Notification::create([
                'user_id' => $userId,
                'type' => 'document_received',
                'data' => [
                    'document_id' => $document->id,
                    'document_number' => $serial,
                    'title' => $document->title,
                    'sender' => Auth::user()->name,
                    'sender_id' => Auth::id(),
                ],
                'read_at' => null,
            ]);
        }

        // إنشاء إشعارات وإيصالات لمستلمي CC
        foreach ($request->cc_recipients ?? [] as $userId) {
            DocumentReceipt::create([
                'document_id' => $document->id,
                'user_id' => $userId,
                'recipient_type' => 'cc',
                'received_at' => now(),
                'read_at' => null,
            ]);

            Notification::create([
                'user_id' => $userId,
                'type' => 'document_received',
                'data' => [
                    'document_id' => $document->id,
                    'document_number' => $serial,
                    'title' => $document->title,
                    'sender' => Auth::user()->name,
                    'sender_id' => Auth::id(),
                    'is_cc' => true,
                ],
                'read_at' => null,
            ]);
        }

        DB::commit();
        return redirect()->route('documents.sent')->with('success', 'تم إرسال طلب الرجوع للعمل بنجاح! رقمه: ' . $serial);
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Error creating return to work document: ' . $e->getMessage());
        return redirect()->back()->with('error', 'حدث خطأ أثناء الإرسال: ' . $e->getMessage());
    }
}

public function showReturnToWork(Document $document)
{
    $this->authorizeAccess($document);
    return view('documents.show_return_to_work', compact('document'));
}
    // في دالة authorizeAccess - عدل الشرط فقط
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

    // الباقي يبقى كما هو...
    $receipt = \App\Models\DocumentReceipt::firstOrCreate([
        'document_id' => $document->id,
        'user_id' => $userId,
    ]);

    $updates = [];
    if (!$receipt->received_at) $updates['received_at'] = now();
    if (!$receipt->read_at) $updates['read_at'] = now();
    if (!empty($updates)) $receipt->update($updates);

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

   

    

   
}