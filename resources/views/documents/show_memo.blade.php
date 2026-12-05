@extends('layouts.app')
@section('title', 'عرض الوثيقة: ' . $document->document_number)

@section('content')
    <div class="container" id="container">
        <div class="col-lg-10 mx-auto">

            <!-- معاينة الوثيقة - تصميم احترافي عصري -->
            <div class="print-preview"
                style="
                    width: 210mm;
                    min-height: 297mm;
                    margin: 0 auto;
                    background: #fbf7ee;
                    border: 1px solid #d4a856;
                    border-radius: 12px;
                    padding: 0;
                    box-sizing: border-box;
                    font-family: 'Cairo', 'Tajawal', 'Amiri', sans-serif;
                    font-size: 15px;
                    line-height: 1.8;
                    direction: rtl;
                    text-align: right;
                    box-shadow: 0 18px 40px -24px rgba(18,22,27,.55);
                    overflow: hidden;
                ">

                <!-- ======================== -->
                <!-- الهيدر العصري الاحترافي -->
                <!-- ======================== -->
                <div style="
                    background: linear-gradient(135deg, #12161b 0%, #1b2129 70%, #0f1317 100%);
                    padding: 20px 30px 15px 30px;
                    position: relative;
                    overflow: hidden;
                    border-bottom: 3px solid #d4a856;
                ">
                    <!-- خلفية زخرفية -->
                    <div style="
                        position: absolute;
                        top: -50px;
                        left: -50px;
                        width: 200px;
                        height: 200px;
                        background: rgba(255,255,255,0.03);
                        border-radius: 50%;
                    "></div>
                    <div style="
                        position: absolute;
                        bottom: -80px;
                        right: -30px;
                        width: 300px;
                        height: 300px;
                        background: rgba(255,255,255,0.02);
                        border-radius: 50%;
                    "></div>

                    <div style="
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        position: relative;
                        z-index: 1;
                    ">
                        <!-- الجهة اليمنى: الشعار والاسم -->
                        <div style="display: flex; align-items: center; gap: 18px;">
                            <div style="
                                width: 86px;
                                height: 86px;
                                background: #ffffff;
                                border-radius: 14px;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                border: 2px solid #d4a856;
                                padding: 6px;
                            ">
                                <img src="{{ asset('img/asas-logo.jpg') }}" alt="الشعار"
                                    style="width: 72px; height: 72px; object-fit: contain;">
                            </div>
                            <div>
                                <h2 style="
                                    font-size: 24px;
                                    color: #f0d39a;
                                    margin: 0;
                                    font-weight: 800;
                                    letter-spacing: 1px;
                                    text-shadow: 0 2px 4px rgba(0,0,0,0.2);
                                ">
                                    {{ config('app.company_name') }}
                                </h2>
                                <p style="
                                    margin: 2px 0 0 0;
                                    color: rgba(255,255,255,0.7);
                                    font-size: 13px;
                                    font-weight: 300;
                                    letter-spacing: 0.5px;
                                ">
                                    {{ config('app.company_name_en') }}
                                </p>
                                <p style="
                                    margin: 0;
                                    color: rgba(255,255,255,0.5);
                                    font-size: 11px;
                                    font-weight: 300;
                                ">
                                    الإدارة العامة للمراسلات والأرشفة الإلكترونية
                                </p>
                            </div>
                        </div>

                        <!-- الجهة اليسرى: بطاقة الوثيقة -->
                        <div style="
                            background: rgba(212,168,86,0.12);
                            backdrop-filter: blur(15px);
                            padding: 10px 20px;
                            border-radius: 10px;
                            border: 1px solid rgba(212,168,86,0.35);
                            min-width: 180px;
                            text-align: center;
                        ">
                            <div style="
                                font-size: 11px;
                                color: rgba(255,255,255,0.6);
                                text-transform: uppercase;
                                letter-spacing: 2px;
                                margin-bottom: 4px;
                            ">
                                رقم الإشاري
                            </div>
                            <div style="
                                font-size: 20px;
                                color: #f0d39a;
                                font-weight: 700;
                                letter-spacing: 1px;
                                font-family: 'Courier New', monospace;
                            ">
                                {{ $document->document_number }}
                            </div>
                            <div style="
                                display: flex;
                                justify-content: center;
                                gap: 20px;
                                margin-top: 5px;
                                font-size: 11px;
                                color: rgba(255,255,255,0.6);
                            ">
                                <span>📅 {{ $document->issued_at?->format('Y/m/d') }}</span>
                                <span>📌 {{ $document->type }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- شريط حالة الوثيقة -->
                    <div style="
                        margin-top: 12px;
                        padding-top: 10px;
                        border-top: 1px solid rgba(255,255,255,0.08);
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        position: relative;
                        z-index: 1;
                    ">
                        <div style="display: flex; gap: 25px; font-size: 12px; color: rgba(255,255,255,0.6);">
                            <span><span style="color: rgba(255,255,255,0.8); font-weight: 500;">المرسل:</span> {{ $document->sender->profile?->official_name ?? $document->sender->name }}</span>
                            <span><span style="color: rgba(255,255,255,0.8); font-weight: 500;">الجهة:</span> {{ $document->sender->profile?->department ?? 'غير محدد' }}</span>
                            @if(isset($document->data['reference_number']))
                                <span><span style="color: rgba(255,255,255,0.8); font-weight: 500;">رقم الإشارة المرجعي:</span> {{ $document->data['reference_number'] }}</span>
                            @endif
                        </div>
                        <div style="
                            background: rgba(255,255,255,0.1);
                            padding: 4px 15px;
                            border-radius: 20px;
                            font-size: 11px;
                            color: rgba(255,255,255,0.7);
                            border: 1px solid rgba(255,255,255,0.1);
                        ">
                            <i class="fas fa-shield-alt"></i> وثيقة رسمية
                        </div>
                    </div>
                </div>

                <!-- ======================== -->
                <!-- محتوى الوثيقة -->
                <!-- ======================== -->
                <div style="padding: 20px 30px 25px 30px;">

                    <!-- بطاقة المستلمين -->
                    @php
                        $recipientDetails = [];
                        foreach ($document->recipient_ids ?? [] as $recipientId) {
                            $user = \App\Models\User::with('profile')->find($recipientId);
                            if (!$user) continue;
                            $name = $user->profile?->official_name ?? $user->name;
                            $job = $user->profile?->job_title ?? '';
                            $dept = $user->profile?->department ?? '';
                            $recipientDetails[] = "{$name}" . ($job ? " — {$job}" : '') . ($dept ? " ({$dept})" : '');
                        }
                        $recipientsWithJob = implode('، ', $recipientDetails);
                    @endphp

                    <div style="
                        background: linear-gradient(135deg, #fff8e8 0%, #f4ead2 100%);
                        border-radius: 10px;
                        padding: 12px 20px;
                        margin-bottom: 18px;
                        border-right: 5px solid #d4a856;
                        box-shadow: 0 2px 8px rgba(184,138,51,0.12);
                    ">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <span style="
                                background: #12161b;
                                color: #f0d39a;
                                padding: 2px 10px;
                                border-radius: 4px;
                                font-size: 12px;
                                font-weight: 700;
                            ">
                                إلى
                            </span>
                            <span style="font-size: 15px; font-weight: 500; color: #1c232c;">
                                السيد / {!! $recipientsWithJob ?: '--' !!}
                            </span>
                        </div>
                    </div>

                    <!-- CC -->
                    @if($document->cc_recipients && count($document->cc_recipients) > 0)
                        <div style="
                            background: #f0fafc;
                            border-radius: 8px;
                            padding: 8px 18px;
                            margin-bottom: 15px;
                            border-right: 4px solid #17a2b8;
                            font-size: 13px;
                            color: #2c3e50;
                        ">
                            <span style="
                                background: #17a2b8;
                                color: white;
                                padding: 1px 10px;
                                border-radius: 3px;
                                font-size: 11px;
                                font-weight: 700;
                                margin-left: 8px;
                            ">
                                CC
                            </span>
                            @foreach($document->cc_recipients as $ccUserId)
                                @php
                                    $user = \App\Models\User::with('profile')->find($ccUserId);
                                    if (!$user) continue;
                                @endphp
                                {{ $user->profile?->official_name ?? $user->name }}{{ !$loop->last ? '، ' : '' }}
                            @endforeach
                        </div>
                    @endif

                    <!-- العنوان -->
                    <div style="
                        text-align: center;
                        margin: 10px 0 15px 0;
                        padding: 10px 0;
                        border-bottom: 2px solid #e8edf4;
                        border-top: 2px solid #e8edf4;
                    ">
                        <h3 style="
                            font-size: 20px;
                            font-weight: 700;
                            color: #0a1628;
                            margin: 0;
                            letter-spacing: 0.5px;
                        ">
                            <span style="color: #1a3c5e; font-weight: 300; font-size: 16px;">الموضوع /</span>
                            {{ $document->title }}
                        </h3>
                    </div>

                    <!-- المحتوى -->
                    <div style="
                        padding: 5px 10px;
                        line-height: 2.2;
                        font-size: 15px;
                    ">
                        <p style="
                            text-align: center;
                            font-size: 16px;
                            margin: 5px 0 20px 0;
                            color: #555;
                            font-weight: 500;
                        ">
                            تحية طيبة وبعد،،،
                        </p>

                        <div style="
                            text-align: right;
                            padding: 0 15px;
                            line-height: 2.4;
                            color: #2c3e50;
                        ">
                            {!! nl2br(e($document->data['content'] ?? '')) !!}
                        </div>

                        <p style="
                            text-align: center;
                            margin: 25px 0 15px 0;
                            font-size: 16px;
                            color: #555;
                            font-weight: 500;
                        ">
                            وتفضلوا بقبول فائق الاحترام،
                        </p>
                    </div>

                    <!-- التوقيع -->
                    <div style="
                        margin-top: 25px;
                        display: flex;
                        justify-content: flex-end;
                        padding-top: 15px;
                        border-top: 2px solid #e8edf4;
                    ">
                        <div style="
                            text-align: center;
                            min-width: 200px;
                            padding: 10px 25px;
                            background: linear-gradient(135deg, #f8faff 0%, #f0f5ff 100%);
                            border-radius: 10px;
                            border: 1px solid #e8edf4;
                        ">
                            @if ($document->sender->profile && $document->sender->profile->signature_path)
                                <img src="{{ \App\Support\PublicStorage::url($document->sender->profile->signature_path) }}"
                                    height="40" alt="التوقيع الإلكتروني"
                                    style="border-bottom: 2px solid #1a3c5e; padding-bottom: 5px; margin-bottom: 5px;">
                            @else
                                <div style="
                                    height: 40px;
                                    border-bottom: 2px solid #1a3c5e;
                                    margin-bottom: 5px;
                                "></div>
                            @endif
                            <div style="
                                font-size: 16px;
                                font-weight: 700;
                                color: #0a1628;
                            ">
                                {{ $document->sender->profile?->official_name ?? $document->sender->name }}
                            </div>
                            <div style="
                                font-size: 13px;
                                color: #666;
                            ">
                                {{ $document->sender->profile?->job_title ?? '_____' }}
                            </div>
                        </div>
                    </div>

                    <!-- المرفقات داخل المعاينة -->
                    @if ($document->attachments->count() > 0)
                        <div style="
                            margin-top: 15px;
                            padding: 10px 15px;
                            background: #f8faff;
                            border-radius: 8px;
                            border: 1px dashed #c0cfde;
                        ">
                            <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                <span style="
                                    background: #1a3c5e;
                                    color: white;
                                    padding: 2px 12px;
                                    border-radius: 4px;
                                    font-size: 11px;
                                    font-weight: 600;
                                ">
                                    <i class="fas fa-paperclip"></i> المرفقات
                                </span>
                                @foreach ($document->attachments as $attachment)
                                    <span style="
                                        background: white;
                                        padding: 4px 12px;
                                        border-radius: 20px;
                                        border: 1px solid #e0e6ed;
                                        font-size: 12px;
                                        color: #2c3e50;
                                    ">
                                        📎 {{ $attachment->original_name }}
                                        ({{ number_format($attachment->size / 1024, 1) }} KB)
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- الردود داخل المعاينة -->
                    @if ($document->replies->isNotEmpty())
                        <div style="
                            margin-top: 20px;
                            padding-top: 15px;
                            border-top: 2px solid #e8edf4;
                        ">
                            <h5 style="
                                font-size: 14px;
                                color: #1a3c5e;
                                margin: 0 0 12px 0;
                                font-weight: 700;
                            ">
                                <span style="
                                    background: #1a3c5e;
                                    color: white;
                                    padding: 2px 14px;
                                    border-radius: 4px;
                                    font-size: 12px;
                                    margin-left: 10px;
                                ">
                                    الردود
                                </span>
                            </h5>
                            @foreach ($document->replies as $reply)
                                <div style="
                                    margin-bottom: 12px;
                                    padding: 12px 18px;
                                    background: #f8faff;
                                    border-radius: 8px;
                                    border-right: 4px solid #28a745;
                                ">
                                    <div style="
                                        display: flex;
                                        justify-content: space-between;
                                        align-items: center;
                                        font-size: 13px;
                                        color: #555;
                                        margin-bottom: 5px;
                                    ">
                                        <span style="font-weight: 600; color: #1a3c5e;">
                                            {{ $reply->user->profile?->official_name ?? $reply->user->name }}
                                            <span style="font-weight: 400; color: #888; font-size: 12px;">
                                                ({{ $reply->user->profile?->job_title ?? '' }})
                                            </span>
                                        </span>
                                        <span style="color: #999; font-size: 12px;">
                                            {{ $reply->created_at->format('Y/m/d') }}
                                        </span>
                                    </div>
                                    <div style="
                                        font-size: 14px;
                                        line-height: 1.8;
                                        padding: 5px 5px 0 5px;
                                    ">
                                        {!! nl2br(e($reply->content)) !!}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- الفوتر -->
                    <div style="
                        margin-top: 20px;
                        padding-top: 10px;
                        border-top: 1px solid #e8edf4;
                        text-align: center;
                        font-size: 10px;
                        color: #aaa;
                        line-height: 1.6;
                    ">
                        <div style="
                            background: #f8faff;
                            padding: 6px 0;
                            border-radius: 6px;
                        ">
                            <span style="color: #1a3c5e; font-weight: 500;">✓</span>
                            هذه الوثيقة صادرة إلكترونياً من نظام المراسلات الإلكتروني
                            <span style="color: #ccc; margin: 0 8px;">|</span>
                            {{ config('app.company_name') }}
                            <span style="color: #ccc; margin: 0 8px;">|</span>
                            {{ now()->format('Y/m/d H:i') }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- ========================================== -->
            <!-- شريط الأدوات السفلي - زر الطباعة وعرض المرفقات والردود -->
            <!-- ========================================== -->
            <div class="mt-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div class="d-flex flex-wrap gap-2">
                    <!-- زر الطباعة -->
                    <button onclick="printDocument()" class="btn btn-primary px-4 py-2 rounded-pill shadow-sm">
                        <i class="fas fa-print me-2"></i>طباعة الوثيقة
                    </button>

                    <!-- زر عرض المرفقات -->
                    @if ($document->attachments->count() > 0)
                        <button type="button" class="btn btn-warning px-4 py-2 rounded-pill shadow-sm" 
                                data-bs-toggle="modal" data-bs-target="#attachmentsModal">
                            <i class="fas fa-paperclip me-2"></i>
                            المرفقات ({{ $document->attachments->count() }})
                        </button>
                    @endif

                    <!-- زر عرض الردود -->
                    @if ($document->replies->count() > 0)
                        <button type="button" class="btn btn-success px-4 py-2 rounded-pill shadow-sm" 
                                data-bs-toggle="modal" data-bs-target="#repliesModal">
                            <i class="fas fa-reply-all me-2"></i>
                            الردود ({{ $document->replies->count() }})
                        </button>
                    @endif

                    <!-- زر الرجوع -->
                    <a href="{{ route('documents.inbox') }}" class="btn btn-outline-secondary px-4 py-2 rounded-pill">
                        <i class="fas fa-arrow-right me-2"></i>رجوع
                    </a>
                </div>

                <!-- حالة الوثيقة -->
                <div>
                    <span class="badge bg-success rounded-pill px-3 py-2">
                        <i class="fas fa-check-circle me-1"></i>
                        تم الإرسال
                    </span>
                    <span class="badge bg-info text-dark rounded-pill px-3 py-2 ms-2">
                        <i class="far fa-clock me-1"></i>
                        {{ $document->created_at->diffForHumans() }}
                    </span>
                </div>
            </div>

            <!-- ========================================== -->
            <!-- عرض المرفقات في الصفحة (خارج الطباعة) -->
            <!-- ========================================== -->
            @if ($document->attachments->count() > 0)
                <div class="card mt-4 shadow-sm border-0 attachments-section">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-paperclip me-2 text-primary"></i>المرفقات
                            <span class="badge bg-primary rounded-pill ms-2">{{ $document->attachments->count() }}</span>
                        </h5>
                        <div>
                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#attachmentsModal">
                                <i class="fas fa-expand me-1"></i> عرض الكل
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            @foreach ($document->attachments as $attachment)
                                @php
                                    $extension = pathinfo($attachment->original_name, PATHINFO_EXTENSION);
                                    $isImage = in_array(strtolower($extension), [
                                        'jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'
                                    ]);
                                    $icon = 'fa-file';
                                    $color = 'text-secondary';
                                    if (in_array(strtolower($extension), ['pdf'])) {
                                        $icon = 'fa-file-pdf';
                                        $color = 'text-danger';
                                    } elseif (in_array(strtolower($extension), ['doc', 'docx'])) {
                                        $icon = 'fa-file-word';
                                        $color = 'text-primary';
                                    } elseif (in_array(strtolower($extension), ['xls', 'xlsx'])) {
                                        $icon = 'fa-file-excel';
                                        $color = 'text-success';
                                    } elseif (in_array(strtolower($extension), ['zip', 'rar', '7z'])) {
                                        $icon = 'fa-file-archive';
                                        $color = 'text-warning';
                                    } elseif ($isImage) {
                                        $icon = 'fa-file-image';
                                        $color = 'text-info';
                                    }
                                @endphp
                                <div class="col-md-6 col-lg-4">
                                    <div class="border p-3 rounded bg-light text-center h-100">
                                        @if ($isImage)
                                            <img src="{{ \App\Support\PublicStorage::url($attachment->file_path) }}"
                                                class="img-fluid rounded mb-2"
                                                style="max-height: 150px; width: 100%; object-fit: cover; cursor: pointer;"
                                                alt="{{ $attachment->original_name }}"
                                                onclick="previewImage('{{ \App\Support\PublicStorage::url($attachment->file_path) }}')">
                                        @else
                                            <div class="mb-2">
                                                <i class="fas {{ $icon }} fa-4x {{ $color }}"></i>
                                            </div>
                                        @endif
                                        <h6 class="mb-1 text-truncate" title="{{ $attachment->original_name }}">
                                            {{ Str::limit($attachment->original_name, 25) }}
                                        </h6>
                                        <small class="text-muted">{{ number_format($attachment->size / 1024, 1) }} KB</small>
                                        <div class="d-flex justify-content-center gap-2 mt-2">
                                            <a href="{{ \App\Support\PublicStorage::url($attachment->file_path) }}"
                                               class="btn btn-sm btn-outline-success" target="_blank">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('attachment.download', $attachment->id) }}"
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-download"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <!-- ========================================== -->
            <!-- مودال عرض المرفقات بالكامل -->
            <!-- ========================================== -->
            @if ($document->attachments->count() > 0)
            <div class="modal fade" id="attachmentsModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header bg-dark text-white">
                            <h5 class="modal-title">
                                <i class="fas fa-paperclip me-2"></i>
                                جميع المرفقات ({{ $document->attachments->count() }})
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row g-3">
                                @foreach ($document->attachments as $attachment)
                                    @php
                                        $extension = pathinfo($attachment->original_name, PATHINFO_EXTENSION);
                                        $isImage = in_array(strtolower($extension), [
                                            'jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'
                                        ]);
                                        $icon = 'fa-file';
                                        $color = 'text-secondary';
                                        if (in_array(strtolower($extension), ['pdf'])) {
                                            $icon = 'fa-file-pdf';
                                            $color = 'text-danger';
                                        } elseif (in_array(strtolower($extension), ['doc', 'docx'])) {
                                            $icon = 'fa-file-word';
                                            $color = 'text-primary';
                                        } elseif (in_array(strtolower($extension), ['xls', 'xlsx'])) {
                                            $icon = 'fa-file-excel';
                                            $color = 'text-success';
                                        } elseif (in_array(strtolower($extension), ['zip', 'rar', '7z'])) {
                                            $icon = 'fa-file-archive';
                                            $color = 'text-warning';
                                        } elseif ($isImage) {
                                            $icon = 'fa-file-image';
                                            $color = 'text-info';
                                        }
                                    @endphp
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center p-3 border rounded bg-light">
                                            @if ($isImage)
                                                <img src="{{ \App\Support\PublicStorage::url($attachment->file_path) }}"
                                                    style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px; cursor: pointer;"
                                                    onclick="previewImage('{{ \App\Support\PublicStorage::url($attachment->file_path) }}')">
                                            @else
                                                <i class="fas {{ $icon }} fa-3x {{ $color }} me-3"></i>
                                            @endif
                                            <div class="flex-grow-1 me-2">
                                                <div class="fw-bold text-truncate" title="{{ $attachment->original_name }}">
                                                    {{ $attachment->original_name }}
                                                </div>
                                                <small class="text-muted">
                                                    {{ number_format($attachment->size / 1024, 2) }} KB
                                                    @if($attachment->mime_type)
                                                        · {{ $attachment->mime_type }}
                                                    @endif
                                                </small>
                                            </div>
                                            <div class="d-flex gap-1">
                                                <a href="{{ \App\Support\PublicStorage::url($attachment->file_path) }}"
                                                   class="btn btn-sm btn-outline-success" target="_blank">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('attachment.download', $attachment->id) }}"
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-download"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="modal-footer">
                            
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- ========================================== -->
            <!-- مودال عرض الردود -->
            <!-- ========================================== -->
            @if ($document->replies->count() > 0)
            <div class="modal fade" id="repliesModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header bg-success text-white">
                            <h5 class="modal-title">
                                <i class="fas fa-reply-all me-2"></i>الردود
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body" style="max-height: 500px; overflow-y: auto;">
                            @foreach ($document->replies as $reply)
                                <div class="card mb-3 border-0 shadow-sm">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="card-subtitle mb-1">
                                                    <i class="fas fa-user-circle text-primary me-1"></i>
                                                    {{ $reply->user->profile?->official_name ?? $reply->user->name }}
                                                    <small class="text-muted ms-2">
                                                        {{ $reply->user->profile?->job_title ?? '' }}
                                                    </small>
                                                </h6>
                                                <small class="text-muted">
                                                    <i class="far fa-clock me-1"></i>
                                                    {{ $reply->created_at->format('Y/m/d H:i') }}
                                                </small>
                                            </div>
                                            <span class="badge bg-light text-dark">
                                                #{{ $loop->iteration }}
                                            </span>
                                        </div>
                                        <div class="mt-2" style="border-right: 3px solid #28a745; padding-right: 15px;">
                                            {!! nl2br(e($reply->content)) !!}
                                        </div>
                                        @if ($reply->attachments->count() > 0)
                                            <div class="mt-2">
                                                <small class="text-muted">
                                                    <i class="fas fa-paperclip me-1"></i>
                                                    مرفقات ({{ $reply->attachments->count() }}):
                                                </small>
                                                @foreach ($reply->attachments as $att)
                                                    <span class="badge bg-light text-dark border ms-1">
                                                        📎 {{ $att->original_name }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- ========================================== -->
            <!-- مودال معاينة الصور -->
            <!-- ========================================== -->
            <div class="modal fade" id="imagePreviewModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-dark text-white">
                            <h5 class="modal-title">معاينة الصورة</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body text-center">
                            <img id="previewImage" src="" alt="معاينة" style="max-width: 100%; max-height: 75vh;">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                            <a id="downloadImageBtn" href="#" class="btn btn-primary">
                                <i class="fas fa-download me-1"></i>تحميل
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ========================================== -->
            <!-- عرض الردود في الصفحة (خارج الطباعة) -->
            <!-- ========================================== -->
            @if ($document->replies->isNotEmpty())
                <div class="card mt-4 shadow-sm">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-reply-all me-2 text-success"></i>الردود</h5>
                        <span class="badge bg-success rounded-pill">{{ $document->replies->count() }}</span>
                    </div>
                    <div class="card-body">
                        @foreach ($document->replies as $reply)
                            <div class="border-bottom pb-3 mb-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <p class="mb-0">
                                        <strong>{{ $reply->user->profile?->official_name ?? $reply->user->name }}</strong>
                                        <small class="text-muted">({{ $reply->user->profile?->job_title ?? '' }})</small>
                                    </p>
                                    <small class="text-muted">{{ $reply->created_at->format('Y-m-d H:i') }}</small>
                                </div>
                                <div style="text-align: right; line-height: 1.8; font-size: 16px; direction: rtl; padding-right: 15px; border-right: 3px solid #28a745; margin-top: 8px;">
                                    {!! nl2br(e($reply->content)) !!}
                                </div>

                                @if ($reply->attachments->count() > 0)
                                    <div class="mt-3">
                                        <small class="text-muted">
                                            <i class="fas fa-paperclip me-1"></i> مرفقات الرد:
                                        </small>
                                        @foreach ($reply->attachments as $attachment)
                                            <span class="badge bg-light text-dark border ms-1">
                                                📎 {{ $attachment->original_name }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- ========================================== -->
            <!-- نموذج الرد (من الكود القديم) -->
            <!-- ========================================== -->
            @php
                $userId = Auth::id();
                $isEligibleToReply =
                    in_array($userId, array_map('intval', $document->recipient_ids ?? [])) ||
                    $document->replies->contains(function ($reply) use ($userId) {
                        return in_array($userId, array_map('intval', $reply->recipient_ids ?? []));
                    });
                $hasReplied = $document->replies->where('user_id', $userId)->isNotEmpty();
                $recipientsList = \App\Models\User::where('id', '!=', $userId)
                ->where('role', '!=', 'admin')
                ->get();
            @endphp

            @if ($isEligibleToReply && !$hasReplied)
                <div class="card mt-4 shadow-sm">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">📝 إضافة رد</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('documents.reply', $document->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">محتوى الرد</label>
                                <textarea name="content" class="form-control" rows="4" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">إرسال الرد إلى</label>
                                <div class="input-group">
                                    <select name="recipient_ids[]" id="replyRecipients" class="form-control" multiple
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
                            </div>
                            <div class="mb-3">
                                <label class="form-label">مرفقات (اختياري)</label>
                                <input type="file" name="attachments[]" class="form-control" multiple
                                    accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                            </div>
                            <button type="submit" class="btn btn-success">إرسال الرد</button>
                        </form>
                    </div>
                </div>
            @elseif ($isEligibleToReply && $hasReplied)
                <div class="alert alert-info mt-4">
                    <i class="fas fa-check-circle"></i>
                    لقد قمت بالرد على هذه الوثيقة.
                </div>
            @endif

        </div>
    </div>

    <!-- Tom Select -->
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.3/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.3/dist/js/tom-select.complete.min.js"></script>

    <!-- ========================================== -->
    <!-- سكريبت الطباعة المحسن -->
    <!-- ========================================== -->
    <script>
function printDocument() {
    const printContent = document.querySelector('.print-preview');
    if (!printContent) {
        alert('لم يتم العثور على معاينة الطباعة.');
        return;
    }

    const printWindow = window.open('', '_blank', 'width=800,height=600');

    printWindow.document.write(`
        <!DOCTYPE html>
        <html lang="ar" dir="rtl">
        <head>
            <meta charset="UTF-8">
            <title>طباعة الوثيقة: {{ $document->document_number }}</title>
            <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700&family=Cairo:wght@300;400;600;700&family=Amiri&display=swap" rel="stylesheet">
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
            <style>
                /* ======================================== */
                /* إعدادات صفحة الطباعة */
                /* ======================================== */
                @page {
                    margin: 10mm !important;
                    size: A4 portrait;
                }
                
                body {
                    margin: 0 !important;
                    padding: 0 !important;
                    background: white;
                    font-family: 'Tajawal', 'Cairo', 'Amiri', sans-serif;
                    direction: rtl;
                    text-align: right;
                    font-size: 14px;
                    line-height: 1.8;
                    color: #1a1a1a;
                }
                
                .print-container {
                    width: 100% !important;
                    margin: 0 auto;
                    padding: 0 !important;
                    box-sizing: border-box;
                }
                
                .print-container * {
                    direction: rtl;
                }
                
                .print-container > div {
                    page-break-inside: avoid !important;
                    break-inside: avoid !important;
                }
                
                /* ======================================== */
                /* إخفاء جميع العناصر الزخرفية */
                /* ======================================== */
                .print-container .print-preview [style*="position: absolute"] {
                    display: none !important;
                }
                
                .print-container .print-preview [style*="border-radius: 50%"] {
                    display: none !important;
                }
                
                .print-container .print-preview [style*="backdrop-filter"] {
                    backdrop-filter: none !important;
                }
                
                /* إخفاء الأيقونات */
                .fa, .fas, .far, .fal, .fab, i[class*="fa-"] {
                    display: none !important;
                }
                
                /* إخفاء QR Code */
                .print-container .print-preview [src*="data:image/svg+xml;base64"] {
                    display: none !important;
                }
                
                /* ======================================== */
                /* تحسين الهيدر للطباعة */
                /* ======================================== */
                .print-container .print-preview {
                    border: none !important;
                    border-radius: 0 !important;
                    box-shadow: none !important;
                    background: white !important;
                    padding: 0 !important;
                    width: 100% !important;
                    min-height: auto !important;
                }
                
                /* الهيدر */
                .print-container .print-preview > div:first-child {
                    background: #0a1628 !important;
                    padding: 15px 20px !important;
                    border-radius: 0 !important;
                }
                
                /* إزالة الخلفيات الزخرفية */
                .print-container .print-preview > div:first-child [style*="position: absolute"] {
                    display: none !important;
                }
                
                /* الشعار */
                .print-container .print-preview [style*="width: 75px"] {
                    width: 60px !important;
                    height: 60px !important;
                    background: rgba(255,255,255,0.1) !important;
                    border: 1px solid rgba(255,255,255,0.2) !important;
                }
                
                .print-container .print-preview [style*="width: 75px"] img {
                    width: 45px !important;
                    height: 45px !important;
                }
                
                /* اسم الشركة */
                .print-container .print-preview h2 {
                    font-size: 20px !important;
                    color: #ffffff !important;
                }
                
                .print-container .print-preview p {
                    color: rgba(255,255,255,0.7) !important;
                }
                
                /* بطاقة رقم الإشاري */
                .print-container .print-preview [style*="min-width: 180px"] {
                    background: rgba(255,255,255,0.1) !important;
                    padding: 8px 15px !important;
                    min-width: 150px !important;
                }
                
                .print-container .print-preview [style*="min-width: 180px"] div {
                    color: #ffffff !important;
                }
                
                /* شريط المعلومات */
                .print-container .print-preview [style*="border-top: 1px solid rgba(255,255,255,0.08)"] {
                    border-top: 1px solid rgba(255,255,255,0.1) !important;
                }
                
                .print-container .print-preview [style*="border-top: 1px solid rgba(255,255,255,0.08)"] span {
                    color: rgba(255,255,255,0.7) !important;
                }
                
                /* ======================================== */
                /* تحسين المحتوى الداخلي */
                /* ======================================== */
                .print-container .print-preview > div:last-child {
                    padding: 15px 20px !important;
                }
                
                /* بطاقة المستلمين */
                .print-container .print-preview [style*="background: linear-gradient(135deg, #f0f5ff"] {
                    background: #f0f5ff !important;
                    border-right: 4px solid #1a3c5e !important;
                    padding: 10px 15px !important;
                }
                
                /* CC */
                .print-container .print-preview [style*="background: #f0fafc"] {
                    background: #f0fafc !important;
                    border-right: 3px solid #17a2b8 !important;
                }
                
                /* العنوان */
                .print-container .print-preview h3 {
                    font-size: 18px !important;
                    color: #0a1628 !important;
                }
                
                /* المحتوى */
                .print-container .print-preview [style*="line-height: 2.2"] {
                    line-height: 2.2 !important;
                }
                
                /* التوقيع */
                .print-container .print-preview [style*="background: linear-gradient(135deg, #f8faff"] {
                    background: #f8faff !important;
                    border: 1px solid #e8edf4 !important;
                }
                
                /* المرفقات */
                .print-container .print-preview [style*="background: #f8faff"] {
                    background: #f8faff !important;
                }
                
                /* الفوتر */
                .print-container .print-preview [style*="background: #f8faff; padding: 6px 0"] {
                    background: #f8faff !important;
                    font-size: 10px !important;
                }
                
                /* ======================================== */
                /* تحسين الردود في الطباعة */
                /* ======================================== */
                .print-container .print-preview [style*="background: #f8faff; border-radius: 8px; border-right: 4px solid #28a745"] {
                    background: #f8faff !important;
                    border-right: 3px solid #28a745 !important;
                    padding: 10px 15px !important;
                }
                
                /* ======================================== */
                /* عام */
                /* ======================================== */
                .print-container .print-preview [style*="box-shadow"] {
                    box-shadow: none !important;
                }
                
                .print-container .print-preview [style*="border-radius"] {
                    border-radius: 4px !important;
                }
                
                /* منع تكسر الصفحات */
                .print-container .print-preview > div {
                    page-break-inside: avoid !important;
                    break-inside: avoid !important;
                }
            </style>
        </head>
        <body>
            <div class="print-container">
                ${printContent.innerHTML}
            </div>
            <script>
                window.onload = function() {
                    setTimeout(function() {
                        window.print();
                        window.onafterprint = function() {
                            window.close();
                        };
                        setTimeout(function() {
                            if (!window.closed) {
                                window.close();
                            }
                        }, 3000);
                    }, 500);
                };
            <\/script>
        </body>
        </html>
    `);

    printWindow.document.close();
}        // دالة معاينة الصور
        function previewImage(imageUrl) {
            const modal = new bootstrap.Modal(document.getElementById('imagePreviewModal'));
            const img = document.getElementById('previewImage');
            const downloadBtn = document.getElementById('downloadImageBtn');
            
            img.src = imageUrl;
            downloadBtn.href = imageUrl;
            modal.show();
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // تهيئة Tom Select فقط إذا كان العنصر موجودًا
            const selectElement = document.getElementById('replyRecipients');
            if (selectElement) {
                new TomSelect(selectElement, {
                    plugins: ['remove_button'],
                    placeholder: 'اختر المستلمين...',
                    render: {
                        option: function(data, escape) {
                            return `<div>${escape(data.text)}</div>`;
                        },
                        item: function(data, escape) {
                            return `<div>${escape(data.text)}</div>`;
                        }
                    }
                });
            }

            // زر اختيار الكل للردود
            const selectAllReplyBtn = document.getElementById('selectAllReplyBtn');
            if (selectAllReplyBtn) {
                selectAllReplyBtn.addEventListener('click', function() {
                    const select = document.getElementById('replyRecipients');
                    if (select) {
                        const options = select.options;
                        for (let i = 0; i < options.length; i++) {
                            options[i].selected = true;
                        }
                        select.dispatchEvent(new Event('change'));
                    }
                });
            }
        });
    </script>

    <!-- إضافة CSS -->
    <style>
        @media print {
            .print-preview {
                page-break-inside: avoid;
                break-inside: avoid;
            }
            .recipients-list {
                display: block !important;
            }
            .recipient-item {
                display: block;
                margin-bottom: 3px;
            }
        }

        .modal-content {
            border-radius: 16px;
            overflow: hidden;
        }

        .btn {
            transition: all 0.3s ease;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        .btn:active {
            transform: scale(0.97);
        }

        .attachments-section .card-header {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }

        .modal-body::-webkit-scrollbar {
            width: 6px;
        }
        .modal-body::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        .modal-body::-webkit-scrollbar-thumb {
            background: #c1c7cd;
            border-radius: 10px;
        }
        .modal-body::-webkit-scrollbar-thumb:hover {
            background: #a0a7ae;
        }
    </style>

@endsection