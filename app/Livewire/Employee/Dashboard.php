<?php

namespace App\Livewire\Employee;

use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\Payslip;
use Carbon\Carbon;
use Livewire\Component;

class Dashboard extends Component
{
    public $showRequestModal = false;
    public $selectedMonth;

    public function mount()
    {
        $this->selectedMonth = Carbon::now()->format('Y-m');
    }

    public function render()
    {
        $employee = auth()->user()->employee;

        if (!$employee) {
            abort(403, 'No employee profile linked to this account.');
        }

        // Greeting
        $now = Carbon::now();
        $hour = $now->hour;
        if ($hour < 12) {
            $greeting = 'morning';
        } elseif ($hour < 17) {
            $greeting = 'afternoon';
        } else {
            $greeting = 'evening';
        }

        // Selected Date Parsing
        $selectedDate = Carbon::parse($this->selectedMonth . '-01');
        $displayMonth = $selectedDate->format('F Y');

        // Generate list of months for the filter (e.g., last 12 months)
        $availableMonths = [];
        for ($i = 0; $i < 12; $i++) {
            $m = Carbon::now()->startOfMonth()->subMonths($i);
            $availableMonths[$m->format('Y-m')] = $m->format('F Y');
        }

        // Attendance Stats (Selected month)
        $stats = \App\Support\AttendanceStats::forEmployee($employee->id, $selectedDate->year, $selectedDate->month);
        
        $presentCount = $stats['presentCount'];
        $absentCount = $stats['absentCount'];
        $lateCount = $stats['lateCount'];
        $onLeaveCount = $stats['onLeaveCount'];
        $attendanceRate = $stats['attendanceRate'];
        $dailyBreakdown = $stats['dailyBreakdown'];

        // Recent Payslips
        $recentPayslips = Payslip::with('payrollRun')
            ->where('employee_id', $employee->id)
            ->latest('id')
            ->take(3)
            ->get();

        // Pending Leave Count
        $pendingLeaveCount = LeaveRequest::where('employee_id', $employee->id)
            ->where('status', 'pending')
            ->count();

        // Recent Activity (Own events)
        $recentLeaves = LeaveRequest::where('employee_id', $employee->id)
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($lr) {
                return (object)[
                    'type' => 'leave_request',
                    'description' => "Requested {$lr->days_count} days of leave",
                    'timestamp' => $lr->created_at->diffForHumans(),
                    'created_at' => $lr->created_at
                ];
            });

        // Simulating recent attendance in the activity feed
        $recentAttendances = Attendance::where('employee_id', $employee->id)
            ->latest('date')
            ->take(5)
            ->get()
            ->map(function ($att) {
                return (object)[
                    'type' => $att->status,
                    'description' => "Marked " . str_replace('_', ' ', $att->status) . " on " . \Carbon\Carbon::parse($att->date)->format('M j'),
                    'timestamp' => $att->updated_at->diffForHumans(),
                    'created_at' => $att->updated_at
                ];
            });

        $recentActivity = collect($recentLeaves)
            ->merge($recentAttendances)
            ->sortByDesc('created_at')
            ->take(5)
            ->values()
            ->all();

        // Performance Score & Rank Calculation
        $performanceData = \App\Support\PerformanceScorer::forEmployee(
            $employee->id,
            $selectedDate->year,
            $selectedDate->month,
            $employee->company_id ?? 1
        );

        $allCompanyEmployees = \App\Models\Employee::where('status', 'active')
            ->where('company_id', $employee->company_id ?? 1)
            ->get();

        $rankedEmployees = $allCompanyEmployees->map(function ($emp) use ($selectedDate, $employee, $performanceData) {
            if ($emp->id === $employee->id) {
                $score = $performanceData;
            } else {
                $score = \App\Support\PerformanceScorer::forEmployee(
                    $emp->id,
                    $selectedDate->year,
                    $selectedDate->month,
                    $employee->company_id ?? 1
                );
            }
            return [
                'id' => $emp->id,
                'score' => $score['total_score'],
            ];
        })
        ->filter(fn($item) => $item['score'] > 0)
        ->sortByDesc('score')
        ->values();

        if ($performanceData['total_score'] > 0) {
            $rankIndex = $rankedEmployees->search(fn($item) => $item['id'] === $employee->id);
            $rankPosition = $rankIndex !== false ? $rankIndex + 1 : null;
        } else {
            $rankPosition = null;
        }

        $totalRankedCount = $rankedEmployees->count();
        $isEmployeeOfTheMonth = ($rankPosition === 1 && $performanceData['total_score'] > 0);

        return view('livewire.employee.dashboard', compact(
            'greeting',
            'employee',
            'presentCount',
            'absentCount',
            'lateCount',
            'onLeaveCount',
            'attendanceRate',
            'dailyBreakdown',
            'recentPayslips',
            'pendingLeaveCount',
            'recentActivity',
            'availableMonths',
            'displayMonth',
            'performanceData',
            'rankPosition',
            'totalRankedCount',
            'isEmployeeOfTheMonth'
        ))->layout('layouts.employee', ['title' => 'Dashboard']);
    }
}
