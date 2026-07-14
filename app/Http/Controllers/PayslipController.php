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

        return view('pdf.payslip', compact('payslip'));
    }
}
