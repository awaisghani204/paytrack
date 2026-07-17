<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\PayrollRun;
use App\Models\Payslip;
use App\Models\Department;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class PayrollManagement extends Component
{
    use WithPagination;

    public ?string $selectedPeriod = null;
    public string $search = '';
    public ?string $departmentFilter = null;
    public bool $isGenerating = false;
    public ?int $adjustingPayslipId = null;
    public string $adjustmentAmount = '';
    public string $adjustmentNote = '';

    public function mount()
    {
        $this->selectedPeriod = request('month', now()->format('Y-m'));
    }

    public function updatedSelectedPeriod()
    {
        $this->resetPage();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingDepartmentFilter()
    {
        $this->resetPage();
    }

    public function updateOvertime($payslipId, $hours, $amount)
    {
        $payrollRun = $this->getPayrollRun();
        if (!$payrollRun || !$payrollRun->isEditable()) {
            return;
        }

        $payslip = Payslip::findOrFail($payslipId);
        $payslip->overtime_hours = $hours;
        $payslip->overtime_amount = $amount;
        $payslip->calculateNetPay();
    }

    public function openAdjustment($payslipId)
    {
        $payrollRun = $this->getPayrollRun();
        if (!$payrollRun || !$payrollRun->isEditable()) {
            return;
        }

        $payslip = Payslip::findOrFail($payslipId);
        $this->adjustingPayslipId = $payslipId;
        $this->adjustmentAmount = (string) $payslip->manual_adjustment;
        $this->adjustmentNote = $payslip->adjustment_note ?? '';
    }

    private function getPayrollRun()
    {
        if (!$this->selectedPeriod) {
            return null;
        }
        
        return PayrollRun::where('month', $this->selectedPeriod)->first();
    }

    public function saveAdjustment()
    {
        $this->validate([
            'adjustmentAmount' => 'required|numeric',
            'adjustmentNote' => 'required_if:adjustmentAmount,!=,0|nullable|string|max:150',
        ], [
            'adjustmentNote.required_if' => 'Please explain the reason for this adjustment.',
        ]);

        $payslip = Payslip::findOrFail($this->adjustingPayslipId);
        $amount = (float) $this->adjustmentAmount;
        
        $payslip->manual_adjustment = $amount;
        $payslip->adjustment_note = $amount != 0 ? $this->adjustmentNote : null;
        $payslip->calculateNetPay();

        $this->adjustingPayslipId = null;
        $this->adjustmentAmount = '';
        $this->adjustmentNote = '';
        
        session()->flash('success', 'Adjustment saved.');
    }

    public function cancelAdjustment()
    {
        $this->adjustingPayslipId = null;
        $this->adjustmentAmount = '';
        $this->adjustmentNote = '';
    }

    public function generateAllPayslips()
    {
        $this->isGenerating = true;
        
        $payrollRun = $this->getPayrollRun();
        if (!$payrollRun) return;
        
        foreach ($payrollRun->payslips as $payslip) {
            $payslip->update(['pdf_path' => 'generated', 'generated_at' => now()]);
        }
        
        $payrollRun->update(['status' => 'completed', 'run_at' => now()]);
        
        $this->isGenerating = false;
        session()->flash('success', 'All payslips generated successfully. You can now view and print them.');
    }

    public function render()
    {
        $payrollRun = $this->getPayrollRun();
        
        $availablePeriods = collect();
        for ($i = 0; $i < 12; $i++) {
            $date = now()->subMonths($i);
            $availablePeriods->push([
                'value' => $date->format('Y-m'),
                'label' => $date->format('F Y'),
            ]);
        }

        if (!$payrollRun) {
            return view('livewire.payroll-management', [
                'payslips' => collect(),
                'payrollRun' => null,
                'totalDisbursement' => 0,
                'totalDeductions' => 0,
                'totalOvertimePaid' => 0,
                'totalOvertimeHours' => 0,
                'employeesWithDeductions' => 0,
                'generationPercent' => 0,
                'departments' => collect(),
                'availablePeriods' => $availablePeriods,
            ]);
        }
        
        $payslipsQuery = Payslip::query()
            ->where('payroll_run_id', $payrollRun->id)
            ->whereHas('employee', function ($q) {
                $q->when($this->search, fn($q2) => $q2->where('full_name', 'like', '%'.$this->search.'%'))
                  ->when($this->departmentFilter, fn($q2) => $q2->where('department_id', $this->departmentFilter));
            })
            ->with(['employee.department', 'employee.designation']);
            
        $payslips = $payslipsQuery->paginate(4);

        $totalDisbursement = Payslip::where('payroll_run_id', $payrollRun->id)->sum('net_pay');
        $totalDeductions = Payslip::where('payroll_run_id', $payrollRun->id)->sum('deductions');
        $totalOvertimePaid = Payslip::where('payroll_run_id', $payrollRun->id)->sum('overtime_amount');
        $totalOvertimeHours = Payslip::where('payroll_run_id', $payrollRun->id)->sum('overtime_hours');
        
        $employeesWithDeductions = Payslip::where('payroll_run_id', $payrollRun->id)->where('deductions', '>', 0)->count();
        $generatedCount = Payslip::where('payroll_run_id', $payrollRun->id)->whereNotNull('pdf_path')->count();
        $totalCount = Payslip::where('payroll_run_id', $payrollRun->id)->count();
        
        $generationPercent = $totalCount > 0 ? round(($generatedCount / $totalCount) * 100) : 0;
        
        $departments = Department::all();

        return view('livewire.payroll-management', [
            'payslips' => $payslips,
            'payrollRun' => $payrollRun,
            'totalDisbursement' => $totalDisbursement,
            'totalDeductions' => $totalDeductions,
            'totalOvertimePaid' => $totalOvertimePaid,
            'totalOvertimeHours' => $totalOvertimeHours,
            'employeesWithDeductions' => $employeesWithDeductions,
            'generationPercent' => $generationPercent,
            'departments' => $departments,
            'availablePeriods' => $availablePeriods,
        ]);
    }
}
