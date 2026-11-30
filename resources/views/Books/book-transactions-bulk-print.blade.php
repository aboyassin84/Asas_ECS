<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إذن تسليم جماعي</title>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { margin: 0; padding: 10px; }
            .print-card { box-shadow: none; border: 1px solid #000; }
            h4 { margin-top: 15px !important; }
        }
        body {
            font-family: 'Tajawal', 'Arial', sans-serif;
            background: #f8f9fa;
            margin: 0;
            padding: 0;
        }
        .print-card {
            border: 2px solid #333;
            border-radius: 8px;
            background: white;
            max-width: 900px;
            margin: 15px auto;
            padding: 20px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            border-bottom: 2px double #333;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .company-name {
            font-size: 22px;
            font-weight: bold;
            color: #2c3e50;
            margin: 0;
        }
        .document-title {
            font-size: 18px;
            color: #e74c3c;
            margin: 8px 0;
        }
        /* جدول التفاصيل المضغوط - 2 عمود */
        .compact-details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin: 15px 0 20px;
        }
        .detail-item {
            display: flex;
            border: 1px solid #ddd;
            border-radius: 4px;
            overflow: hidden;
        }
        .detail-label {
            background: #f8f9fa;
            font-weight: bold;
            padding: 8px 10px;
            width: 140px;
            flex-shrink: 0;
        }
        .detail-value {
            padding: 8px 10px;
            flex-grow: 1;
            font-weight: bold;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
            font-size: 14px;
        }
        .items-table th,
        .items-table td {
            padding: 8px;
            border: 1px solid #ddd;
            text-align: center;
        }
        .items-table th {
            background: #2c3e50;
            color: white;
            font-size: 13px;
        }
        .signatures {
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
        }
        .signature-box {
            text-align: center;
            border-top: 1px solid #333;
            padding-top: 10px;
            width: 48%;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 11px;
            color: #666;
        }
        .no-print {
            text-align: center;
            margin-bottom: 15px;
        }
        .btn {
            padding: 6px 12px;
            margin: 0 6px;
            font-size: 13px;
            cursor: pointer;
            border: none;
            border-radius: 4px;
        }
        .btn-primary { background: #007bff; color: white; }
        .btn-secondary { background: #6c757d; color: white; }
        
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
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="print-card">
        <div class="no-print">
            <button onclick="window.print()" class="btn btn-primary">🖨️ طباعة</button>
            <button onclick="window.close()" class="btn btn-secondary">❌ إغلاق</button>
        </div>

        <div class="header">
                        <div class="logo-name-container">
            <img src="{{ asset('img/asas-logo.jpg') }}" alt="شعار الشركة" class="logo">
                <h2 class="company-name">{{ config('app.company_name') }}</h2>
            <div>رقم الوثيقة: BULK-{{ $date }}-{{ Str::slug($recipient) }}</div>
        </div></div>

        {{-- التفاصيل الأساسية في شكل مضغوط (2×2) --}}
        <div class="compact-details">
            <div class="detail-item">
                <div class="detail-label">التاريخ:</div>
                <div class="detail-value">{{ $date }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">اسم المستلم:</div>
                <div class="detail-value">{{ $recipient }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">المشروع / الفرع:</div>
                <div class="detail-value">{{ $location }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">إجمالي أنواع الدفاتر:</div>
                <div class="detail-value">{{ $transactions->count() }} نوع</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">إجمالي عدد الدفاتر:</div>
                <div class="detail-value">{{ $transactions->sum('books_count') }} دفتر</div>
            </div>
        </div>

        <h4 class="text-center" style="margin: 15px 0;">📚 تفاصيل الدفاتر المسلمة</h4>

        <table class="items-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>نوع الدفتر</th>
                    <th>عدد الدفاتر</th>
                    <th>أول سريال</th>
                    <th>آخر سريال</th>
                    <th>النطاق</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transactions as $index => $transaction)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $transaction->bookType->name }}</td>
                    <td>{{ $transaction->books_count }}</td>
                    <td>{{ number_format($transaction->start_serial) }}</td>
                    <td>{{ number_format($transaction->end_serial) }}</td>
                    <td>{{ number_format($transaction->start_serial) }}–{{ number_format($transaction->end_serial) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="signatures">
            <div class="signature-box">
                <div>توقيع المسؤول</div>
                <div style="margin-top: 30px;">. . . . . . . . .</div>
            </div>
            <div class="signature-box">
                <div>توقيع المستلم: {{ $recipient }}</div>
                <div style="margin-top: 30px;">. . . . . . . . .</div>
            </div>
        </div>

        <div class="footer">
            تم الإنشاء في: {{ now()->format('Y-m-d H:i') }} | رقم المرجع: BULK-{{ $date }}-{{ Str::slug($recipient) }}
        </div>
    </div>

    <script>
        // window.onload = () => setTimeout(() => window.print(), 500);
    </script>
</body>
</html>