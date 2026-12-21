<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        @font-face {
            font-family: 'Sarabun';
            font-style: normal;
            font-weight: normal;
            src: url("data:font/truetype;charset=utf-8;base64,{{ base64_encode(file_get_contents(public_path('fonts/Sarabun-Regular.ttf'))) }}") format('truetype');
        }
        @font-face {
            font-family: 'Sarabun';
            font-style: normal;
            font-weight: bold;
            src: url("data:font/truetype;charset=utf-8;base64,{{ base64_encode(file_get_contents(public_path('fonts/Sarabun-Bold.ttf'))) }}") format('truetype');
        }

        body { font-family: 'Sarabun', 'THSarabunNew', sans-serif; font-size: 14px; color: #333; margin: 0; padding: 20px; }
        .container { max-width: 700px; margin: 0 auto; }
        table { width: 100%; border-collapse: collapse; }

        /* Header */
        .header { border: 2px solid #4CAF50; padding: 12px; margin-bottom: 0; }
        .header-logo { float: left; width: 100px; }
        .header-logo img { max-width: 90px; max-height: 60px; }
        .header-info { margin-left: 110px; }
        .header-info .company-name { font-size: 16px; font-weight: bold; }
        .header-info .company-detail { font-size: 12px; color: #555; }

        .slip-title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            padding: 8px;
            border: 2px solid #FFC107;
            margin-bottom: 10px;
            display: inline-block;
            float: right;
            margin-top: -70px;
        }

        /* Employee Info */
        .emp-info { border: 2px solid #FFC107; padding: 10px; margin-top: 10px; clear: both; }
        .emp-info table td { padding: 3px 5px; font-size: 13px; }
        .emp-info .label { font-weight: bold; width: 30%; }

        /* Income / Deduction */
        .body-section { margin-top: 10px; }
        .body-section table { border: 2px solid #4CAF50; }
        .body-section td { padding: 4px 8px; vertical-align: top; font-size: 13px; }
        .col-income { width: 50%; border-right: 1px solid #ccc; }
        .col-deduction { width: 50%; }
        .section-title { font-weight: bold; font-size: 14px; border-bottom: 1px solid #ddd; padding-bottom: 4px; margin-bottom: 6px; }
        .item-row { display: flex; justify-content: space-between; padding: 1px 0; }
        .item-label { }
        .item-value { text-align: right; }

        /* Summary */
        .summary { margin-top: 10px; border: 2px solid #f44336; }
        .summary td { padding: 8px 12px; font-size: 14px; font-weight: bold; }
        .summary .income-total { width: 50%; border-right: 1px solid #ccc; background: #fff9c4; }
        .summary .deduction-total { width: 50%; background: #fff9c4; }
        .net-income { font-size: 16px; color: #1a7e1a; }

        .clearfix::after { content: ""; display: table; clear: both; }
    </style>
</head>
<body>
    <div class="container">

        {{-- ══════ HEADER ══════ --}}
        <div class="clearfix">
            <div class="header">
                <div class="header-logo">
                    @if(!empty($logoBase64))
                        <img src="{{ $logoBase64 }}" alt="Logo">
                    @elseif(!empty($settings['logo_url']))
                        <img src="{{ $settings['logo_url'] }}" alt="Logo">
                    @endif
                </div>
                <div class="header-info">
                    <div class="company-name">{{ $settings['site_title'] ?? config('app.name') }}</div>
                    <div class="company-detail">
                        TaxID: {{ $settings['company_tax_id'] ?? '-' }}<br>
                        {{ $settings['company_address'] ?? '' }}<br>
                        Tel: {{ $settings['company_phone'] ?? '' }}
                        @if(!empty($settings['company_hotline']))
                            / Hotline: {{ $settings['company_hotline'] }}
                        @endif
                        @if(!empty($settings['company_line']))
                            / LINE: {{ $settings['company_line'] }}
                        @endif
                    </div>
                </div>
            </div>
            <div class="slip-title">
                สลิปเงินเดือน<br>
                <span style="font-size:14px;">Pay Slip</span>
            </div>
        </div>

        {{-- ══════ EMPLOYEE INFO ══════ --}}
        <div class="emp-info">
            <table>
                <tr>
                    <td class="label">รหัสพนักงาน/Emp Code :</td>
                    <td>{{ $paySlip->employee->code ?? '-' }}</td>
                    <td class="label">เดือน-ปี-งวด/M-Y-P :</td>
                    <td>{{ $paySlip->period->translatedFormat('F Y') }}</td>
                </tr>
                <tr>
                    <td class="label">ชื่อ-สกุล/Name :</td>
                    <td>{{ $paySlip->employee->first_name }} {{ $paySlip->employee->last_name }}</td>
                    <td class="label">ธนาคาร/Bank :</td>
                    <td>{{ $paySlip->bankAccount?->bank?->name ?? $paySlip->bank?->name ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">ตำแหน่ง/Position :</td>
                    <td>{{ $paySlip->employee->position->title ?? '-' }}</td>
                    <td class="label">เลขที่บัญชี/Bank Acc. :</td>
                    <td>{{ $paySlip->bankAccount?->account_number ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">หน่วยงาน/Project :</td>
                    <td>{{ $paySlip->property?->project_name ?? '-' }}</td>
                    <td class="label">วันที่ชำระ/Payment Date :</td>
                    <td>{{ $paySlip->date_of_paid->translatedFormat('j F Y') }}</td>
                </tr>
            </table>
        </div>

        {{-- ══════ INCOME / DEDUCTION BODY ══════ --}}
        <div class="body-section">
            <table>
                <tr>
                    <td class="col-income">
                        <div class="section-title">รายได้/Income</div>

                        <div class="item-row">
                            <span>จำนวนวันทำงาน : {{ number_format($paySlip->income_detail->working_days ?? 0) }}</span>
                            <span>วัน</span>
                        </div>
                        <div class="item-row"><span>ค่าแรง : {{ number_format($paySlip->income_detail->salary ?? 0, 2) }}</span><span>บาท</span></div>
                        <div class="item-row"><span>ค่าเดินทาง : {{ number_format($paySlip->income_detail->travel_fare ?? 0, 2) }}</span><span>บาท</span></div>
                        <div class="item-row"><span>ค่าอาหาร : {{ number_format($paySlip->income_detail->food_fare ?? 0, 2) }}</span><span>บาท</span></div>
                        <div class="item-row"><span>ค่ากะ : {{ number_format($paySlip->income_detail->shift_fee ?? 0, 2) }}</span><span>บาท</span></div>
                        <div class="item-row"><span>ค่าตำแหน่ง : {{ number_format($paySlip->income_detail->position_benefit ?? 0, 2) }}</span><span>บาท</span></div>
                        <div class="item-row"><span>ค่าโทรศัพท์ : {{ number_format($paySlip->income_detail->phone_fare ?? 0, 2) }}</span><span>บาท</span></div>
                        <div class="item-row"><span>เบี้ยขยัน : {{ number_format($paySlip->income_detail->incentive_bonus ?? 0, 2) }}</span><span>บาท</span></div>
                        <div class="item-row"><span>ค่าวันนักขัตฤกษ์ : {{ number_format($paySlip->income_detail->holiday_fare ?? 0, 2) }}</span><span>บาท</span></div>
                        <div class="item-row"><span>ค่าเงินพิเศษ : {{ number_format($paySlip->income_detail->other_benefit ?? 0, 2) }}</span><span>บาท</span></div>
                        <div class="item-row"><span>ค่าป่วยมีใบรับรอง : {{ number_format($paySlip->income_detail->sick_leave_benefit ?? 0, 2) }}</span><span>บาท</span></div>
                    </td>
                    <td class="col-deduction">
                        <div class="section-title">รายการหัก/Deduction</div>

                        <div class="item-row"><span>เงินประกันการทำงาน : {{ number_format($paySlip->deduction_detail->work_guarantee ?? 0, 2) }}</span><span>บาท</span></div>
                        <div class="item-row"><span>ประกันสังคม : {{ number_format($paySlip->deduction_detail->sso_deduction ?? 0, 2) }}</span><span>บาท</span></div>
                        <div class="item-row"><span>เบิกล่วงหน้าวันที่ 5 : {{ number_format($paySlip->deduction_detail->advance_day_5 ?? 0, 2) }}</span><span>บาท</span></div>
                        <div class="item-row"><span>เบิกล่วงหน้าวันที่ 10 : {{ number_format($paySlip->deduction_detail->advance_day_10 ?? 0, 2) }}</span><span>บาท</span></div>
                        <div class="item-row"><span>เบิกล่วงหน้าวันที่ 15 : {{ number_format($paySlip->deduction_detail->advance_day_15 ?? 0, 2) }}</span><span>บาท</span></div>
                        <div class="item-row"><span>เบิกล่วงหน้าวันที่ 20 : {{ number_format($paySlip->deduction_detail->advance_day_20 ?? 0, 2) }}</span><span>บาท</span></div>
                        <div class="item-row"><span>เบิกฉุกเฉิน : {{ number_format($paySlip->deduction_detail->emergency_advance ?? 0, 2) }}</span><span>บาท</span></div>
                        <div class="item-row"><span>หัก ณ ที่จ่าย 3% : {{ number_format($paySlip->deduction_detail->withholding_tax ?? 0, 2) }}</span><span>บาท</span></div>
                    </td>
                </tr>
            </table>
        </div>

        {{-- ══════ SUMMARY ══════ --}}
        <table class="summary">
            <tr>
                <td class="income-total">
                    รวมรายได้/Total Income : {{ number_format($paySlip->income_payment, 2) }}
                </td>
                <td class="deduction-total">
                    รวมเงินหัก/Total Deduction : {{ number_format($paySlip->deduction_payment, 2) }}<br>
                    <span class="net-income">เงินได้สุทธิ/Net income : {{ number_format($paySlip->total_salary, 2) }}</span>
                </td>
            </tr>
        </table>

    </div>
</body>
</html>
