<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>{{ $document->title }} - {{ $document->document_number }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Tajawal', 'Segoe UI', sans-serif;
            background: #f8f9fa;
            color: #333;
            line-height: 1.8;
            font-size: 14px;
        }

        .print-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 40px;
            background: white;
            border: 1px solid #dee2e6;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        .header {
            text-align: center;
            border-bottom: 3px double #004d99;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }

        .header img {
            height: 80px;
            margin-bottom: 10px;
        }

        .header h3 {
            font-size: 24px;
            color: #004d99;
            margin: 5px 0;
            font-weight: 700;
        }

        .header p {
            margin: 0;
            color: #555;
            font-size: 16px;
        }

        .document-info {
            background: #f1f8ff;
            border: 1px solid #d0e7ff;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .document-info strong {
            color: #004d99;
        }

        .title {
            text-align: center;
            font-size: 28px;
            font-weight: 700;
            color: #004d99;
            margin: 30px 0;
            text-decoration: underline;
        }

        .content-text {
            font-size: 16px;
            line-height: 2;
            text-align: right;
            margin-bottom: 40px;
        }

        .data-table th,
        .data-table td {
            text-align: right;
            vertical-align: middle;
            padding: 12px 15px;
            font-size: 15px;
        }

        .data-table th {
            background-color: #e3f2fd;
            color: #004d99;
            width: 30%;
            font-weight: 600;
        }

        .signature {
            margin-top: 100px;
            text-align: center;
        }

        .signature p {
            margin: 8px 0;
            font-size: 16px;
        }

        .signature img {
            height: 70px;
            margin-top: 10px;
            border-bottom: 1px solid #000;
            padding-bottom: 5px;
        }

        .qr-code {
            position: absolute;
            top: 30px;
            left: 40px;
            width: 80px;
            opacity: 0.9;
        }

        .footer {
            text-align: center;
            margin-top: 50px;
            font-size: 13px;
            color: #777;
            border-top: 1px solid #eee;
            padding-top: 15px;
        }

        @media print {

            body,
            .print-container {
                margin: 0;
                padding: 0;
                box-shadow: none;
                background: white;
            }

            .no-print {
                display: none !important;
            }

            .qr-code {
                position: absolute;
            }

            @page {
                size: A4;
                margin: 1.5cm;
            }
        }
    </style>
</head>

<body class="p-3">

    <!-- حالة: مذكرة داخلية (وثيقة حرة) -->
    @if ($document->category == 'عام' && isset($document->data['content']))
        <div class="print-container">
            <!-- QR Code -->
            <div class="qr-code">
                <img src="data:image/svg+xml;base64,{{ base64_encode(QrCode::format('svg')->size(100)->generate(route('documents.show', $document->id))) }}"
                    alt="QR Code" width="100" height="100">
            </div>

            <!-- الهيدر -->
            <div class="header">
                <img src="{{ asset('img/asas-logo.jpg') }}" alt="اللوجو">
                <h3>{{ config('app.company_name') }}</h3>
                <p>شركة القمم العالية القابضة</p>
            </div>

            <!-- معلومات الوثيقة -->
            <div class="document-info">
                <div class="row">
                    <div class="col-md-6"><strong>رقم الإشاري:</strong> {{ $document->document_number }}</div>
                    <div class="col-md-6"><strong>التاريخ:</strong> {{ $document->issued_at?->format('Y-m-d') }}</div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-6"><strong>النوع:</strong> <span
                            class="badge bg-secondary">{{ $document->type }}</span></div>
                    <div class="col-md-6"><strong>من:</strong> {{ Auth::user()->name }}</div>
                </div>
            </div>

            <!-- محتوى المذكرة -->
            <p><strong>السيد / {{ $document->recipient_names ?? 'الجهة المعنية' }}</strong></p>
            <p>تحية طيبة وبعد،</p>

            <div class="content-text">
                {!! nl2br(e($document->data['content'])) !!}
            </div>

            <p>وتفضلوا بقبول فائق الاحترام،</p>

            <!-- التوقيع -->
            <div class="signature">
                <p>المرسل:</p>
                <p><strong>{{ Auth::user()->name }}</strong></p>
                <p>{{ Auth::user()->job_title ?? 'الوظيفة غير محددة' }}</p>
                @if (Auth::user()->signature)
                    <img src="{{ asset('storage/' . Auth::user()->signature) }}" alt="التوقيع الإلكتروني">
                @endif
            </div>

            <!-- الفوتر -->
            <div class="footer">
                هذه الوثيقة صادرة إلكترونيًا من نظام الأرشفة والمراسلات - شركة القمم العالية القابضة
                <br>
                تم التحقق من صحتها عبر QR Code - {{ now()->format('Y-m-d H:i') }}
            </div>
        </div>

        <!-- الحالة: وثيقة رسمية (مثل قرار تعيين) -->
    @else
        <div class="print-container">
            <!-- QR Code -->
            <div class="qr-code">
                <img src="data:image/svg+xml;base64,{{ base64_encode(QrCode::format('svg')->size(100)->generate(route('documents.show', $document->id))) }}"
                    alt="QR Code" width="100" height="100">
            </div>

            <!-- الهيدر -->
            <div class="header">
                <img src="{{ asset('img/asas-logo.jpg') }}" alt="اللوجو">
                <h3>{{ config('app.company_name') }}</h3>
                <p>شركة القمم العالية القابضة</p>
            </div>

            <!-- معلومات الوثيقة -->
            <div class="document-info">
                <div class="row">
                    <div class="col-md-6"><strong>رقم الإشاري:</strong> {{ $document->document_number }}</div>
                    <div class="col-md-6"><strong>التاريخ:</strong> {{ $document->issued_at?->format('Y-m-d') }}</div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-6"><strong>النوع:</strong> <span
                            class="badge bg-primary">{{ $document->type }}</span></div>
                    <div class="col-md-6"><strong>القسم:</strong> {{ $document->department }}</div>
                </div>
            </div>

            <!-- العنوان -->
            <div class="title">قرار تعيين</div>

            <!-- النص التمهيدي -->
            <div class="content-text">
                نُعلن نحن شركة <strong>{{ config('app.company_name') }}</strong> عن تعيين:
            </div>

            <!-- جدول البيانات -->
            <table class="table table-bordered data-table mb-5">
                <tr>
                    <th>الاسم الكامل</th>
                    <td>{{ $document->data['employee_name'] }}</td>
                </tr>
                <tr>
                    <th>المسمى الوظيفي</th>
                    <td>{{ $document->data['job_title'] }}</td>
                </tr>
                <tr>
                    <th>القسم</th>
                    <td>{{ $document->data['department'] }}</td>
                </tr>
                <tr>
                    <th>الراتب الشهري</th>
                    <td>{{ number_format($document->data['salary']) }} دينار </td>
                </tr>
                <tr>
                    <th>تاريخ البدء</th>
                    <td>{{ $document->data['start_date'] }}</td>
                </tr>
            </table>

            <!-- التوقيع -->
            <div class="signature">
                <p>المرسل:</p>
                <p><strong>{{ Auth::user()->name }}</strong></p>
                <p>مدير الموارد البشرية</p>
                @if (Auth::user()->signature)
                    <img src="{{ asset('storage/' . Auth::user()->signature) }}" alt="التوقيع الإلكتروني">
                @endif
            </div>

            <!-- الفوتر -->
            <div class="footer">
                هذه الوثيقة صادرة إلكترونيًا من نظام الأرشفة والمراسلات الإلكتروني - شركة القمم العالية القابضة
                <br>
                تم التحقق من صحتها عبر QR Code - {{ now()->format('Y-m-d H:i') }}
            </div>
        </div>
    @endif

    <!-- أزرار غير قابلة للطباعة -->
    <div class="text-center mt-4 no-print">
        <button onclick="window.print()" class="btn btn-success btn-lg px-4">
            <i class="fas fa-print"></i> 🖨 طباعة فورية
        </button>
        <a href="{{ route('documents.show', $document->id) }}" class="btn btn-secondary btn-lg px-4">
            <i class="fas fa-arrow-left"></i> العودة
        </a>
    </div>

</body>

</html>
