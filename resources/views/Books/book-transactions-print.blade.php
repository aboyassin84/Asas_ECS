{{-- resources/views/book-transactions-print.blade.php --}}
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طباعة إذن {{ $transaction->transaction_type == 'receipt' ? 'استلام' : 'تسليم' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@500;700&display=swap" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none !important; }
            body { margin: 0; padding: 10px; }
            .print-card { border: none !important; box-shadow: none !important; }
        }
        body {
            font-family: 'Tajawal', 'Arial', sans-serif;
            background: #f8f9fa;
            margin: 0;
            padding: 0;
        }
        .print-card {
            border: 2px solid #2c3e50;
            border-radius: 12px;
            background: white;
            max-width: 800px;
            margin: 20px auto;
            padding: 35px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #2c3e50;
            padding-bottom: 25px;
            margin-bottom: 30px;
        }
        .logo-name-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }
        .logo {
            max-height: 70px;
            width: auto;
        }
        .company-name {
            font-size: 22px;
            font-weight: 700;
            color: #2c3e50;
            margin: 0;
            letter-spacing: 0.5px;
        }
        .document-title {
            font-size: 20px;
            font-weight: 700;
            color: #e67e22;
            margin: 18px 0 12px;
            line-height: 1.4;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .details-table td {
            padding: 12px;
            border: 1px solid #ddd;
        }
        .details-table td:first-child {
            background-color: #f9f9f9;
            font-weight: 700;
            width: 35%;
            color: #2c3e50;
        }
        .signatures {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
        }
        .signature-box {
            text-align: center;
            border-top: 1px solid #333;
            padding-top: 10px;
            width: 45%;
        }
        .serial-range {
            background: #f8f9fa;
            padding: 16px;
            border-radius: 6px;
            text-align: center;
            font-size: 18px;
            font-weight: 700;
            margin: 25px 0;
            color: #2c3e50;
            border: 1px dashed #ccc;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 12px;
            color: #7f8c8d;
        }
        .no-print {
            text-align: center;
            margin-bottom: 20px;
        }
        .btn {
            padding: 8px 16px;
            margin: 0 8px;
            font-size: 14px;
            cursor: pointer;
            border: none;
            border-radius: 5px;
            font-weight: 600;
        }
        .btn-primary {
            background-color: #27ae60;
            color: white;
        }
        .btn-secondary {
            background-color: #7f8c8d;
            color: white;
        }
    </style>
</head>
<body>
    <div class="print-card">
        {{-- أزرار الطباعة والإغلاق --}}
        <div class="no-print">
            <button onclick="window.print()" class="btn btn-primary">🖨️ طباعة</button>
            <button onclick="window.close()" class="btn btn-secondary">❌ إغلاق</button>
        </div>

        {{-- الرأس مع اللوجو واسم الشركة الديناميكي --}}
        <div class="header">
            <div class="logo-name-container">
                <img src="{{ asset('img/asas-logo.jpg') }}" alt="شعار الشركة" class="logo">
                <h2 class="company-name">{{ config('app.company_name') }}</h2>
            </div>

            {{-- العنوان الجديد: يحتوي على نوع الدفتر --}}
            <div class="document-title">
                @if($transaction->transaction_type == 'receipt')
                    إذن استلام ( {{ $transaction->bookType->name }} )
                @else
                    إذن تسليم  ( {{ $transaction->bookType->name }} )
                @endif
            </div>

            <div style="font-size: 14px; color: #7f8c8d;">
                رقم الوثيقة: #{{ $transaction->id }}
            </div>
        </div>

        {{-- تفاصيل المعاملة --}}
        <table class="details-table">
            <tr>
                <td>نوع العملية:</td>
                <td>
                    @if($transaction->transaction_type == 'receipt')
                        <strong style="color: #27ae60;">استلام دفاتر</strong>
                    @else
                        <strong style="color: #e67e22;">تسليم دفاتر</strong>
                    @endif
                </td>
            </tr>
            <tr>
                <td>التاريخ:</td>
                <td>{{ $transaction->date->format('Y-m-d') }}</td>
            </tr>
            
            <tr>
                <td>عدد الدفاتر:</td>
                <td><strong>{{ $transaction->books_count }} دفتر</strong></td>
            </tr>
            <tr>
                <td>الموقع / الفرع:</td>
                <td>{{ $transaction->location }}</td>
            </tr>
            @if($transaction->recipient)
            <tr>
                <td>اسم المستلم:</td>
                <td>{{ $transaction->recipient }}</td>
            </tr>
            @endif
            <tr>
                <td>مسجل بواسطة:</td>
                <td>{{ $transaction->user->name ?? '—' }}</td>
            </tr>
            @if($transaction->notes)
            <tr>
                <td>ملاحظات:</td>
                <td>{{ $transaction->notes }}</td>
            </tr>
            @endif
        </table>

        {{-- نطاق السريالات --}}
        <div class="serial-range">
            نطاق السريالات: 
            <span style="color: #e67e22;">
              من  {{ number_format($transaction->start_serial) }} – إلى {{ number_format($transaction->end_serial) }}
            </span>
        </div>

        {{-- التوقيعات --}}
        <div class="signatures">
            <div class="signature-box">
                <div>توقيع المسؤول</div>
                <div style="margin-top: 40px;">. . . . . . . . . </div>
            </div>
            <div class="signature-box">
                <div>توقيع المستلم</div>
                <div style="margin-top: 40px;">. . . . . . . . . </div>
            </div>
        </div>

        {{-- التذييل --}}
        <div class="footer">
            تم الإنشاء في: {{ $transaction->created_at->format('Y-m-d H:i') }} | 
            رقم المرجع: TRX-{{ $transaction->id }}
        </div>
    </div>

    <script>
        // يمكنك تفعيل الطباعة التلقائية بإزالة التعليق من السطر أدناه
        // window.onload = () => setTimeout(() => window.print(), 800);
    </script>
</body>
</html>