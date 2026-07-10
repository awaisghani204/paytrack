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

        $payrollStatusText = '—';
        $daysUntilPayroll = 0;
        $nextPayoutDate = null;
        $payrollReadyPercent = 0;

        $recentActivity = []; // empty array for now
        $upcomingTasks = []; // empty array for now

        $lastSyncText = '—';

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
