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

        // Attendance Stats (This month)
        $stats = \App\Support\AttendanceStats::forEmployee($employee->id, $now->year, $now->month);
        
        $presentCount = $stats['presentCount'];
        $absentCount = $stats['absentCount'];
        $lateCount = $stats['lateCount'];
        $onLeaveCount = $stats['onLeaveCount'];
        $attendanceRate = $stats['attendanceRate'];
        $dailyBreakdown = $stats['dailyBreakdown'];

        // Latest Payslip
        $latestPayslip = Payslip::with('payrollRun')
            ->where('employee_id', $employee->id)
            ->latest('id')
            ->first();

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

        return view('livewire.employee.dashboard', compact(
            'greeting',
            'presentCount',
            'absentCount',
            'lateCount',
            'onLeaveCount',
            'attendanceRate',
            'dailyBreakdown',
            'latestPayslip',
            'pendingLeaveCount',
            'recentActivity'
        ))->layout('layouts.employee', ['title' => 'Dashboard']);
    }
}
