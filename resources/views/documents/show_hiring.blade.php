@extends('layouts.app')
@section('title', 'عرض قرار التعيين: ' . $document->document_number)

@section('content')
    <div class="container" id="container">
        <div class="col-lg-10 mx-auto">
            <!-- العنوان والمستلمون -->
            <div class="card shadow-sm mb-4 border-0">
                <div class="card-body text-center py-4">
                    <h5 class="text-primary fw-bold mb-3">{{ $document->title }}</h5>
                    <p class="text-muted mb-0">
                        <strong>إلى:</strong>
                        @php
                            $recipientIds = array_map('intval', $document->recipient_ids ?? []);
                            $recipients = \App\Models\User::with('profile')
                                ->whereIn('id', $recipientIds)
                                ->get()
                                ->map(function ($user) {
                                    return $user->profile?->official_name ?? $user->name;
                                })
                                ->implode('، ');
                        @endphp
                        {{ $recipients ?: 'جهة معينة' }}
                    </p>
                </div>
            </div>
            @if($document->cc_recipients && count($document->cc_recipients) > 0)
            <div class="card shadow-sm mb-4 border-0 d-print-none">
                <div class="card-body py-3">
                    <h6 class="text-info mb-2">
                        <i class="fas fa-copy me-2"></i>نسخ للإطلاع (CC)
                    </h6>
                    @foreach($document->cc_recipients as $ccUserId)
                        @php
                            $user = \App\Models\User::with('profile')->find($ccUserId);
                            if (!$user) continue;
                            $name = $user->profile?->official_name ?? $user->name;
                            $job = $user->profile?->job_title ?? '';
                        @endphp
                        <div class="mb-1">
                            {{ $name }}@if($job) — {{ $job }}@endif
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
            <!-- معاينة الوثيقة (A4 - مضغوطة لصفحة واحدة) -->
            <div class="print-preview"
                style="
                    width: 210mm;
                    min-height: 297mm;
                    margin: 0 auto;
                    background: white;
                    border: 1px solid #dee2e6;
                    padding: 10mm;
                    box-sizing: border-box;
                    font-family: 'Tajawal', 'Amiri', sans-serif;
                    font-size: 14px;
                    line-height: 1.6;
                    direction: rtl;
                    text-align: right;
                    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
                ">

                <!-- الهيدر -->
                <div
                    style="
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    border-bottom: 2px double #004d99;
                    padding: 10px 20px;
                    margin-bottom: 8px;
                    height: 130px;
                ">
                    <!-- QR Code على اليسار -->
                    <div style="width: 80px; text-align: left;">
                        <img class="qr-code" src="data:image/svg+xml;base64,{{ base64_encode(QrCode::format('svg')->size(100)->generate(route('documents.show', $document->id))) }}"
                            alt="QR Code" width="80" height="80">
                    </div>

                    <!-- العنوان في المنتصف -->
                    <div style="flex-grow: 1; text-align: center;">
                        <h3 style="font-size: 20px; color: #004d99; margin: 3px 0; font-weight: 700;">
                            {{ config('app.company_name') }}
                        </h3>
                        <p style="margin: 0; color: #555; font-size: 14px;">
                            {{ config('app.company_name_en') }}
                        </p>
                    </div>

                    <!-- اللوجو على اليمين -->
                    <div style="width: 120px; text-align: right;">
                        <img class="logo" src="{{ asset('img/asas-logo.jpg') }}" alt="اللوجو"
                            style="height: 130px; width: auto; object-fit: contain;">
                    </div>
                </div>

                <!-- معلومات الوثيقة -->
                <div class="document-info"
                    style="
                        background: #f9fbff;
                        border: 1px solid #d0e7ff;
                        border-radius: 4px;
                        padding: 4px;
                        margin-bottom: 10px;
                        font-size: 14px;
                        display: flex;
                        justify-content: space-between;
                        flex-wrap: wrap;
                    ">
                    <div><strong>رقم الإشاري:</strong> {{ $document->document_number }}</div>
                    <div><strong>التاريخ:</strong> {{ $document->issued_at?->format('Y-m-d') }}</div>
                    <div><strong>النوع:</strong>
                        <span
                            style="background: #28a745; color: white; padding: 1px 3px; border-radius: 3px; font-size: 12px;">
                            قرار تعيين
                        </span>
                    </div>
                    <div><strong>من:</strong> {{ $document->sender->profile?->official_name ?? $document->sender->name }}
                    </div>
                </div>

                @php
                    $recipientDetails = [];
                    foreach ($document->recipient_ids ?? [] as $recipientId) {
                        $user = \App\Models\User::with('profile')->find($recipientId);
                        if (!$user) {
                            continue;
                        }
                        $name = $user->profile?->official_name ?? $user->name;
                        $job = $user->profile?->job_title ?? '';
                        $recipientDetails[] = "{$name} — {$job}";
                    }
                    $recipientsWithJob = implode('، ', $recipientDetails);
                @endphp

                <p style="text-align: right; margin-right: 20mm; font-size: 16px; margin-bottom: 1px;">
                    <strong>السيد / {{ $recipientsWithJob ?: '--' }}</strong>
                </p>

                <!-- محتوى قرار التعيين -->
                <div style="text-align: center; margin: 8px 0; line-height: 1.8;">
                    <p style="text-align: center; font-size: 15px; margin: 10px 0;">تحية طيبة وبعد،،،</p>

                    <h4 style="text-align: center; font-weight: 700; color: #004d99; margin: 15px 0; font-size: 18px;">
                        {{ $document->title }}
                    </h4>
                
                 <div
                    style="display: inline-block; text-align: right; direction: rtl; max-width: 100%; font-size: 16px;">
                    <div
                        style="background: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 10px; border-radius: 8px; margin: 10px 0;">
                        <strong>يسرنا إبلاغكم بتعيين الموظف /</strong>
                        <span
                            style="color: #004d99; font-weight: 700;">{{ $document->data['employee_name'] ?? '--' }}</span>
                        @if ($document->data['job_title'] ?? false)
                            — <strong>في منصب:</strong> {{ $document->data['job_title'] }}
                        @endif
                        @if ($document->data['department'] ?? false)
                            — <strong>في قسم:</strong> {{ $document->data['department'] }}
                        @endif
                        @if ($document->data['employee_id'] ?? false)
                            — <strong>الرقم الوظيفي:</strong> {{ $document->data['employee_id'] }}
                        @endif
                        <br>
                        @if ($document->data['start_date'] ?? false)
                            <strong>اعتبارًا من تاريخ:</strong> {{ $document->data['start_date'] }}
                        @endif
                        @if ($document->data['salary'] ?? false)
                            — <strong>براتب شهري قدره:</strong> {{ $document->data['salary'] }} دينار
                        @endif
                        @if (($document->data['on_probation'] ?? false))
                            — <strong>الموظف تحت فترة التجربة</strong>
                        @endif
                    </div>
                
                    @php
                        $employeeData = [
                            'employee_name' => [
                                'label' => 'اسم الموظف',
                                'value' => $document->data['employee_name'] ?? '----',
                            ],
                            'phone_number' => [
                                'label' => 'رقم الهاتف',
                                'value' => $document->data['phone_number'] ?? '----',
                            ],
                            'birth_date' => [
                                'label' => 'تاريخ الميلاد',
                                'value' => $document->data['birth_date'] ?? '----',
                            ],
                            'nationality' => [
                                'label' => 'الجنسية',
                                'value' => $document->data['nationality'] ?? '----',
                            ],
                            'passport_number' => [
                                'label' => 'الرقم الوطني/رقم الجواز',
                                'value' => $document->data['passport_number'] ?? '----',
                            ],
                            'marital_status' => [
                                'label' => 'الحالة الاجتماعية',
                                'value' => $document->data['marital_status'] ?? '----',
                            ],
                            'address' => [
                                'label' => 'العنوان',
                                'value' => $document->data['address'] ?? '----',
                            ],
                            'department' => [
                                'label' => 'القسم',
                                'value' => $document->data['department'] ?? '----',
                            ],
                            'job_title' => [
                                'label' => 'الوظيفة',
                                'value' => $document->data['job_title'] ?? '----',
                            ],
                            'salary' => [
                                'label' => 'الراتب',
                                'value' => $document->data['salary'] ?? '----',
                            ],
                            'start_date' => [
                                'label' => 'تاريخ التعيين',
                                'value' => $document->data['start_date'] ?? '----',
                            ],
                            'qualification' => [
                                'label' => 'المؤهل الدراسي',
                                'value' => $document->data['qualification'] ?? '----',
                            ],
                            // 👇 الحقول الجديدة 👇
                            'on_probation' => [
                                'label' => 'فترة التجربة',
                                'value' => isset($document->data['on_probation']) && $document->data['on_probation'] ? 'نعم' : 'لا',
                            ],
                            'notes' => [
                                'label' => 'ملاحظات',
                                'value' => $document->data['notes'] ?? '----',
                            ],
                        ];
                
                        // التعامل مع الوردية (إن وجدت)
                        if (isset($document->data['shift_start']) && isset($document->data['shift_end'])) {
                            $employeeData['shift'] = [
                                'label' => 'الوردية',
                                'value' => 'من ' . $document->data['shift_start'] . ' إلى ' . $document->data['shift_end'],
                            ];
                        }
                
                        // تصفية الحقول الفارغة (باستثناء "فترة التجربة" التي نعرضها دائمًا)
                        $filteredData = array_filter($employeeData, function ($item) {
                            if ($item['label'] === 'فترة التجربة') {
                                return true; // نعرضها دائمًا
                            }
                            return !empty($item['value']);
                        });
                    @endphp
                
                    @if (!empty($filteredData))
                        <table style="width: 100%; border-collapse: collapse; margin: 20px 0; font-size: 15px;">
                            @foreach (array_chunk($filteredData, 2, true) as $row)
                                <tr>
                                    @foreach ($row as $key => $item)
                                        <td
                                            style="padding: 8px; border: 1px solid #dee2e6; font-weight: bold; background: #f8f9fa; text-align: center; vertical-align: middle; font-size: 14px;">
                                            {{ $item['label'] }}:
                                        </td>
                                        <td
                                            style="padding: 8px; border: 1px solid #dee2e6; text-align: center; vertical-align: middle; font-size: 14px;">
                                            {{ $item['value'] }}
                                        </td>
                                    @endforeach
                                    @if (count($row) < 2)
                                        @for ($i = count($row); $i < 2; $i++)
                                            <td
                                                style="padding: 8px; border: 1px solid #dee2e6; font-weight: bold; background: #f8f9fa;">
                                            </td>
                                            <td style="padding: 8px; border: 1px solid #dee2e6;"></td>
                                        @endfor
                                    @endif
                                </tr>
                            @endforeach
                        </table>
                    @endif
                </div>

                    <p style="margin-top: 10px; font-size: 14px; text-align: center;">
                        <strong>وتفضلوا بقبول فائق الاحترام،</strong>
                    </p>
                </div>

                <!-- ✅ عرض مرفقات الوثيقة الأصلية في الطباعة — نص فقط -->
                @if ($document->attachments->count() > 0)
                    <div
                        style="margin-top: 12px; padding: 8px; background: #f1f1f1; border-radius: 4px; border: 1px solid #ccc; font-size: 13px;">
                        <p style="margin: 0; font-weight: bold; color: #495057; text-align: right;">
                            <i class="fas fa-paperclip"></i> المرفقات الأصلية:
                        </p>
                        <div style="margin-top: 5px; padding-right: 15px; font-size: 12px; line-height: 1.4;">
                            @foreach ($document->attachments as $attachment)
                                <div>📄 {{ $attachment->original_name }} ({{ number_format($attachment->size / 1024, 1) }}
                                    KB)</div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- التوقيع -->
<!-- التوقيع -->
<div class="signature"
    style="
        margin-top: 30px;
        margin-left: 0;       /* ✅ لاصق على أقصى اليسار */
        margin-right: 0;      /* ✅ منع أي توسيط للديف نفسه */
        width: 200px;         /* ✅ عرض ثابت — يكفي للنص والصورة — وبيضمن التحكم */
        text-align: center;   /* ✅ المحتوى جوا الديف — نص + صورة — في المنتصف */
        direction: ltr;       /* ✅ اتجاه النص من اليسار لليمين — لضمان التنسيق */
        unicode-bidi: isolate; /* ✅ منع تأثير RTL العام */
        float: left;          /* ✅ إجباري — علشان يضمن إنه يلتصق على أقصى اليسار حتى لو في RTL */
    ">
    <p style="margin: 1px 0; font-size: 14px;">{{ $document->sender->profile?->job_title ?? '____' }}:</p>
    <p style="margin: 1px 0; font-size: 15px;">
        <strong>{{ $document->sender->profile?->official_name ?? $document->sender->name }}</strong>
    </p>
    
    @if ($document->sender->profile && $document->sender->profile->signature_path)
        <img class="signature" src="{{ \App\Support\PublicStorage::url($document->sender->profile->signature_path) }}" height="40"
            alt="التوقيع الإلكتروني"
            style="border-bottom: 1px solid #000; padding-bottom: 2px; margin-top: 5px; display: block; margin: 5px auto 0;">
    @else
        <div style="height: 40px;"></div>
    @endif
</div>

<!-- ✅ إضافة clearfix لو حابب تضمن إن العناصر اللي بعده مش تتأثر -->
<div style="clear: both;"></div>

                <!-- عرض الردود في الطباعة -->
                @if ($document->replies->isNotEmpty())
                    <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #ddd; font-size: 14px;">
                        <h5 style="text-align: right; font-weight: bold; color: #004d99; font-size: 16px;">الردود</h5>
                        @foreach ($document->replies as $reply)
                            <div style="margin-bottom: 12px;">
                                <p style="text-align: right; font-size: 14px; margin: 3px 0;">
                                    <strong>رد من:
                                        {{ $reply->user->profile?->official_name ?? $reply->user->name }}</strong>
                                    <span
                                        style="color: #777; font-size: 12px;">({{ $reply->created_at->format('Y-m-d H:i') }})</span>
                                </p>
                                <div
                                    style="text-align: right; line-height: 1.6; font-size: 14px; margin: 8px 0; padding: 8px; background: #f8f9fa; border-radius: 4px;">
                                    {!! nl2br(e($reply->content)) !!}
                                </div>

                                <!-- ✅ عرض مرفقات الرد في الطباعة — نص فقط -->
                                @if ($reply->attachments->count() > 0)
                                    <div
                                        style="margin-top: 8px; padding: 6px; background: #e8f5e8; border: 1px solid #c3e6cb; border-radius: 4px; font-size: 13px;">
                                        <strong>مرفقات الرد:</strong>
                                        <div style="margin: 5px 0; padding-right: 15px; font-size: 12px; line-height: 1.2;">
                                            @foreach ($reply->attachments as $attachment)
                                                <div>📄 {{ $attachment->original_name }}
                                                    ({{ number_format($attachment->size / 1024, 1) }} KB)</div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                <p style="text-align: right; font-size: 13px; color: #555; margin: 0 0 3px 0;">
                                    {{ $reply->user->profile?->job_title ?? '' }}
                                </p>
                                @if ($reply->user->profile && $reply->user->profile->signature_path)
                                    <div class="text-right" style="margin: 0 0 8px 0;">
                                        <img class="signature" src="{{ \App\Support\PublicStorage::url($reply->user->profile->signature_path) }}"
                                            height="35" alt="التوقيع">
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- الفوتر -->
                <div
                    style="text-align: center; margin-top: 10px; font-size: 12px; color: #777; border-top: 1px solid #eee; padding-top: 5px;">
                    هذه الوثيقة صادرة إلكترونيًا من نظام الأرشفة والمراسلات - {{ config('app.company_name') }}
                    <br>
                    تم التحقق من صحتها عبر QR Code - {{ now()->format('Y-m-d H:i') }}
                </div>
            </div> {{-- نهاية .print-preview --}}

            <!-- ✅ عرض مرفقات الوثيقة الأصلية في الصفحة — خارج الطباعة — بصور وأيقونات -->
            @if ($document->attachments->count() > 0)
                <div class="card mt-4 shadow-sm border-0">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">
                            <i class="fas fa-paperclip me-2"></i>المرفقات الأصلية
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            @foreach ($document->attachments as $attachment)
                                @php
                                    $extension = pathinfo($attachment->original_name, PATHINFO_EXTENSION);
                                    $isImage = in_array(strtolower($extension), [
                                        'jpg',
                                        'jpeg',
                                        'png',
                                        'gif',
                                        'webp',
                                    ]);
                                @endphp
                                <div class="col-md-6 col-lg-4">
                                    <div class="border p-3 rounded bg-light text-center">
                                        @if ($isImage)
                                            <img src="{{ \App\Support\PublicStorage::url($attachment->file_path) }}"
                                                class="img-fluid rounded mb-2"
                                                style="max-height: 150px; object-fit: cover;"
                                                alt="{{ $attachment->original_name }}">
                                        @else
                                            <div class="mb-2">
                                                <i class="fas fa-file-alt fa-3x text-secondary"></i>
                                            </div>
                                        @endif
                                        <h6 class="mb-1">{{ Str::limit($attachment->original_name, 25) }}</h6>
                                        <small class="text-muted">{{ number_format($attachment->size / 1024, 1) }}
                                            KB</small>
                                        <div class="mt-2">
                                            <div class="d-flex justify-content-center gap-2">
                                                <!-- زر العرض -->
                                                <a href="{{ route('attachment.download', $attachment) }}?inline=1"
                                                   class="btn btn-sm btn-outline-success" target="_blank">
                                                    <i class="fas fa-eye me-1"></i> 
                                                </a>
                                            
                                                <!-- زر التحميل باستخدام Route -->
                                                <a href="{{ route('attachment.download', $attachment->id) }}"
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-download me-1"></i> 
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <!-- عرض الردود في الصفحة (خارج الطباعة) -->
            @if ($document->replies->isNotEmpty())
                <div class="card mt-4 shadow-sm border-0">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">الردود</h5>
                    </div>
                    <div class="card-body">
                        @foreach ($document->replies as $reply)
                            <div class="border-bottom pb-3 mb-3">
                                <p>
                                    <strong>{{ $reply->user->profile?->official_name ?? $reply->user->name }}</strong>
                                    <small class="text-muted">({{ $reply->created_at->format('Y-m-d H:i') }})</small>
                                </p>
                                <div style="text-align: right; line-height: 1.8; font-size: 16px; direction: rtl;">
                                    {!! nl2br(e($reply->content)) !!}
                                </div>

                                <!-- ✅ عرض مرفقات الرد في الصفحة — بصور وأيقونات -->
                                @if ($reply->attachments->count() > 0)
                                    <div class="mt-3 p-3 bg-light border rounded">
                                        <h6 class="mb-2"><i class="fas fa-paperclip me-2"></i>مرفقات الرد:</h6>
                                        <div class="row g-2">
                                            @foreach ($reply->attachments as $attachment)
                                                @php
                                                    $extension = pathinfo(
                                                        $attachment->original_name,
                                                        PATHINFO_EXTENSION,
                                                    );
                                                    $isImage = in_array(strtolower($extension), [
                                                        'jpg',
                                                        'jpeg',
                                                        'png',
                                                        'gif',
                                                        'webp',
                                                    ]);
                                                @endphp
                                                <div class="col-12 col-md-6">
                                                    <div class="d-flex align-items-center p-2 border rounded bg-white">
                                                        @if ($isImage)
                                                            <img src="{{ \App\Support\PublicStorage::url($attachment->file_path) }}"
                                                                class="me-2"
                                                                style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px;"
                                                                alt="مرفق">
                                                        @else
                                                            <i class="fas fa-file-alt fa-2x text-secondary me-2"></i>
                                                        @endif
                                                        <div class="flex-grow-1">
                                                            <div class="text-truncate">{{ $attachment->original_name }}
                                                            </div>
                                                            <small
                                                                class="text-muted">{{ number_format($attachment->size / 1024, 1) }}
                                                                KB</small>
                                                        </div>
                                                        <!-- زر عرض -->
                                                        <a href="{{ route('attachment.download', $attachment) }}?inline=1"
                                                           class="btn btn-sm btn-outline-secondary"
                                                           target="_blank" title="عرض">
                                                            <i class="fas fa-eye me-1"></i> 
                                                        </a>
                                                       <a href="{{ route('attachment.download', $attachment->id) }}"
                                                           class="btn btn-sm btn-outline-primary" title="تحميل">
                                                            <i class="fas fa-download me-1"></i> 
                                                        </a>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- نموذج الرد -->
            @php
                $userId = Auth::id();
                $isEligibleToReply =
                    in_array($userId, array_map('intval', $document->recipient_ids ?? [])) ||
                    $document->replies->contains(function ($reply) use ($userId) {
                        return in_array($userId, $reply->recipient_ids ?? []);
                    });
                $hasReplied = $document->replies->where('user_id', $userId)->isNotEmpty();
                $recipientsList = \App\Models\User::where('id', '!=', $userId)
                ->where('role', '!=', 'admin')
                ->get();

            @endphp

            @if ($isEligibleToReply && !$hasReplied)
                <div class="card mt-4 shadow-sm border-0">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-reply me-2"></i>إضافة رد</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('documents.reply', $document->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-bold">محتوى الرد</label>
                                <textarea name="content" class="form-control" rows="4" required></textarea>
                                @error('content')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">إرسال الرد إلى</label>
                                <div class="input-group">
                                    <select name="recipients[]" id="replyRecipients" class="form-control" multiple
                                        required>
                                        @foreach ($recipientsList as $user)
                                            @if ($user->id !== $userId)
                                                <option value="{{ $user->id }}"
                                                    @if ($document->sender && $user->id === $document->sender->id) selected @endif>
                                                    {{ $user->profile?->official_name ?? $user->name }}
                                                    @if ($user->profile?->department)
                                                        - {{ $user->profile?->department }}
                                                    @endif
                                                    @if ($document->sender && $user->id === $document->sender->id)
                                                        (المرسل)
                                                    @endif
                                                </option>
                                            @endif
                                        @endforeach
                                    </select>
                                    <button type="button" id="selectAllReplyBtn" class="btn btn-primary">
                                        اختيار الكل
                                    </button>
                                </div>
                                <small class="text-muted">يمكنك اختيار أي مستخدم — حتى لو لم يكن مستلمًا سابقًا</small>
                                @error('recipients')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">مرفقات (اختياري)</label>
                                <input type="file" name="attachments[]" class="form-control" multiple
                                    accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                                <small class="text-muted">يمكنك رفع أكثر من ملف</small>
                            </div>

                            <button type="submit" class="btn btn-success">إرسال الرد</button>
                        </form>
                    </div>
                </div>
            @elseif ($isEligibleToReply && $hasReplied)
                <div class="alert alert-info mt-4">
                    <i class="fas fa-check-circle me-2"></i>
                    لقد قمت بالرد على هذه الوثيقة.
                </div>
            @endif

            <!-- أزرار التحكم -->
            <div class="text-center mb-4 mt-4">
                <a href="{{ route('documents.inbox') }}" class="btn btn-secondary px-4">
                    <i class="fas fa-arrow-right me-2"></i>العودة
                </a>
                <button onclick="printDocument()" class="btn btn-success px-4">
                    <i class="fas fa-print me-2"></i>طباعة
                </button>
            </div>
        </div>
    </div>
        <!-- Tom Select -->
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.3/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.3/dist/js/tom-select.complete.min.js"></script>

    <!-- سكريبت الطباعة -->
    <script>
        function printDocument() {
            const printContent = document.querySelector('.print-preview');
            if (!printContent) {
                alert('لم يتم العثور على معاينة الطباعة.');
                return;
            }

            const printHtml = `
            <!DOCTYPE html>
            <html lang="ar" dir="rtl">
            <head>
                <meta charset="UTF-8">
                <title>طباعة قرار التعيين: {{ $document->document_number }}</title>
                <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700&family=Amiri&display=swap" rel="stylesheet">
                <style>
                    @page { size: A4; margin: 0; }
                    body {
                        margin: 0;
                        padding: 0;
                        background: white;
                        font-family: 'Tajawal', 'Amiri', sans-serif;
                        direction: rtl;
                        text-align: right;
                        font-size: 14px;
                        line-height: 1.5;
                    }
                    .print-container {
                        width: 210mm;
                        min-height: 297mm;
                        margin: 0 auto;
                        padding: 8mm;
                        box-sizing: border-box;
                    }
                    .header {
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        border-bottom: 2px double #004d99;
                        padding: 8px 20px;
                        margin-bottom: 5px;
                        height: 120px;
                    }
                    .document-info {
                        background: #f9fbff;
                        border: 1px solid #d0e7ff;
                        border-radius: 4px;
                        padding: 4px;
                        margin-bottom: 8px;
                        font-size: 14px;
                        display: flex;
                        justify-content: space-between;
                        flex-wrap: wrap;
                    }
                    .signature {
                        margin-top: 10px;
                        margin-left: 65px;
                        margin-right: auto;
                        width: fit-content;
                        direction: ltr;
                        text-align: center;
                    }
                    table {
                        width: 100%;
                        border-collapse: collapse;
                        margin: 12px 0;
                    }
                    table td {
                        padding: 6px;
                        border: 1px solid #dee2e6;
                    }
                    table td:first-child {
                        font-weight: bold;
                        background: #f8f9fa;
                    }

                    /* ✅ إخفاء أي صور غير مسموح بيها في الطباعة */
                    .print-container img:not(.logo, .qr-code, .signature) {
                        display: none !important;
                    }

                    /* منع كسر محتوى المرفقات */
                    .print-container div[style*="background: #e8f5e8"],
                    .print-container div[style*="background: #f1f1f1"] {
                        page-break-inside: avoid;
                        break-inside: avoid;
                    }
                </style>
            </head>
            <body>
                <div class="print-container">
                    PRINT_CONTENT_PLACEHOLDER
                </div>
                <script>
                    (function() {
                        function closeWindow() {
                            if (!window.closed) {
                                window.close();
                            }
                        }

                        function handlePrint() {
                            window.print();

                            // الطريقة 1: onafterprint
                            window.onafterprint = closeWindow;

                            // الطريقة 2: setTimeout احتياطي
                            setTimeout(closeWindow, 3000);

                            // الطريقة 3: مراقبة إذا المستخدم خبّى الصفحة (بدأ الطباعة)
                            let printed = false;
                            const observer = setInterval(() => {
                                if (printed) return;
                                if (document.visibilityState === 'hidden') {
                                    printed = true;
                                    closeWindow();
                                    clearInterval(observer);
                                }
                            }, 500);
                        }

                        // تأخير بسيط لضمان التحميل
                        setTimeout(handlePrint, 500);
                    })();
                <\/script>
            </body>
            </html>
            `;

            const printWindow = window.open('', '_blank', 'width=800,height=600,resizable,scrollbars=yes');
            printWindow.document.write(printHtml.replace('PRINT_CONTENT_PLACEHOLDER', printContent.innerHTML));
            printWindow.document.close();

            // الطريقة 4: مراقبة من الصفحة الأم — إغلاق قسري بعد 5 ثواني لو لسا مفتوحة
            setTimeout(() => {
                const checkAndClose = setInterval(() => {
                    if (printWindow && !printWindow.closed) {
                        printWindow.close();
                        clearInterval(checkAndClose);
                    } else {
                        clearInterval(checkAndClose);
                    }
                }, 1000);
            }, 5000);
        }

        document.addEventListener('DOMContentLoaded', function() {
            if (typeof window.hideNotificationToast === 'function') {
                window.hideNotificationToast();
            }

            if (document.getElementById('replyRecipients')) {
                const select = document.getElementById('replyRecipients');
                const tomSelect = new TomSelect('#replyRecipients', {
                    plugins: ['remove_button'],
                    maxItems: null,
                    placeholder: 'اختر المستلمين...',
                    valueField: 'id',
                    labelField: 'name',
                    searchField: ['name', 'department'],
                    create: false,
                    render: {
                        option: function(item, escape) {
                            return '<div>' + escape(item.name) + (item.department ? ' - ' + escape(item
                                .department) : '') + (item.isSender ? ' (المرسل)' : '') + '</div>';
                        },
                        item: function(item, escape) {
                            return '<div>' + escape(item.name) + (item.department ? ' - ' + escape(item
                                .department) : '') + (item.isSender ? ' (المرسل)' : '') + '</div>';
                        }
                    },
                    onInitialize: function() {
                        @if ($document->sender)
                            this.addItem({{ $document->sender->id }});
                        @endif
                    }
                });

                const selectAllBtn = document.getElementById('selectAllReplyBtn');
                if (selectAllBtn) {
                    selectAllBtn.addEventListener('click', function() {
                        const allOptions = Array.from(select.options).map(opt => opt.value);
                        tomSelect.setValue(allOptions);
                    });
                }
            }
        });
    </script>

@endsection