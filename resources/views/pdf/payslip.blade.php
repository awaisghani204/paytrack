@php
function numberToWords($num) {
    $num = (int)$num;
    $ones = array(
        0 => "ZERO",
        1 => "ONE",
        2 => "TWO",
        3 => "THREE",
        4 => "FOUR",
        5 => "FIVE",
        6 => "SIX",
        7 => "SEVEN",
        8 => "EIGHT",
        9 => "NINE",
        10 => "TEN",
        11 => "ELEVEN",
        12 => "TWELVE",
        13 => "THIRTEEN",
        14 => "FOURTEEN",
        15 => "FIFTEEN",
        16 => "SIXTEEN",
        17 => "SEVENTEEN",
        18 => "EIGHTEEN",
        19 => "NINETEEN"
    );
    $tens = array(
        0 => "ZERO",
        1 => "TEN",
        2 => "TWENTY",
        3 => "THIRTY",
        4 => "FORTY",
        5 => "FIFTY",
        6 => "SIXTY",
        7 => "SEVENTY",
        8 => "EIGHTY",
        9 => "NINETY"
    );
    
    if ($num == 0) {
        return "ZERO";
    }
    
    $res = "";
    
    if ($num < 20) {
        $res = $ones[$num];
    } elseif ($num < 100) {
        $res = $tens[(int)($num / 10)];
        if ($num % 10 > 0) {
            $res .= " " . $ones[$num % 10];
        }
    } elseif ($num < 1000) {
        $res = $ones[(int)($num / 100)] . " HUNDRED";
        if ($num % 100 > 0) {
            $res .= " AND " . numberToWords($num % 100);
        }
    } elseif ($num < 1000000) {
        $res = numberToWords((int)($num / 1000)) . " THOUSAND";
        if ($num % 1000 > 0) {
            $res .= " " . numberToWords($num % 1000);
        }
    } elseif ($num < 1000000000) {
        $res = numberToWords((int)($num / 1000000)) . " MILLION";
        if ($num % 1000000 > 0) {
            $res .= " " . numberToWords($num % 1000000);
        }
    }
    
    return $res;
}

$earningsComponents = $payslip->components->where('type', 'earning');
$deductionsComponents = $payslip->components->where('type', 'deduction');

$grossEarnings = $payslip->base_salary
    + $earningsComponents->sum('amount')
    + ($payslip->overtime_amount > 0 ? $payslip->overtime_amount : 0)
    + ($payslip->manual_adjustment > 0 ? $payslip->manual_adjustment : 0);

$totalDeductions = $deductionsComponents->sum('amount')
    + ($payslip->deductions > 0 ? $payslip->deductions : 0)
    + ($payslip->manual_adjustment < 0 ? abs($payslip->manual_adjustment) : 0);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Payslip - {{ $payslip->employee->employee_code }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Inter', 'Helvetica Neue', Arial, sans-serif; 
            color: #1E293B; 
            line-height: 1.5; 
            font-size: 14px; 
            background-color: #F8FAFC;
            margin: 0;
            padding: 0;
        }
        
        .payslip-container {
            max-width: 800px;
            margin: 40px auto;
            background-color: white;
            padding: 48px;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            box-sizing: border-box;
        }

        .header-container {
            display: table;
            width: 100%;
            margin-bottom: 24px;
        }

        .header-left {
            display: table-cell;
            width: 60%;
            vertical-align: top;
        }

        .header-right {
            display: table-cell;
            width: 40%;
            vertical-align: top;
            text-align: right;
        }

        .logo-box {
            width: 28px;
            height: 28px;
            background-color: #0B3B7E;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 8px;
            vertical-align: middle;
        }
        
        .logo-svg {
            width: 16px;
            height: 16px;
            stroke: white;
            fill: none;
        }

        .info-label {
            font-size: 11px;
            font-weight: 700;
            color: #94A3B8;
            letter-spacing: 0.8px;
            margin-bottom: 4px;
            display: block;
        }

        .info-value-primary {
            font-size: 18px;
            font-weight: 800;
            color: #0B3B7E;
            display: block;
        }

        .info-value {
            font-size: 14px;
            font-weight: 500;
            color: #475569;
            display: block;
        }

        .print-actions {
            max-width: 800px;
            margin: 20px auto;
            display: flex;
            justify-content: flex-end;
            gap: 12px;
        }

        .btn {
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-secondary {
            border: 1px solid #E2E8F0;
            color: #475569;
            background-color: white;
        }

        .btn-secondary:hover {
            background-color: #F1F5F9;
        }

        .btn-primary {
            border: none;
            color: white;
            background-color: #0B3B7E;
        }

        .btn-primary:hover {
            background-color: #082F63;
        }

        @media print {
            .print-actions {
                display: none !important;
            }
            body {
                background-color: white;
            }
            .payslip-container {
                margin: 0;
                padding: 0;
                box-shadow: none;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>

    <div class="print-actions">
        <a href="{{ route('employee.dashboard') }}" class="btn btn-secondary">
            Back to Dashboard
        </a>
        <button onclick="window.print()" class="btn btn-primary">
            <svg style="width: 16px; height: 16px;" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.617 0-1.11-.476-1.12-1.227L6.34 18m11.318-4.171a3.11 3.11 0 01-3.678-3.678V6.12m-6.72 3.618a3.11 3.11 0 013.658-3.658V6.12m0 0a3 3 0 013-3h2.25a3 3 0 013 3v3.83" />
            </svg>
            Print / Save as PDF
        </button>
    </div>

    <div class="payslip-container">
        <!-- 1. Header Container -->
        <div class="header-container">
            <div class="header-left">
                <div style="display: flex; align-items: center; margin-bottom: 12px;">
                    <div class="logo-box">
                        <svg class="logo-svg" viewBox="0 0 24 24" stroke="currentColor" stroke-width="4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <span style="font-size: 24px; font-weight: 800; color: #0B3B7E; font-family: 'Inter', sans-serif; letter-spacing: -0.5px; vertical-align: middle;">PayTrack</span>
                </div>
                <h2 style="font-size: 18px; font-weight: 700; color: #1E293B; margin: 0 0 4px 0;">{{ $payslip->company->name ?? 'PayTrack Solutions Inc.' }}</h2>
                <p style="font-size: 13px; color: #64748B; margin: 0;">Contact: {{ $payslip->company->email ?? 'support@paytrack.com' }} | {{ $payslip->company->phone ?? '+1 (555) 000-1234' }}</p>
            </div>
            <div class="header-right">
                <h1 style="font-size: 32px; font-weight: 800; color: #0B3B7E; margin: 0 0 12px 0; letter-spacing: 0.5px;">PAYSLIP</h1>
                <table style="margin-left: auto; font-size: 13px; color: #64748B; border-collapse: collapse;">
                    <tr>
                        <td style="padding: 2px 8px; text-align: right; font-weight: 600; color: #64748B;">Month:</td>
                        <td style="padding: 2px 8px; text-align: left; color: #1E293B; font-weight: 500;">{{ \Carbon\Carbon::parse($payslip->payrollRun->period_start)->format('F Y') }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 2px 8px; text-align: right; font-weight: 600; color: #64748B;">Date:</td>
                        <td style="padding: 2px 8px; text-align: left; color: #1E293B; font-weight: 500;">{{ \Carbon\Carbon::parse($payslip->payrollRun->period_end)->format('F d, Y') }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 2px 8px; text-align: right; font-weight: 600; color: #64748B;">Payslip ID:</td>
                        <td style="padding: 2px 8px; text-align: left; color: #1E293B; font-weight: 700;">#PAY-{{ \Carbon\Carbon::parse($payslip->payrollRun->period_start)->format('Y') }}-{{ str_pad($payslip->id, 4, '0', STR_PAD_LEFT) }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <div style="border-bottom: 2px solid #0B3B7E; margin-bottom: 24px;"></div>

        <!-- 2. Sub-Header Employee Details Card -->
        <div class="employee-card" style="display: table; width: 100%; background-color: #F8FAFC; border-radius: 12px; padding: 24px; box-sizing: border-box; margin: 28px 0;">
            <div style="display: table-cell; width: 50%; vertical-align: top; box-sizing: border-box;">
                <div class="info-group">
                    <span class="info-label">EMPLOYEE NAME</span>
                    <span class="info-value-primary">{{ $payslip->employee->full_name }}</span>
                </div>
                <div class="info-group" style="margin-top: 16px;">
                    <span class="info-label">DESIGNATION</span>
                    <span class="info-value">{{ $payslip->employee->designation->title ?? 'N/A' }}</span>
                </div>
            </div>
            <div style="display: table-cell; width: 50%; vertical-align: top; padding-left: 24px; box-sizing: border-box;">
                <div class="info-group">
                    <span class="info-label">EMPLOYEE ID</span>
                    <span class="info-value" style="font-weight: 700; color: #1E293B;">{{ $payslip->employee->employee_code }}</span>
                </div>
                <div class="info-group" style="margin-top: 16px;">
                    <span class="info-label">DEPARTMENT</span>
                    <span class="info-value">{{ $payslip->employee->department->name ?? 'N/A' }}</span>
                </div>
            </div>
        </div>

        <!-- 3. Earnings Section -->
        <div style="margin-top: 32px;">
            <h3 style="font-size: 13px; font-weight: 700; color: #0B3B7E; letter-spacing: 1px; margin: 0 0 6px 0; border-bottom: 2px solid #0B3B7E; padding-bottom: 6px; text-transform: uppercase;">Earnings</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <tr style="border-bottom: 1px solid #F1F5F9;">
                    <td style="padding: 12px 0; font-size: 14px; color: #475569; font-weight: 500;">Base Salary</td>
                    <td style="padding: 12px 0; text-align: right; font-size: 14px; color: #1E293B; font-weight: 700;">Rs. {{ number_format($payslip->base_salary, 2) }}</td>
                </tr>
                @foreach($earningsComponents as $component)
                <tr style="border-bottom: 1px solid #F1F5F9;">
                    <td style="padding: 12px 0; font-size: 14px; color: #475569; font-weight: 500;">{{ $component->name }}</td>
                    <td style="padding: 12px 0; text-align: right; font-size: 14px; color: #1E293B; font-weight: 700;">Rs. {{ number_format($component->amount, 2) }}</td>
                </tr>
                @endforeach
                @if($payslip->overtime_amount > 0)
                <tr style="border-bottom: 1px solid #F1F5F9;">
                    <td style="padding: 12px 0; font-size: 14px; color: #475569; font-weight: 500;">Overtime <span style="font-size: 12px; color: #94A3B8; font-weight: 400; margin-left: 4px;">({{ number_format($payslip->overtime_hours, 1) }} hrs)</span></td>
                    <td style="padding: 12px 0; text-align: right; font-size: 14px; color: #1E293B; font-weight: 700;">Rs. {{ number_format($payslip->overtime_amount, 2) }}</td>
                </tr>
                @endif
                @if($payslip->manual_adjustment > 0)
                <tr style="border-bottom: 1px solid #F1F5F9;">
                    <td style="padding: 12px 0; font-size: 14px; color: #475569; font-weight: 500;">Manual Adjustment <span style="font-size: 12px; color: #94A3B8; font-weight: 400; margin-left: 4px;">({{ $payslip->adjustment_note ?? 'Bonus/Correction' }})</span></td>
                    <td style="padding: 12px 0; text-align: right; font-size: 14px; color: #1E293B; font-weight: 700;">Rs. {{ number_format($payslip->manual_adjustment, 2) }}</td>
                </tr>
                @endif
                <tr>
                    <td style="padding: 16px 0; font-size: 15px; color: #0B3B7E; font-weight: 700;">Total Gross Earnings</td>
                    <td style="padding: 16px 0; text-align: right; font-size: 15px; color: #0B3B7E; font-weight: 800;">Rs. {{ number_format($grossEarnings, 2) }}</td>
                </tr>
            </table>
        </div>

        <!-- 4. Deductions Section -->
        <div style="margin-top: 24px;">
            <h3 style="font-size: 13px; font-weight: 700; color: #C53030; letter-spacing: 1px; margin: 0 0 6px 0; border-bottom: 2px solid #C53030; padding-bottom: 6px; text-transform: uppercase;">Deductions</h3>
            <table style="width: 100%; border-collapse: collapse;">
                @foreach($deductionsComponents as $component)
                <tr style="border-bottom: 1px solid #F1F5F9;">
                    <td style="padding: 12px 0; font-size: 14px; color: #475569; font-weight: 500;">{{ $component->name }}</td>
                    <td style="padding: 12px 0; text-align: right; font-size: 14px; color: #C53030; font-weight: 700;">- Rs. {{ number_format($component->amount, 2) }}</td>
                </tr>
                @endforeach
                @if($payslip->deductions > 0)
                <tr style="border-bottom: 1px solid #F1F5F9;">
                    <td style="padding: 12px 0; font-size: 14px; color: #475569; font-weight: 500;">Attendance Deduction <span style="font-size: 12px; color: #94A3B8; font-weight: 400; margin-left: 4px;">({{ $payslip->absences_count }} absences)</span></td>
                    <td style="padding: 12px 0; text-align: right; font-size: 14px; color: #C53030; font-weight: 700;">- Rs. {{ number_format($payslip->deductions, 2) }}</td>
                </tr>
                @endif
                @if($payslip->manual_adjustment < 0)
                <tr style="border-bottom: 1px solid #F1F5F9;">
                    <td style="padding: 12px 0; font-size: 14px; color: #475569; font-weight: 500;">Manual Adjustment <span style="font-size: 12px; color: #94A3B8; font-weight: 400; margin-left: 4px;">({{ $payslip->adjustment_note ?? 'Deduction/Correction' }})</span></td>
                    <td style="padding: 12px 0; text-align: right; font-size: 14px; color: #C53030; font-weight: 700;">- Rs. {{ number_format(abs($payslip->manual_adjustment), 2) }}</td>
                </tr>
                @endif
                <tr>
                    <td style="padding: 16px 0; font-size: 15px; color: #C53030; font-weight: 700;">Total Deductions</td>
                    <td style="padding: 16px 0; text-align: right; font-size: 15px; color: #C53030; font-weight: 800;">- Rs. {{ number_format($totalDeductions, 2) }}</td>
                </tr>
            </table>
        </div>

        <!-- 5. Total Net Pay Card -->
        <div style="border: 2px solid #0B3B7E; border-radius: 12px; padding: 24px; margin-top: 36px; display: table; width: 100%; box-sizing: border-box;">
            <div style="display: table-cell; width: 50%; vertical-align: middle;">
                <h4 style="font-size: 12px; font-weight: 800; color: #0B3B7E; letter-spacing: 1.5px; margin: 0 0 4px 0;">TOTAL NET PAY</h4>
                <p style="font-size: 12px; color: #64748B; margin: 0; font-weight: 500;">
                    Amount credited on {{ \Carbon\Carbon::parse($payslip->payrollRun->period_end)->addDay()->format('m/d/Y') }}
                </p>
            </div>
            <div style="display: table-cell; width: 50%; text-align: right; vertical-align: middle;">
                <div style="font-size: 32px; font-weight: 800; color: #0B3B7E; line-height: 1.1;">Rs. {{ number_format($payslip->net_pay, 2) }}</div>
                <div style="font-size: 10px; font-weight: 700; color: #64748B; margin-top: 6px; letter-spacing: 0.5px;">{{ strtoupper(numberToWords($payslip->net_pay)) }} RUPEES ONLY</div>
            </div>
        </div>
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>
