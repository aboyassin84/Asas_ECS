@extends('layouts.app')
@section('title', 'عرض الوثيقة: ' . $document->document_number)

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
                    margin-bottom: 10px;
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
                            style="background: #6c757d; color: white; padding: 1px 3px; border-radius: 3px; font-size: 12px;">
                            {{ $document->type }}
                        </span>
                    </div>
                    <div><strong>من:</strong> {{ $document->sender->profile?->official_name ?? $document->sender->name }}</div>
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

                <!-- محتوى إذن الانصراف — نص متدفق -->
                <div style="text-align: center; margin: 8px 0; line-height: 1.8;">
                    <p style="text-align: center; font-size: 15px; margin: 10px 0;">تحية طيبة وبعد،،،</p>

                    <h4 style="text-align: center; font-weight: 700; color: #004d99; margin: 15px 0; font-size: 18px;">
                        {{ $document->title }}
                    </h4>

                    <div
                        style="display: inline-block; text-align: right; direction: rtl; max-width: 100%; font-size: 16px;">
                        <!-- النص المتدفق -->
                        <div
                            style="background: #f8f9fa; padding: 15px; border-radius: 6px; border: 1px solid #e9ecef; margin: 15px 0;">
                            <p style="margin: 0 0 10px 0; line-height: 1.8;">
                                <strong>نرجو تسجيل إذن انصراف للموظف /</strong>
                                <span
                                    style="color: #004d99; font-weight: 700;">{{ $document->data['employee_name'] ?? '--' }}</span>
                                @if ($document->data['job_title'] ?? false)
                                    — <strong>المسمى الوظيفي:</strong> {{ $document->data['job_title'] }}
                                @endif
                                @if ($document->data['department'] ?? false)
                                    — <strong>القسم:</strong> {{ $document->data['department'] }}
                                @endif
                                @if ($document->data['employee_id'] ?? false)
                                    — <strong>الرقم الوظيفي:</strong> {{ $document->data['employee_id'] }}
                                @endif
                            </p>

                            <p style="margin: 10px 0; line-height: 1.8;">
                                <strong>مدة الانصراف:</strong> {{ $document->data['permission_duration'] ?? '--' }} —
                                <strong>من الساعة:</strong> {{ $document->data['start_time'] ?? '--' }}
                                @php
                                    $startHour = intval(explode(':', $document->data['start_time'] ?? '00:00')[0]);
                                    $startPeriod = $startHour >= 12 ? 'مساءً' : 'صباحًا';
                                @endphp
                                <span style="color: #666; font-size: 13px;">({{ $startPeriod }})</span>
                                —
                                <strong>إلى الساعة:</strong> {{ $document->data['end_time'] ?? '--' }}
                                @php
                                    $endHour = intval(explode(':', $document->data['end_time'] ?? '00:00')[0]);
                                    $endPeriod = $endHour >= 12 ? 'مساءً' : 'صباحًا';
                                @endphp
                                <span style="color: #666; font-size: 13px;">({{ $endPeriod }})</span>
                                </p>
                                <p style="margin: 10px 0; line-height: 1.8;">
                                <strong>يوم:</strong> {{ $document->data['permission_date'] ?? '--' }}
                            </p>

                            <p style="margin: 10px 0; line-height: 1.8;">
                                <strong>نوع الإذن:</strong> {{ $document->data['permission_type'] ?? '--' }} —
                                <strong>وتم الموافقة بالإذن عن
                                    طريق الرئيس المباشر:</strong> {{ $document->data['approved_by'] ?? '--' }}
                            </p>

                            <p
                                style="margin: 15px 0 0 0; padding-top: 10px; border-top: 1px dashed #ccc; line-height: 1.8;">
                                <strong>سبب الإذن:</strong><br>
                                {!! nl2br(e($document->data['permission_reason'] ?? 'لم يتم تحديد سبب.')) !!}
                            </p>
                        </div>
                    </div>

                    <p style="margin-top: 20px; font-size: 14px; text-align: center;">
                        <strong>وتفضلوا بقبول فائق الاحترام،</strong>
                    </p>
                </div>

                <!-- ✅ عرض مرفقات الوثيقة الأصلية في الطباعة — نص فقط -->
                @if ($document->attachments->count() > 0)
                    <div
                        style="margin-top: 15px; padding: 8px; background: #f1f1f1; border-radius: 4px; border: 1px solid #ccc; font-size: 13px;">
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

                <!-- التوقيع — ✅ لاصق على أقصى اليسار — المحتوى متوسط جواه -->
                <div class="signature"
                    style="
                        margin-top: 20px;
                        margin-left: 0;
                        margin-right: 0;
                        width: 200px;
                        text-align: center;
                        direction: ltr;
                        unicode-bidi: isolate;
                        float: left;
                        font-size: 14px;
                        line-height: 1.3;
                    ">
                    <p style="margin: 2px 0; font-size: 15px; line-height: 1.3;">
                        {{ $document->sender->profile?->job_title ?? 'ــــــ' }}:
                    </p>
                    <p style="margin: 2px 0; font-size: 16px; line-height: 1.3;">
                        <strong>{{ $document->sender->profile?->official_name ?? $document->sender->name }}</strong>
                    </p>

                    @if ($document->sender->profile && $document->sender->profile->signature_path)
                        <div style="
                            height: 40px;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            margin: 5px auto 0;
                        ">
                            <img class="signature"
                                src="{{ \App\Support\PublicStorage::url($document->sender->profile->signature_path) }}"
                                alt="التوقيع الإلكتروني"
                                style="
                                    height: 100%;
                                    max-height: 40px;
                                    width: auto;
                                    max-width: 180px;
                                    object-fit: contain;
                                    border-bottom: 1px solid #000;
                                    padding-bottom: 2px;
                                ">
                        </div>
                    @else
                        <div style="height: 40px;"></div>
                    @endif
                </div>

                <div style="clear: both;"></div>

                <!-- عرض الردود في الطباعة -->
                @if ($document->replies->isNotEmpty())
                    <div style="margin-top: 20px; padding-top: 15px; border-top: 1px solid #ddd; font-size: 14px;">
                        <h5 style="text-align: right; font-weight: bold; color: #004d99; font-size: 16px;">الردود</h5>
                        @foreach ($document->replies as $reply)
                            <div style="margin-bottom: 15px;">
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
                                        <div style="margin: 5px 0; padding-right: 15px; font-size: 12px; line-height: 1.4;">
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
                                        <img class="signature"
                                            src="{{ \App\Support\PublicStorage::url($reply->user->profile->signature_path) }}"
                                            height="35" alt="التوقيع">
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- الفوتر -->
                <div
                    style="text-align: center; margin-top: 20px; font-size: 12px; color: #777; border-top: 1px solid #eee; padding-top: 10px;">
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

                                @if ($reply->user->profile && $reply->user->profile->signature_path)
                                    <div class="text-center mt-2">
                                        <img src="{{ \App\Support\PublicStorage::url($reply->user->profile->signature_path) }}"
                                            height="50" alt="التوقيع"
                                            style="border-bottom: 1px solid #000; padding-bottom: 5px;">
                                    </div>
                                @else
                                    <div style="height: 50px;"></div>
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
                        <form action="{{ route('documents.reply', $document->id) }}" method="POST" enctype="multipart/form-data">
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
                                    <select name="recipients[]" id="replyRecipients" class="form-control" multiple required>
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

                            <!-- ✅ حقل المرفقات -->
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
                <title>طباعة الوثيقة: {{ $document->document_number }}</title>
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
                        line-height: 1.6;
                    }
                    .print-container {
                        width: 210mm;
                        min-height: 297mm;
                        margin: 0 auto;
                        padding: 10mm;
                        box-sizing: border-box;
                    }
                    .header {
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        border-bottom: 2px double #004d99;
                        padding: 10px 20px;
                        margin-bottom: 10px;
                        height: 130px;
                    }
                    .document-info {
                        background: #f9fbff;
                        border: 1px solid #d0e7ff;
                        border-radius: 4px;
                        padding: 4px;
                        margin-bottom: 10px;
                        font-size: 14px;
                        display: flex;
                        justify-content: space-between;
                        flex-wrap: wrap;
                    }
                    .signature {
                        margin-top: 20px;
                        margin-left: 0;
                        margin-right: 0;
                        width: 200px;
                        text-align: center;
                        direction: ltr;
                        unicode-bidi: isolate;
                        float: left;
                        font-size: 14px;
                        line-height: 1.3;
                    }
                    .signature p {
                        margin: 2px 0 !important;
                        line-height: 1.3 !important;
                    }
                    .signature div[style*="display: flex"] {
                        height: 40px !important;
                        display: flex !important;
                        align-items: center !important;
                        justify-content: center !important;
                        margin: 5px auto 0 !important;
                    }
                    .signature img.signature {
                        height: 100% !important;
                        max-height: 40px !important;
                        width: auto !important;
                        max-width: 180px !important;
                        object-fit: contain !important;
                        border-bottom: 1px solid #000 !important;
                        padding-bottom: 2px !important;
                        display: block !important;
                    }
                    .content-block {
                        background: #f8f9fa;
                        padding: 15px;
                        border-radius: 6px;
                        border: 1px solid #e9ecef;
                        margin: 15px 0;
                        line-height: 1.8;
                    }
                    .content-block p { margin: 0 0 10px 0; }
                    .content-block p:last-child { margin-bottom: 0; }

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

    <!-- Tom Select -->
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.3/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.3/dist/js/tom-select.complete.min.js"></script>
@endsection