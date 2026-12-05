<!-- معاينة الوثيقة (A4) -->
<div class="print-preview"
    style="
        width: 210mm;
        min-height: 297mm;
        margin: 0 auto;
        background: white;
        border: 1px solid #dee2e6;
        padding: 15mm;
        box-sizing: border-box;
        font-family: 'Tajawal', 'Amiri', sans-serif;
        font-size: 16px;
        line-height: 1.8;
        direction: rtl;
        text-align: right;
    ">

    <!-- الهيدر -->
    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px double #004d99; padding: 10px 20px; margin-bottom: 10px; height: 130px;">
        <!-- QR Code على اليسار -->
        <div style="width: 80px; text-align: left;">
            <img src="data:image/svg+xml;base64,{{ base64_encode(QrCode::format('svg')->size(100)->generate(route('documents.show', $document->id))) }}" alt="QR Code" width="80" height="80">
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
            <img src="{{ asset('img/asas-logo.jpg') }}" alt="اللوجو" style="height: 130px; width: auto; object-fit: contain;">
        </div>
    </div>

    <!-- معلومات الوثيقة -->
    <div class="document-info" style="background: #f9fbff; border: 1px solid #d0e7ff; border-radius: 4px; padding: 6px; margin-bottom: 12px; font-size: 13px; display: flex; justify-content: space-between;">
        <div><strong>رقم الإشاري:</strong> {{ $document->document_number }}</div>
        <div><strong>التاريخ:</strong> {{ $document->issued_at?->format('Y-m-d') }}</div>
        <div><strong>النوع:</strong> <span style="background: #6c757d; color: white; padding: 2px 4px; border-radius: 3px; font-size: 11px;">{{ $document->type }}</span></div>
        <div><strong>من:</strong> {{ $document->sender->profile?->official_name ?? $document->sender->name }}</div>
    </div>

    <!-- السيد / المستلمون مع الوظيفة -->
    @php
        $recipientDetails = [];
        foreach ($document->recipient_ids ?? [] as $recipientId) {
            $user = \App\Models\User::with('profile')->find($recipientId);
            if (!$user) continue;

            $name = $user->profile?->official_name ?? $user->name;
            $job = $user->profile?->job_title ?? '';
            $recipientDetails[] = "{$name} — {$job}";
        }
        $recipientsWithJob = implode('،<br>', $recipientDetails);
    @endphp

    <p style="text-align: right; margin-right: 20mm; font-size: 16px; margin-bottom: 8px;">
        <strong>السيد / {!! $recipientsWithJob ?: '--' !!}</strong>
    </p>

    <!-- محتوى الوثيقة -->
    <div style="text-align: center; margin: 15px 0; line-height: 2.2;">
        <p style="text-align: center; font-size: 15px; margin: 15px 0;">تحية طيبة وبعد،،،</p>

        <h4 style="text-align: right; font-weight: 700; color: #004d99; margin: 15px 35px; font-size: 17px; direction: rtl;">
            الموضوع / {{ $document->title }}
        </h4>

        <div style="display: inline-block; text-align: right; direction: rtl; max-width: 80%; font-size: 16px;">
            {!! nl2br(e($document->data['content'] ?? $document->content)) !!}
        </div>

        <p style="margin-top: 10px; font-size: 16px; text-align: center;"><strong>وتفضلوا بقبول فائق الاحترام،</strong></p>
    </div>

    <!-- التوقيع -->
    <div class="signature" style="margin-top: 20px; margin-left: 85px; margin-right: auto; width: fit-content; direction: ltr; text-align: center;">
        <p style="margin: 2px 15px; font-size: 15px;">{{ $document->sender->profile?->job_title ?? '_____' }}</p>
        <p style="margin: 2px 10px; font-size: 16px;"><strong>{{ $document->sender->profile?->official_name ?? $document->sender->name }}</strong></p>
        
        @if ($document->sender->profile && $document->sender->profile->signature_path)
            <img src="{{ \App\Support\PublicStorage::url($document->sender->profile->signature_path) }}" height="50" alt="التوقيع الإلكتروني" style="border-bottom: 1px solid #000; padding-bottom: 3px; margin-top: 5px;">
        @else
            <div style="height: 50px;"></div>
        @endif
    </div>

    <!-- الفوتر -->
    <div style="text-align: center; margin-top: 20px; font-size: 12px; color: #777; border-top: 1px solid #eee; padding-top: 10px;">
        هذه الوثيقة صادرة إلكترونيًا من نظام الأرشفة والمراسلات - {{ config('app.company_name') }}
        <br>
        تم التحقق من صحتها عبر QR Code - {{ now()->format('Y-m-d H:i') }}
    </div>
</div>