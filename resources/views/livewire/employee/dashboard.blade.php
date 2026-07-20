<div>
    <!-- 1. GREETING ROW -->
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">
            Good {{ $greeting }}, <span class="text-portal">{{ explode(' ', auth()->user()->name)[0] }}</span>
        </h1>
        <p class="text-sm text-gray-500 mt-2 font-medium">Here is your activity summary for {{ now()->format('F Y') }}.</p>
    </div>

    <!-- 2. STAT CARDS ROW -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Card 1: This Month's Attendance -->
        <x-portal.card class="group">
            <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 rounded-full bg-blue-50 opacity-50 group-hover:scale-110 transition-transform"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-xs font-bold tracking-widest uppercase text-gray-400">ATTENDANCE</h3>
                    <span class="inline-flex items-center rounded-xl bg-portal-tint/30 px-2.5 py-1 text-xs font-semibold text-portal ring-1 ring-inset ring-portal/10">{{ $attendanceRate }}% Rate</span>
                </div>
                <div class="flex-1 flex items-end justify-between gap-[2px] mt-6 h-32 w-full" aria-hidden="true">
                    @foreach($dailyBreakdown as $day)
                        @php
                            if ($day['status'] === 'present') {
                                $barColor = 'bg-portal'; 
                            } elseif ($day['status'] === 'absent') {
                                $barColor = 'bg-red-500';
                            } elseif ($day['status'] === 'on_leave') {
                                $barColor = 'bg-gray-400'; 
                            } elseif ($day['status'] === 'late') {
                                $barColor = 'bg-amber-400'; 
                            } else {
                                $barColor = 'bg-gray-200'; 
                            }
                        @endphp
                        
                        <div class="flex flex-col items-center flex-1 h-full gap-2 min-w-0">
                            <div class="w-full rounded-sm {{ $barColor }} transition-colors duration-300 flex-1 hover:opacity-80"
                                 title="{{ $day['date']->format('M j') }}: {{ $day['status'] ? ucfirst(str_replace('_', ' ', $day['status'])) : ($day['isWeekend'] ? 'Weekend' : 'No data') }}"></div>
                            <span class="text-[9px] text-gray-400 font-medium">{!! ($day['date']->day % 5 === 0 || $day['date']->day === 1 || $day['date']->day === $day['date']->daysInMonth) ? $day['date']->format('j') : '&nbsp;' !!}</span>
                        </div>
                    @endforeach
                </div>

                <!-- Legend -->
                <div class="mt-5 flex flex-wrap items-center justify-center gap-x-4 gap-y-2">
                    <div class="flex items-center gap-1.5">
                        <div class="w-2.5 h-2.5 rounded-sm bg-portal"></div>
                        <span class="text-[10px] uppercase font-bold tracking-wider text-gray-500">Present</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <div class="w-2.5 h-2.5 rounded-sm bg-amber-400"></div>
                        <span class="text-[10px] uppercase font-bold tracking-wider text-gray-500">Late</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <div class="w-2.5 h-2.5 rounded-sm bg-red-500"></div>
                        <span class="text-[10px] uppercase font-bold tracking-wider text-gray-500">Absent</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <div class="w-2.5 h-2.5 rounded-sm bg-gray-400"></div>
                        <span class="text-[10px] uppercase font-bold tracking-wider text-gray-500">Leave</span>
                    </div>
                </div>
            </div>
        </x-portal.card>

        <!-- Card 2: Latest Payslip -->
        <x-portal.card variant="feature">
            <h3 class="text-xs font-bold tracking-widest uppercase text-portal-tint/80 mb-4">LATEST PAYSLIP</h3>
            
            @if($latestPayslip)
                <div class="flex-1 flex flex-col justify-center">
                    <p class="text-4xl font-extrabold tracking-tight mb-2">Rs. {{ number_format($latestPayslip->net_pay, 2) }}</p>
                    <p class="text-xs text-portal-tint font-medium">Period: {{ \Carbon\Carbon::parse($latestPayslip->payrollRun->period_start)->format('M j') }} - {{ \Carbon\Carbon::parse($latestPayslip->payrollRun->period_end)->format('M j, Y') }}</p>
                </div>
                <div class="mt-6">
                    <a href="{{ route('payroll.payslip.show', $latestPayslip->id) }}" target="_blank" class="inline-flex items-center justify-center gap-2 rounded-xl bg-white/20 backdrop-blur-md px-4 py-2.5 text-sm font-semibold text-white hover:bg-white/30 w-full transition-colors border border-white/10">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                        </svg>
                        Download PDF
                    </a>
                </div>
            @else
                <div class="flex-1 flex flex-col items-center justify-center text-center">
                    <p class="text-sm text-portal-light">No payslips available yet.</p>
                </div>
            @endif
        </x-portal.card>

        <!-- Card 3: Leave Requests -->
        <x-portal.card class="group">
            <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 rounded-full bg-amber-50 opacity-50 group-hover:scale-110 transition-transform"></div>
            
            <div class="relative z-10 flex-1 flex flex-col h-full">
                <h3 class="text-xs font-bold tracking-widest uppercase text-gray-400 mb-4">LEAVE REQUESTS</h3>
                
                <div class="flex-1 flex flex-col justify-center items-center text-center">
                    <div class="w-16 h-16 rounded-2xl flex items-center justify-center mb-3 {{ $pendingLeaveCount > 0 ? 'bg-amber-100 text-amber-600' : 'bg-gray-100 text-gray-400' }}">
                        <span class="text-2xl font-bold">{{ $pendingLeaveCount }}</span>
                    </div>
                    <p class="text-sm font-semibold text-gray-600">Pending requests</p>
                </div>
                
                <div class="mt-6">
                    <x-portal.button variant="primary" wire:click="$set('showRequestModal', true)" class="w-full">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Request Leave
                    </x-portal.button>
                </div>
            </div>
        </x-portal.card>
    </div>

    <!-- Modals -->
    <x-ui.modal wire:model="showRequestModal" maxWidth="md">
        <div class="px-6 py-5 text-left">
            <h2 class="text-xl font-bold text-gray-900 mb-6">Request Leave</h2>
            <livewire:employee.leave-request-form />
        </div>
    </x-ui.modal>

    <!-- 3. TWO-COLUMN SPLIT -->
    <div class="grid grid-cols-1 lg:grid-cols-[65%_35%] gap-6 mb-8">
        
        <!-- LEFT: Recent Activity (Personal) -->
        <x-portal.card>
            <div class="flex items-center justify-between mb-6">
                <h2 class="font-bold text-gray-900 text-lg">My Recent Activity</h2>
            </div>
            <div class="space-y-4">
                @forelse($recentActivity as $activity)
                    @php
                        $iconData = match($activity->type ?? '') {
                            'present' => ['color' => 'text-emerald-600', 'bg' => 'bg-emerald-50', 'badge' => 'green', 'badgeText' => 'PRESENT', 'svg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />'],
                            'leave_request' => ['color' => 'text-portal', 'bg' => 'bg-portal-tint', 'badge' => 'indigo', 'badgeText' => 'LEAVE', 'svg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" />'],
                            'late' => ['color' => 'text-gray-600', 'bg' => 'bg-gray-100', 'badge' => 'gray-outline', 'badgeText' => 'LATE', 'svg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />'],
                            'absent' => ['color' => 'text-rose-600', 'bg' => 'bg-rose-50', 'badge' => 'red', 'badgeText' => 'ABSENT', 'svg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />'],
                            'on_leave' => ['color' => 'text-amber-600', 'bg' => 'bg-amber-50', 'badge' => 'amber', 'badgeText' => 'ON LEAVE', 'svg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />'],
                            default => ['color' => 'text-gray-400', 'bg' => 'bg-gray-50', 'badge' => 'gray', 'badgeText' => 'LOG', 'svg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />']
                        };
                    @endphp
                    <div class="flex items-center gap-4 p-3 rounded-2xl hover:bg-gray-50/80 transition-colors border border-transparent hover:border-gray-100">
                        <div class="shrink-0 w-10 h-10 rounded-xl flex items-center justify-center {{ $iconData['bg'] }} {{ $iconData['color'] }}">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">{!! $iconData['svg'] !!}</svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-bold text-gray-700 truncate">{{ $activity->description ?? 'Unknown activity' }}</p>
                            <p class="text-xs text-gray-400 mt-0.5 font-medium truncate">{{ $activity->timestamp ?? 'Just now' }}</p>
                        </div>
                        <div class="shrink-0 ml-4">
                            <x-ui.badge :color="$iconData['badge']">{{ $iconData['badgeText'] }}</x-ui.badge>
                        </div>
                    </div>
                @empty
                    <div class="py-10 text-center flex flex-col justify-center h-full">
                        <p class="text-sm font-medium text-gray-400">No recent activity</p>
                    </div>
                @endforelse
            </div>
        </x-portal.card>

        <!-- RIGHT: Quick Links -->
        <div class="space-y-4">
            <h2 class="font-bold text-gray-900 text-lg px-2">Quick Links</h2>
            
            <a href="{{ route('employee.attendance') }}" class="group flex items-center justify-between bg-white/80 backdrop-blur-xl rounded-2xl shadow-[0_4px_20px_rgb(0,0,0,0.03)] border border-gray-100 p-4 hover:shadow-[0_8px_30px_rgb(0,0,0,0.06)] hover:-translate-y-0.5 transition-all">
                <div class="flex items-center gap-4">
                    <x-portal.icon-box>
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                        </svg>
                    </x-portal.icon-box>
                    <div>
                        <p class="text-sm font-bold text-gray-900">My Attendance</p>
                        <p class="text-xs font-medium text-gray-500 mt-0.5">Check your daily logs</p>
                    </div>
                </div>
                <div class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 group-hover:bg-portal-tint group-hover:text-portal transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                    </svg>
                </div>
            </a>

            <a href="{{ route('employee.payslips') }}" class="group flex items-center justify-between bg-white/80 backdrop-blur-xl rounded-2xl shadow-[0_4px_20px_rgb(0,0,0,0.03)] border border-gray-100 p-4 hover:shadow-[0_8px_30px_rgb(0,0,0,0.06)] hover:-translate-y-0.5 transition-all">
                <div class="flex items-center gap-4">
                    <x-portal.icon-box>
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                        </svg>
                    </x-portal.icon-box>
                    <div>
                        <p class="text-sm font-bold text-gray-900">My Payslips</p>
                        <p class="text-xs font-medium text-gray-500 mt-0.5">Download salary history</p>
                    </div>
                </div>
                <div class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 group-hover:bg-portal-tint group-hover:text-portal transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                    </svg>
                </div>
            </a>

            <a href="{{ route('employee.profile') }}" class="group flex items-center justify-between bg-white/80 backdrop-blur-xl rounded-2xl shadow-[0_4px_20px_rgb(0,0,0,0.03)] border border-gray-100 p-4 hover:shadow-[0_8px_30px_rgb(0,0,0,0.06)] hover:-translate-y-0.5 transition-all">
                <div class="flex items-center gap-4">
                    <x-portal.icon-box>
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                        </svg>
                    </x-portal.icon-box>
                    <div>
                        <p class="text-sm font-bold text-gray-900">My Profile</p>
                        <p class="text-xs font-medium text-gray-500 mt-0.5">Update your details</p>
                    </div>
                </div>
                <div class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 group-hover:bg-portal-tint group-hover:text-portal transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                    </svg>
                </div>
            </a>
        </div>
        
    </div>
</div>
