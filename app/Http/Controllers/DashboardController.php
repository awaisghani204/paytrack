<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display the dashboard view.
     */
    public function index(): View
    {
        $now = Carbon::now();
        $hour = $now->hour;

        if ($hour < 12) {
            $greeting = 'morning';
        } elseif ($hour < 17) {
            $greeting = 'afternoon';
        } else {
            $greeting = 'evening';
        }

        // TODO: replace with real Eloquent aggregate queries
        $totalEmployees = 0;
        $employeeTrend = null; // or e.g. 2
        
        $today = $now;
        $presentCount = 0;
        $absentCount = 0;
        $lateCount = 0;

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
