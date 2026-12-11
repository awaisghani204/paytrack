<?php

namespace App\Livewire;

use App\Models\Employee;
use App\Models\PerformanceRating;
use App\Support\PerformanceScorer;
use Carbon\Carbon;
use Livewire\Component;

class PerformanceLeaderboard extends Component
{
    public string $selectedMonth;
    public string $search = '';

    public function mount()
    {
        $this->selectedMonth = Carbon::now()->format('Y-m');
    }

    public function saveHrRating($employeeId, $rating, $notes = null)
    {
        $companyId = auth()->user()->company_id ?? 1;
        $date = Carbon::parse($this->selectedMonth . '-01');

        PerformanceRating::updateOrCreate(
            [
                'company_id'  => $companyId,
                'employee_id' => $employeeId,
                'year'        => $date->year,
                'month'       => $date->month,
            ],
            [
                'hr_quality_rating' => (int) $rating ?: null,
                'hr_notes'          => trim($notes) ?: null,
            ]
        );

        \Illuminate\Support\Facades\Cache::forget("perf_score_{$companyId}_{$employeeId}_{$date->year}_{$date->month}");

        session()->flash('success', 'HR Quality Rating saved successfully.');
    }

    public function render()
    {
        $companyId = auth()->user()->company_id ?? 1;
        $date = Carbon::parse($this->selectedMonth . '-01');
        $year = $date->year;
        $month = $date->month;

        // Month selector options (past 12 months)
        $availableMonths = [];
        for ($i = 0; $i < 12; $i++) {
            $m = Carbon::now()->startOfMonth()->subMonths($i);
            $availableMonths[$m->format('Y-m')] = $m->format('F Y');
        }

        // Fetch all active employees with department and designation
        $employees = Employee::with(['department', 'designation'])
            ->where('status', 'active')
            ->when($this->search, function ($query) {
                $query->where('full_name', 'like', '%' . $this->search . '%')
                    ->orWhere('employee_code', 'like', '%' . $this->search . '%');
            })
            ->get();

        // Calculate scores for each employee
        $leaderboard = $employees->map(function ($emp) use ($year, $month, $companyId) {
            $scoreData = PerformanceScorer::forEmployee($emp->id, $year, $month, $companyId);
            return (object) array_merge([
                'employee' => $emp,
            ], $scoreData);
        })->sortByDesc('total_score')->values();

        // Assign ranks
        $rank = 1;
        foreach ($leaderboard as $item) {
            $item->rank = $rank++;
        }

        // Top employee of the month
        $topEmployee = $leaderboard->first();

        return view('livewire.performance-leaderboard', [
            'leaderboard'     => $leaderboard,
            'topEmployee'     => $topEmployee,
            'availableMonths' => $availableMonths,
            'displayMonth'    => $date->format('F Y'),
        ])->layout('layouts.app', ['title' => 'Performance Leaderboard']);
    }
}
