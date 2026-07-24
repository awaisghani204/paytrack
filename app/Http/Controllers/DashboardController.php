<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display the dashboard view.
     */
    public function index(Request $request): View
    {
        $now = Carbon::now();
        $selectedDate = $now->copy();

        if ($request->filled('date')) {
            try {
                $selectedDate = Carbon::createFromFormat('Y-m-d', $request->query('date'));
            } catch (\Throwable) {
                $selectedDate = $now->copy();
            }
        }

        $selectedDateString = $selectedDate->toDateString();
        $hour = $now->hour;

        if ($hour < 12) {
            $greeting = 'morning';
        } elseif ($hour < 17) {
            $greeting = 'afternoon';
        } else {
            $greeting = 'evening';
        }

        $totalEmployees = Employee::count();
        $employeeTrend = null; // or e.g. 2

        $today = $now;
        $attendanceDate = $selectedDate;
        $todayAttendanceCounts = Attendance::query()
            ->whereDate('date', $selectedDateString)
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        $presentCount = (int) ($todayAttendanceCounts['present'] ?? 0);
        $absentCount = (int) ($todayAttendanceCounts['absent'] ?? 0);
        $lateCount = (int) ($todayAttendanceCounts['late'] ?? 0);
        $leaveCount = (int) ($todayAttendanceCounts['on_leave'] ?? 0);

        $payrollStatusText = '—';
        $daysUntilPayroll = 0;
        $nextPayoutDate = null;
        $payrollReadyPercent = 0;

        $leaveRequests = \App\Models\LeaveRequest::with('employee')
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($lr) {
                return (object)[
                    'type' => 'leave_request',
                    'description' => "{$lr->employee->full_name} requested leave ({$lr->days_count} days)",
                    'timestamp' => $lr->created_at->diffForHumans(),
                    'created_at' => $lr->created_at
                ];
            });

        // Simulating other events for the feed, normally this would pull from attendance/employee creations
        // Since we only have Leave Requests reliably timestamped for now, we'll just use them.
        // In a real scenario, you'd merge $leaveRequests with other collections and sortByDesc('created_at').
        
        $recentActivity = collect($leaveRequests)
            ->sortByDesc('created_at')
            ->take(5)
            ->values()
            ->all();

        // Fetch nearest upcoming tasks that are pending completion
        $companyId = auth()->user()->company_id ?? 1;

        $upcomingTasksRaw = \App\Models\Task::where('company_id', $companyId)
            ->where(function ($query) {
                $query->doesntHave('assignments')
                      ->orWhereHas('assignments', function ($q) {
                          $q->where('status', '!=', 'completed');
                      });
            })
            ->orderBy('due_date', 'asc')
            ->take(5)
            ->get();
            
        $upcomingTasks = $upcomingTasksRaw->map(function ($task) use ($now) {
            $daysUntilDue = $task->due_date 
                ? (int) $now->startOfDay()->diffInDays($task->due_date->startOfDay(), false)
                : 999;
            
            if ($daysUntilDue < 0) {
                $dueLabel = 'Overdue (' . $task->due_date->format('M j') . ')';
                $isUrgent = true;
            } elseif ($daysUntilDue === 0) {
                $dueLabel = 'Today';
                $isUrgent = true;
            } elseif ($daysUntilDue === 1) {
                $dueLabel = 'Tomorrow';
                $isUrgent = true;
            } else {
                $dueLabel = $task->due_date ? $task->due_date->format('M j') : 'No Due Date';
                $isUrgent = $daysUntilDue <= 2;
            }

            return (object)[
                'title' => $task->title,
                'description' => $task->description,
                'is_urgent' => $isUrgent,
                'due_label' => $dueLabel,
                'id' => $task->id
            ];
        });

        $lastSyncText = 'Just now';

        return view('dashboard', compact(
            'greeting',
            'totalEmployees',
            'employeeTrend',
            'today',
            'attendanceDate',
            'selectedDateString',
            'presentCount',
            'absentCount',
            'lateCount',
            'leaveCount',
            'payrollStatusText',
            'daysUntilPayroll',
            'nextPayoutDate',
            'payrollReadyPercent',
            'recentActivity',
            'upcomingTasks',
            'lastSyncText'
        ));
    }
}
