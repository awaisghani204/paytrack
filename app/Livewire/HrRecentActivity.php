<?php

namespace App\Livewire;

use Livewire\Component;

class HrRecentActivity extends Component
{
    public function render()
    {
        $companyId = auth()->user()->company_id;

        $leaveRequests = \App\Models\LeaveRequest::with('employee')
            ->where('company_id', $companyId)
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($lr) {
                return (object)[
                    'type' => 'leave_request',
                    'description' => "{$lr->employee?->full_name} requested leave ({$lr->days_count} days)",
                    'timestamp' => $lr->created_at->diffForHumans(),
                    'created_at' => $lr->created_at,
                    'url' => route('leave-requests.index')
                ];
            });
            
        $taskSubmissions = \App\Models\TaskAssignment::with(['employee', 'task'])
            ->where('company_id', $companyId)
            ->where('status', 'submitted')
            ->latest('submitted_at')
            ->take(5)
            ->get()
            ->map(function ($ta) {
                return (object)[
                    'type' => 'task_submitted',
                    'description' => "{$ta->employee?->full_name} submitted work for \"{$ta->task?->title}\"",
                    'timestamp' => $ta->submitted_at->diffForHumans(),
                    'created_at' => $ta->submitted_at,
                    'url' => route('tasks.detail', $ta->task_id)
                ];
            });

        $recentActivity = $leaveRequests->concat($taskSubmissions)
            ->sortByDesc('created_at')
            ->take(5)
            ->values()
            ->all();

        return view('livewire.hr-recent-activity', [
            'recentActivity' => $recentActivity
        ]);
    }
}
