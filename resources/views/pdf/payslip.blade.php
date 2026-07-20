<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Payslip - {{ $payslip->employee->employee_code }}</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; color: #333; line-height: 1.5; font-size: 14px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #1e3a8a; padding-bottom: 15px; }
        .company-name { font-size: 24px; font-weight: bold; color: #1e3a8a; margin: 0; }
        .payslip-title { font-size: 18px; color: #666; margin: 5px 0 0 0; text-transform: uppercase; letter-spacing: 1px; }
        
        .info-section { display: table; width: 100%; margin-bottom: 30px; }
        .info-column { display: table-cell; width: 50%; }
        .info-row { margin-bottom: 5px; }
        .info-label { font-weight: bold; width: 120px; display: inline-block; color: #555; }
        
        .breakdown-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .breakdown-table th, .breakdown-table td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #eee; }
        .breakdown-table th { background-color: #f8fafc; color: #475569; font-weight: 600; font-size: 12px; text-transform: uppercase; }
        .breakdown-table td.amount { text-align: right; font-family: monospace; font-size: 15px; }
        .breakdown-table th.amount { text-align: right; }
        
        .positive { color: #16a34a; }
        .negative { color: #dc2626; }
        .subtext { font-size: 12px; color: #64748b; margin-left: 5px; }
        
        .net-pay-row { background-color: #f1f5f9; font-weight: bold; font-size: 18px; }
        .net-pay-row td { border-bottom: none; border-top: 2px solid #cbd5e1; }
        
        .footer { margin-top: 50px; text-align: center; font-size: 11px; color: #94a3b8; border-top: 1px solid #eee; padding-top: 15px; }
        
        .print-btn { display: block; margin: 20px auto; padding: 10px 20px; background-color: #1e3a8a; color: white; text-align: center; border: none; border-radius: 5px; cursor: pointer; font-size: 14px; }
        .print-btn:hover { background-color: #172554; }
        @media print {
            .print-btn { display: none; }
            body { margin: 0; padding: 20px; }
        }
    </style>
</head>
<body>
    <button class="print-btn" onclick="window.print()">Print / Save as PDF</button>
    <div class="header">
        <h1 class="company-name">{{ $payslip->company->name ?? 'Company Name' }}</h1>
        <h2 class="payslip-title">Payslip - {{ $payslip->payrollRun->period_start->format('F Y') }}</h2>
    </div>

    <div class="info-section">
        <div class="info-column">
            <div class="info-row"><span class="info-label">Employee Name:</span> {{ $payslip->employee->full_name }}</div>
            <div class="info-row"><span class="info-label">Employee ID:</span> {{ $payslip->employee->employee_code }}</div>
        </div>
        <div class="info-column">
            <div class="info-row"><span class="info-label">Department:</span> {{ $payslip->employee->department->name ?? 'N/A' }}</div>
            <div class="info-row"><span class="info-label">Designation:</span> {{ $payslip->employee->designation->title ?? 'N/A' }}</div>
            <div class="info-row"><span class="info-label">Pay Period:</span> {{ $payslip->payrollRun->period_start->format('M d, Y') }} - {{ $payslip->payrollRun->period_end->format('M d, Y') }}</div>
        </div>
    </div>

    <table class="breakdown-table">
        <thead>
            <tr>
                <th>Description</th>
                <th class="amount">Amount</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Base Salary</td>
                <td class="amount">Rs. {{ number_format($payslip->base_salary, 2) }}</td>
            </tr>
            
            @foreach($payslip->components as $component)
            <tr>
                <td>{{ $component->name }}</td>
                <td class="amount {{ $component->type === 'earning' ? 'positive' : 'negative' }}">
                    {{ $component->type === 'earning' ? '+' : '-' }} Rs. {{ number_format($component->amount, 2) }}
                </td>
            </tr>
            @endforeach
            
            @if($payslip->deductions > 0)
            <tr>
                <td>
                    Attendance Deduction 
                    <span class="subtext">({{ $payslip->absences_count }} absence(s))</span>
                </td>
                <td class="amount negative">- Rs. {{ number_format($payslip->deductions, 2) }}</td>
            </tr>
            @endif
            
            @if($payslip->overtime_amount > 0)
            <tr>
                <td>
                    Overtime 
                    <span class="subtext">({{ $payslip->overtime_hours }} hrs)</span>
                </td>
                <td class="amount positive">+ Rs. {{ number_format($payslip->overtime_amount, 2) }}</td>
            </tr>
            @endif
            
            @if($payslip->manual_adjustment != 0)
            <tr>
                <td>
                    Manual Adjustment
                    <div class="subtext">Note: {{ $payslip->adjustment_note }}</div>
                </td>
                <td class="amount {{ $payslip->manual_adjustment > 0 ? 'positive' : 'negative' }}">
                    {{ $payslip->manual_adjustment > 0 ? '+' : '-' }} Rs. {{ number_format(abs($payslip->manual_adjustment), 2) }}
                </td>
            </tr>
            @endif
            
            <tr class="net-pay-row">
                <td>Net Pay</td>
                <td class="amount">Rs. {{ number_format($payslip->net_pay, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        Generated on {{ now()->format('M d, Y H:i') }} <br>
        &copy; {{ date('Y') }} {{ $payslip->company->name ?? 'PayTrack' }}. All calculations comply with FBR and Provincial Labor Laws.
    </div>
</body>
</html>
