<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: sans-serif; font-size: 14px; color: #333; background: #f5f5f5; padding: 20px; }
        .card { max-width: 600px; margin: 0 auto; background: #fff; border-radius: 8px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        h2 { margin: 0 0 8px; color: #1a7e1a; }
        .meta { color: #777; font-size: 13px; margin-bottom: 16px; }
        .summary { background: #f9f9f9; border-radius: 6px; padding: 12px 16px; margin: 16px 0; }
        .summary-row { display: flex; justify-content: space-between; padding: 4px 0; }
        .label { color: #555; }
        .value { font-weight: bold; }
        .net { font-size: 18px; color: #1a7e1a; font-weight: bold; border-top: 1px solid #ddd; padding-top: 8px; margin-top: 8px; }
        .footer { margin-top: 20px; font-size: 12px; color: #999; text-align: center; }
    </style>
</head>
<body>
    <div class="card">
        <h2>{{ $siteTitle }} — สลิปเงินเดือน</h2>
        <div class="meta">
            งวด: {{ $paySlip->period->translatedFormat('F Y') }}
            &nbsp;|&nbsp;
            วันที่จ่าย: {{ $paySlip->date_of_paid->translatedFormat('j F Y') }}
        </div>

        <p>
            เรียน คุณ{{ $paySlip->employee->first_name }} {{ $paySlip->employee->last_name }}<br>
            ส่งสลิปเงินเดือนของท่านตามไฟล์แนบ
        </p>

        <div class="summary">
            <div class="summary-row">
                <span class="label">รวมรายได้ (Total Income)</span>
                <span class="value">฿{{ number_format($paySlip->income_payment, 2) }}</span>
            </div>
            <div class="summary-row">
                <span class="label">รวมเงินหัก (Total Deduction)</span>
                <span class="value" style="color:#d32f2f;">฿{{ number_format($paySlip->deduction_payment, 2) }}</span>
            </div>
            <div class="summary-row net">
                <span>เงินได้สุทธิ (Net Income)</span>
                <span>฿{{ number_format($paySlip->total_salary, 2) }}</span>
            </div>
        </div>

        <p style="font-size:13px; color:#777;">
            * รายละเอียดทั้งหมดอยู่ในไฟล์ PDF ที่แนบมากับอีเมลนี้
        </p>
    </div>

    <div class="footer">
        ส่งโดยระบบ {{ $siteTitle }} — อีเมลนี้ถูกส่งอัตโนมัติ กรุณาอย่าตอบกลับ
    </div>
</body>
</html>
