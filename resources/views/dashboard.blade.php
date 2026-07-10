<x-app-layout>
    <x-slot:title>Dashboard</x-slot:title>

    <!-- 1. GREETING ROW -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl font-bold text-navy">
                Good {{ $greeting }}, {{ explode(' ', auth()->user()->name ?? 'Guest User')[0] }}.
            </h1>
            <p class="text-sm text-gray-500 mt-1">Here's what's happening with your workforce on {{ $attendanceDate->format('M j, Y') }}.</p>
        </div>
        <div class="flex flex-col sm:items-end gap-3">
            <form method="GET" action="{{ route('dashboard') }}" class="flex items-center gap-2">
                <label for="dashboard-date" class="sr-only">Select attendance date</label>
                <input
                    id="dashboard-date"
                    name="date"
                    type="date"
                    value="{{ $selectedDateString }}"
                    class="rounded-full border-gray-300 text-sm shadow-sm focus:border-navy focus:ring-navy"
                >
                <button type="submit" class="inline-flex items-center justify-center rounded-full border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:border-navy hover:text-navy transition-colors">
                    View
                </button>
                @if($selectedDateString !== now()->toDateString())
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center rounded-full border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:border-navy hover:text-navy transition-colors">
                        Today
                    </a>
                @endif
            </form>
            <form method="POST" action="{{ route('attendance.mark-today') }}">
                @csrf
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-full bg-navy px-5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-navy-dark focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-navy transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.35 3.836c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m8.9-4.414c.376.023.75.05 1.124.08 1.131.094 1.976 1.057 1.976 2.192V16.5A2.25 2.25 0 0118 18.75h-2.25m-7.5-10.5H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V18.75m-7.5-10.5h6.375c.621 0 1.125.504 1.125 1.125v9.375m-8.25-3l1.5 1.5 3-3.75" />
                    </svg>
                    Mark Attendance
                </button>
            </form>
        </div>
    </div>

    <!-- 2. STAT CARDS ROW -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">
        <!-- Card 1: Total Employees -->
        <x-ui.card>
            <div class="absolute top-5 right-5 w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-600">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                </svg>
            </div>
            <h3 class="text-xs font-semibold tracking-wide uppercase text-gray-500">TOTAL EMPLOYEES</h3>
            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalEmployees }}</p>
            @if(!is_null($employeeTrend) && $employeeTrend != 0)
                <p class="mt-2 text-xs text-green-600 flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25" /></svg>
                    +{{ $employeeTrend }} this month
                </p>
            @endif
        </x-ui.card>

        <!-- Card 2: Today's Attendance -->
        <x-ui.card>
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xs font-semibold tracking-wide uppercase text-gray-500">
                    {{ $attendanceDate->isToday() ? "TODAY'S ATTENDANCE" : 'ATTENDANCE HISTORY' }}
                </h3>
                <span class="inline-flex items-center rounded-full bg-gray-100 px-2 py-1 text-xs font-medium text-gray-600">{{ $attendanceDate->format('M j') }}</span>
            </div>
            <div class="grid grid-cols-3 gap-4 text-center">
                <div>
                    <p class="text-xl font-bold text-green-600">{{ $presentCount }}</p>
                    <p class="text-xs text-gray-500 mt-0.5">Present</p>
                </div>
                <div>
                    <p class="text-xl font-bold text-red-600">{{ $absentCount }}</p>
                    <p class="text-xs text-gray-500 mt-0.5">Absent</p>
                </div>
                <div>
                    <p class="text-xl font-bold text-gray-900">{{ $lateCount }}</p>
                    <p class="text-xs text-gray-500 mt-0.5">Late</p>
                </div>
            </div>
            <p class="mt-3 text-xs text-gray-500 text-center">
                Showing attendance for {{ $attendanceDate->format('M j, Y') }}.
            </p>
        </x-ui.card>

        <!-- Card 3: Payroll Status -->
        <x-ui.card>
            <h3 class="text-xs font-semibold tracking-wide uppercase text-gray-500 mb-2">PAYROLL STATUS</h3>
            <p class="text-lg font-bold text-navy">{{ $payrollStatusText }}</p>
            <p class="text-xs text-gray-500 mt-0.5">Next payout: {{ $nextPayoutDate ?? '—' }}</p>
            
            <div class="h-1.5 w-full rounded-full bg-gray-100 mt-4">
                <div class="h-full rounded-full bg-green-500 transition-all duration-500" style="width: {{ $payrollReadyPercent }}%"></div>
            </div>
            <p class="text-xs text-gray-500 mt-1.5">{{ $payrollReadyPercent }}% Ready</p>
        </x-ui.card>
    </div>

    <!-- 3. TWO-COLUMN SPLIT -->
    <div class="grid grid-cols-1 lg:grid-cols-[65%_35%] gap-5 mb-6">
        
        <!-- LEFT: Recent Activity -->
        <x-ui.card>
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-semibold text-gray-900 text-base">Recent Activity</h2>
                <a href="{{ route('activity.index') }}" class="text-sm text-navy hover:underline font-medium">View All</a>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse($recentActivity as $activity)
                    @php
                        $iconData = match($activity->type ?? '') {
                            'present' => ['color' => 'text-green-600', 'bg' => 'bg-green-50', 'badge' => 'green', 'badgeText' => 'PRESENT', 'svg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />'],
                            'leave_request' => ['color' => 'text-amber-600', 'bg' => 'bg-amber-50', 'badge' => 'amber', 'badgeText' => 'PENDING', 'svg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2.m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />'],
                            'updated' => ['color' => 'text-blue-600', 'bg' => 'bg-blue-50', 'badge' => 'gray', 'badgeText' => 'UPDATED', 'svg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />'],
                            'late' => ['color' => 'text-gray-600', 'bg' => 'bg-gray-100', 'badge' => 'gray-outline', 'badgeText' => 'LATE', 'svg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />'],
                            default => ['color' => 'text-gray-400', 'bg' => 'bg-gray-50', 'badge' => 'gray', 'badgeText' => 'LOG', 'svg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />']
                        };
                    @endphp
                    <div class="flex items-start gap-3 py-3 last:pb-0">
                        <div class="shrink-0 w-8 h-8 rounded-full flex items-center justify-center {{ $iconData['bg'] }} {{ $iconData['color'] }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">{!! $iconData['svg'] !!}</svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900 truncate">{{ $activity->description ?? 'Unknown activity' }}</p>
                            <p class="text-xs text-gray-500 mt-0.5 truncate">{{ $activity->timestamp ?? 'Just now' }}</p>
                        </div>
                        <div class="shrink-0 ml-4">
                            <x-ui.badge :color="$iconData['badge']">{{ $iconData['badgeText'] }}</x-ui.badge>
                        </div>
                    </div>
                @empty
                    <div class="py-10 text-center">
                        <p class="text-sm text-gray-400">No recent activity yet</p>
                    </div>
                @endforelse
            </div>
        </x-ui.card>

        <!-- RIGHT: Upcoming Tasks -->
        <x-ui.card>
            <h2 class="font-semibold text-gray-900 text-base mb-4">Upcoming Tasks</h2>
            <div class="divide-y divide-gray-100 mb-4">
                @forelse($upcomingTasks as $task)
                    <div class="py-3 first:pt-0">
                        <div class="flex items-start gap-2">
                            <!-- Stub icon based on task type -->
                            <svg class="w-4 h-4 mt-0.5 text-gray-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                            </svg>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900">{{ $task->title ?? 'Task Title' }}</p>
                                <p class="text-xs text-gray-500 mt-0.5 line-clamp-2">{{ $task->description ?? 'No description' }}</p>
                                @if(isset($task->is_urgent) && $task->is_urgent)
                                    <p class="text-xs font-semibold text-red-600 mt-1.5">Due {{ $task->due_label ?? 'Soon' }}</p>
                                @else
                                    <p class="text-xs text-gray-500 mt-1.5">Due: {{ $task->due_label ?? 'TBD' }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="py-10 text-center flex flex-col justify-center h-full min-h-[150px]">
                        <p class="text-sm text-gray-400">No upcoming tasks</p>
                    </div>
                @endforelse
            </div>
            
            <button type="button" @click="console.log('Open Add Task Modal')" class="w-full flex items-center justify-center gap-1 border-2 border-dashed border-gray-300 rounded-full py-2.5 text-sm font-medium text-gray-500 hover:border-navy hover:text-navy transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-navy mt-auto">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Add New Task
            </button>
        </x-ui.card>
        
    </div>

    <!-- 4. FOOTER BAR -->
    <div class="border-t border-gray-200 py-4 mt-8 flex flex-col sm:flex-row items-center justify-between text-xs text-gray-500 gap-2">
        <div class="flex items-center gap-4">
            <div class="flex items-center gap-1.5">
                <span class="relative flex h-2 w-2">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                </span>
                System Online
            </div>
            <span>&bull;</span>
            <span>Last Sync: {{ $lastSyncText ?? '—' }}</span>
        </div>
        <div>
            &copy; {{ date('Y') }} PayTrack Payroll Solutions. All rights reserved.
        </div>
    </div>

</x-app-layout>
