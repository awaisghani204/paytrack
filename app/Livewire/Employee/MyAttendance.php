<?php

namespace App\Livewire\Employee;

use App\Support\AttendanceStats;
use Livewire\Component;

class MyAttendance extends Component
{
    public string $selectedMonth;

    public function mount()
    {
        if (!auth()->user()->employee) {
            abort(403, 'No employee record is linked to this account. Contact your HR administrator.');
        }

        $this->selectedMonth = now()->format('Y-m');
    }

    public function updatedSelectedMonth(): void
    {
        // Triggers re-render
    }

    public function render()
    {
        $employee = auth()->user()->employee;
        
        [$year, $month] = explode('-', $this->selectedMonth);
        
        $stats = AttendanceStats::forEmployee($employee->id, $year, $month);

        // Build period selector (last 12 months)
        $availablePeriods = collect();
        for ($i = 0; $i < 12; $i++) {
            $d = now()->subMonths($i);
            $availablePeriods->push([
                'value' => $d->format('Y-m'),
                'label' => $d->format('F Y'),
            ]);
        }

        return view('livewire.employee.my-attendance', array_merge($stats, [
            'availablePeriods' => $availablePeriods
        ]))->layout('layouts.employee', ['title' => 'My Attendance']);
    }
}
