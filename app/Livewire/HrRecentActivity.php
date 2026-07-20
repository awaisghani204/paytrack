<?php

namespace App\Livewire;

use Livewire\Component;

class HrRecentActivity extends Component
{
    public function render()
    {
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
                    'created_at' => $lr->created_at,
                    'url' => route('leave-requests.index')
                ];
            });
            
        $recentActivity = collect($leaveRequests)
            ->sortByDesc('created_at')
            ->take(5)
            ->values()
            ->all();

        return view('livewire.hr-recent-activity', compact('recentActivity'));
    }
}
