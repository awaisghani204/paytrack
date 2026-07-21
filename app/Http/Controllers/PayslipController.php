<?php

namespace App\Http\Controllers;

use App\Models\Payslip;
use Illuminate\Http\Request;

class PayslipController extends Controller
{
    public function show(Payslip $payslip)
    {
        // Ensure the user has access to this payslip (scoping to company)
        if ($payslip->company_id !== auth()->user()->company_id) {
            abort(403, 'Unauthorized access to payslip.');
        }

        if (auth()->user()->hasRole('employee') && $payslip->employee_id !== auth()->user()->employee_id) {
            abort(403, 'You can only view your own payslips.');
        }

        return view('pdf.payslip', compact('payslip'));
    }

    public function download(Payslip $payslip)
    {
        // Ensure the user has access to this payslip
        if ($payslip->company_id !== auth()->user()->company_id) {
            abort(403, 'Unauthorized access to payslip.');
        }

        if (auth()->user()->hasRole('employee') && $payslip->employee_id !== auth()->user()->employee_id) {
            abort(403, 'You can only download your own payslips.');
        }

        $isPdf = true;
        $pdf = app('dompdf.wrapper')->loadView('pdf.payslip', compact('payslip', 'isPdf'));
        
        $filename = 'Payslip_' . $payslip->employee->employee_code . '_' . \Carbon\Carbon::parse($payslip->payrollRun->period_start)->format('M_Y') . '.pdf';
        
        return $pdf->download($filename);
    }
}
