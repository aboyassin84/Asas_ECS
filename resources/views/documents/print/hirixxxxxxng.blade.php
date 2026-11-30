<div class="print-preview"
    style="
    width: 100%;
    height: auto;
    padding: 10mm;
    background: white;
    font-family: 'Tajawal', sans-serif;
    font-size: 14px;
    line-height: 1.6;
    box-sizing: border-box;
">
    <!-- الهيدر مع QR Code -->
    <div style="display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 12px;">
        <!-- QR Code على اليسار -->
        <div style="width: 20mm;">
            <img src="data:image/svg+xml;base64,{{ base64_encode(QrCode::format('svg')->size(80)->generate(route('documents.show', $document->id))) }}"
                alt="QR Code" width="80" height="80">
        </div>

        <!-- الهيدر في المنتصف -->
        <div
            style="
            flex: 1;
            text-align: center;
            border-bottom: 2px double #004d99;
            padding-bottom: 8px;
        ">
            <img src="{{ asset('img/asas-logo.jpg') }}" alt="اللوجو" height="50">
            <h3 style="font-size: 18px; color: #004d99; margin: 3px 0; font-weight: 700;">
                {{ config('app.company_name') }}</h3>
            <p style="margin: 0; color: #555; font-size: 12px;">شركة القمم العالية القابضة</p>
        </div>

        <!-- مكان فارغ على اليمين -->
        <div style="width: 20mm;"></div>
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
                    style="background: #007bff; color: white; padding: 2px 4px; border-radius: 3px; font-size: 10px;">صادرة</span>
            </div>
            <div class="col-6"><strong>القسم:</strong> {{ $document->department }}</div>
        </div>
    </div>

    <!-- السيد / اسم المستخدم الحالي -->
    <p style="text-align: right; margin-right: 20mm; font-size: 15px; margin-bottom: 8px;">
        <strong>السيد / {{ Auth::user()->profile?->official_name ?? Auth::user()->name }}</strong>
    </p>

    <p style="text-align: left; margin-left: 25mm; font-size: 14px;">تحية طيبة وبعد،،،</p>

    <!-- العنوان -->
    <div class="title" style="text-align: center; font-weight: 700; color: #004d99; margin: 15px 0; font-size: 16px;">
        قرار تعيين
    </div>

    <!-- النص التمهيدي -->
    <div class="content-text" style="font-size: 14px; margin-bottom: 12px; text-align: right;">
        نُعلن نحن شركة <strong>{{ config('app.company_name') }}</strong> عن تعيين:
    </div>

    <!-- جدول البيانات -->
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 14px;">
        <tr>
            <th
                style="text-align: right; padding: 8px; background-color: #e3f2fd; color: #004d99; width: 30%; font-weight: 600; border: 1px solid #dee2e6;">
                الاسم الكامل
            </th>
            <td style="text-align: right; padding: 8px; border: 1px solid #dee2e6;">
                {{ $document->data['employee_name'] }}
            </td>
        </tr>
        <tr>
            <th
                style="text-align: right; padding: 8px; background-color: #e3f2fd; color: #004d99; font-weight: 600; border: 1px solid #dee2e6;">
                المسمى الوظيفي
            </th>
            <td style="text-align: right; padding: 8px; border: 1px solid #dee2e6;">
                {{ $document->data['job_title'] }}
            </td>
        </tr>
        <tr>
            <th
                style="text-align: right; padding: 8px; background-color: #e3f2fd; color: #004d99; font-weight: 600; border: 1px solid #dee2e6;">
                القسم
            </th>
            <td style="text-align: right; padding: 8px; border: 1px solid #dee2e6;">
                {{ $document->data['department'] }}
            </td>
        </tr>
        <tr>
            <th
                style="text-align: right; padding: 8px; background-color: #e3f2fd; color: #004d99; font-weight: 600; border: 1px solid #dee2e6;">
                الراتب الشهري
            </th>
            <td style="text-align: right; padding: 8px; border: 1px solid #dee2e6;">
                {{ number_format($document->data['salary']) }} دينار
            </td>
        </tr>
        <tr>
            <th
                style="text-align: right; padding: 8px; background-color: #e3f2fd; color: #004d99; font-weight: 600; border: 1px solid #dee2e6;">
                تاريخ البدء
            </th>
            <td style="text-align: right; padding: 8px; border: 1px solid #dee2e6;">
                {{ $document->data['start_date'] }}
            </td>
        </tr>
    </table>

    <!-- التوقيع -->
    <div class="signature text-center" style="margin-top: 30px;">
        <p style="margin: 2px 0; font-size: 14px;">المرسل:</p>
        <p style="margin: 2px 0; font-size: 15px;"><strong>
                {{ $document->sender->profile?->official_name ?? $document->sender->name }}
            </strong></p>
        <p style="margin: 2px 0; font-size: 13px;">
            {{ $document->sender->profile?->job_title ?? 'مدير الموارد البشرية' }}
        </p>
        @if ($document->sender->profile && $document->sender->profile->signature_path)
            <img src="{{ asset('storage/' . $document->sender->profile->signature_path) }}" height="50"
                alt="التوقيع الإلكتروني" style="border-bottom: 1px solid #000; padding-bottom: 3px;">
        @else
            <div style="height: 50px;"></div>
        @endif
    </div>
    <!-- عرض الردود في الطباعة -->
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
        style="text-align: center; margin-top: 20px; font-size: 11px; color: #777; border-top: 1px solid #eee; padding-top: 5px;">
        هذه الوثيقة صادرة إلكترونيًا من نظام الأرشفة والمراسلات الإلكتروني - {{ config('app.company_name') }}
        <br>
        تم التحقق من صحتها عبر QR Code - {{ now()->format('Y-m-d H:i') }}
    </div>
</div>

<!-- ضمان التنسيق في الطباعة -->
<style>
    @media print {

        .header,
        .header * {
            text-align: center !important;
        }

        .print-preview {
            width: 210mm;
            /* عرض الصفحة الفعلي */
            height: auto;
            padding: 5mm;
            margin: 0;
            box-shadow: none;
            border: none;
            box-sizing: border-box;
        }

        @page {
            size: A4 portrait;
            margin: 0;
        }

        .document-info,
        .signature,
        table {
            page-break-inside: avoid;
        }

        body,
        html {
            width: 210mm;
            height: 297mm;
            margin: 0;
            padding: 0;
            background: white;
        }

        .print-preview {}

    }
</style>
