<!-- الهيدر + كود QR مع تنسيق محاذاة محكم -->
<div
    style="
    display: flex;
    justify-content: center;
    align-items: center;
    position: relative;
    border-bottom: 2px double #004d99;
    padding-bottom: 8px;
    margin-bottom: 10px;
    direction: rtl;
">

    <!-- كود QR -->
    <div class="qr-code"
        style="
        position: absolute;
        top: 5px;
        left: 10px;
        width: 80px;
        height: 80px;
    ">
        <img src="data:image/svg+xml;base64,{{ base64_encode(QrCode::format('svg')->size(80)->generate(route('documents.show', $document->id))) }}"
            alt="QR Code" width="80" height="80">
    </div>

    <!-- العنوان واللوجو -->
    <div style="text-align: center;">
        <img src="{{ asset('img/asas-logo.jpg') }}" alt="اللوجو"
            style="height: 50px; width: auto; max-width: 100%; object-fit: contain; display: block; margin: 0 auto;">
        <h3 style="font-size: 18px; color: #004d99; margin: 3px 0; font-weight: 700;">
            {{ config('app.company_name') }}
        </h3>
        <p style="margin: 0; color: #555; font-size: 12px;">
            {{ config('app.company_name_en') }}
        </p>
    </div>
</div>

<!-- معلومات الوثيقة -->
<div class="document-info"
    style="
    background: #f9fbff;
    border: 1px solid #d0e7ff;
    border-radius: 4px;
    padding: 6px;
    margin-bottom: 12px;
    font-size: 12px;
">
    <div class="row">
        <div class="col-6"><strong>رقم الإشاري:</strong> {{ $document->document_number }}</div>
        <div class="col-6"><strong>التاريخ:</strong> {{ $document->issued_at?->format('Y-m-d') }}</div>
    </div>
    <div class="row mt-1">
        <div class="col-6"><strong>النوع:</strong>
            <span
                style="background: #6c757d; color: white; padding: 2px 4px; border-radius: 3px; font-size: 10px;">داخلي</span>
        </div>
        <div class="col-6"><strong>من:</strong>
            {{ $document->sender->profile?->official_name ?? $document->sender->name }}</div>
    </div>
</div>

<!-- السيد / اسم المستخدم الحالي -->
<p style="text-align: right; margin-right: 20mm; font-size: 15px; margin-bottom: 8px;">
    <strong>السيد / {{ Auth::user()->profile?->official_name ?? Auth::user()->name }}</strong>
</p>

<!-- محتوى المذكرة -->
<div style="text-align: center; margin: 15px 0; line-height: 2.2;">

    <!-- تحية طيبة وبعد -->
    <p style="text-align: left; margin-left: 25mm; font-size: 14px;">تحية طيبة وبعد،،،</p>

    <!-- العنوان -->
    <h4 style="text-align: center; font-weight: 700; color: #004d99; margin: 15px 0; font-size: 16px;">
        {{ $document->title }}
    </h4>

    <!-- المحتوى -->
    <div style="display: inline-block; text-align: right; direction: rtl; max-width: 80%; font-size: 15px;">
        {!! nl2br(e($document->data['content'])) !!}
    </div>

    <p style="margin-top: 25px; font-size: 14px;">وتفضلوا بقبول فائق الاحترام،</p>
</div>

<!-- التوقيع -->
<div class="signature text-center" style="margin-top: 50px;">
    <p style="margin: 2px 0; font-size: 14px;">المرسل:</p>
    <p style="margin: 2px 0; font-size: 15px;">
        <strong>{{ $document->sender->profile?->official_name ?? $document->sender->name }}</strong>
    </p>
    <p style="margin: 2px 0; font-size: 13px;">
        {{ $document->sender->profile?->job_title ?? 'الوظيفة غير محددة' }}
    </p>
    @if ($document->sender->profile && $document->sender->profile->signature_path)
        <img src="{{ asset('storage/' . $document->sender->profile->signature_path) }}" height="50"
            alt="التوقيع الإلكتروني" style="border-bottom: 1px solid #000; padding-bottom: 3px;">
    @else
        <div style="height: 50px;"></div>
    @endif
</div>

<!-- الردود -->
@if ($document->replies->isNotEmpty())
    <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd;">
        @foreach ($document->replies as $reply)
            <p style="text-align: right; font-size: 14px; margin: 5px 0;">
                <strong>رد من: {{ $reply->user->profile?->official_name ?? $reply->user->name }}</strong>
                <span style="color: #777; font-size: 12px;"> ({{ $reply->created_at->format('Y-m-d') }})</span>
            </p>
            <div style="text-align: right; line-height: 1.8; font-size: 14px; margin: 10px 0;">
                {!! nl2br(e($reply->content)) !!}
            </div>
            @if ($reply->user->profile && $reply->user->profile->signature_path)
                <div class="text-center" style="margin: 10px 0;">
                    <img src="{{ asset('storage/' . $reply->user->profile->signature_path) }}" height="40"
                        alt="التوقيع">
                </div>
            @endif
        @endforeach
    </div>
@endif

<!-- الفوتر -->
<div
    style="text-align: center; margin-top: 30px; font-size: 11px; color: #777; border-top: 1px solid #eee; padding-top: 15px;">
    هذه الوثيقة صادرة إلكترونيًا من نظام الأرشفة والمراسلات - {{ config('app.company_name') }}
    <br>
    تم التحقق من صحتها عبر QR Code - {{ now()->format('Y-m-d H:i') }}
</div>
