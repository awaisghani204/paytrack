<div>
    <!-- 1. GREETING ROW -->
    <div class="mb-6">
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">
            Good {{ $greeting }}, <span class="text-portal">{{ explode(' ', auth()->user()->name)[0] }}</span>
        </h1>
        <p class="text-sm text-gray-500 mt-2 font-medium">Here is your activity summary for {{ $displayMonth }}.</p>
    </div>

    <!-- 2. TOP ROW (Profile + Attendance) -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 mb-8">
        <!-- Profile Card -->
        <div class="lg:col-span-1">
            <x-portal.card class="flex flex-col items-center justify-center text-center p-6">
                <div class="shrink-0 mb-5">
                    @if(auth()->user()->profile_photo_url)
                        <img class="h-24 w-24 rounded-full bg-gray-50 object-cover border-[3px] border-portal/20 shadow-lg mx-auto" src="{{ auth()->user()->profile_photo_url }}" alt="{{ auth()->user()->name }}">
                    @else
                        <div class="h-24 w-24 rounded-full bg-portal-tint flex items-center justify-center text-portal font-bold text-4xl border-[3px] border-portal/20 shadow-lg mx-auto">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                    @endif
                </div>
                <h2 class="text-2xl font-bold text-gray-900 mb-3">{{ auth()->user()->name }}</h2>
                <div class="flex flex-col items-center text-[15px] text-gray-500 font-medium w-full space-y-1.5">
                    <div>Emp-ID: <span class="font-bold text-gray-900">{{ $employee->employee_code }}</span></div>
                    <div class="text-gray-700">{{ $employee->department->name ?? 'N/A' }}</div>
                    <div class="text-gray-700">{{ $employee->designation->title ?? 'N/A' }}</div>
                </div>
            </x-portal.card>
        </div>

        <!-- Attendance Summary -->
        <x-portal.card class="group lg:col-span-3 flex flex-col w-full h-full" x-data="{ selectedDay: null }">
            <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 rounded-full bg-blue-50 opacity-50 group-hover:scale-110 transition-transform"></div>
            <div class="relative z-10 flex-1 flex flex-col h-full">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-2 gap-4">
                    <h3 class="text-sm font-bold tracking-widest uppercase text-gray-400">ATTENDANCE SUMMARY</h3>
                    <div class="flex items-center gap-3">
                        <select wire:model.live="selectedMonth" class="rounded-xl border-gray-200 text-sm font-medium text-gray-600 focus:ring-portal focus:border-portal shadow-sm py-1.5 pl-3 pr-8">
                            @foreach($availableMonths as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                        <span class="inline-flex items-center rounded-xl bg-portal-tint/30 px-3 py-1.5 text-sm font-semibold text-portal ring-1 ring-inset ring-portal/10">{{ $attendanceRate }}% Overall Rate</span>
                    </div>
                </div>
                
                <!-- The Chart -->
                <div class="w-full overflow-x-auto custom-scrollbar mt-auto">
                    <div class="flex items-end justify-between gap-1 h-56 min-w-[600px] pb-2" aria-hidden="true">
                        @foreach($dailyBreakdown as $day)
                            @php
                                if ($day['status'] === 'present') {
                                    $barColor = 'bg-emerald-500'; 
                                    $statusBadgeClass = 'bg-emerald-100 text-emerald-800 border-emerald-300';
                                } elseif ($day['status'] === 'absent') {
                                    $barColor = 'bg-red-500';
                                    $statusBadgeClass = 'bg-red-100 text-red-800 border-red-300';
                                } elseif ($day['status'] === 'on_leave') {
                                    $barColor = 'bg-gray-400'; 
                                    $statusBadgeClass = 'bg-gray-100 text-gray-800 border-gray-300';
                                } elseif ($day['status'] === 'late') {
                                    $barColor = 'bg-amber-400'; 
                                    $statusBadgeClass = 'bg-amber-100 text-amber-800 border-amber-300';
                                } else {
                                    $barColor = 'bg-gray-200'; 
                                    $statusBadgeClass = 'bg-gray-100 text-gray-600 border-gray-200';
                                }

                                $statusText = $day['status'] ? ucfirst(str_replace('_', ' ', $day['status'])) : ($day['isWeekend'] ? 'Weekend' : 'No data');
                                if (!empty($day['missing_checkout'])) {
                                    $barColor = 'bg-amber-500/90';
                                }

                                $tooltip = $day['date']->format('M j') . ' — ' . $statusText;
                                if ($day['status']) {
                                    $tooltip .= '&#10;Shift: ' . ($day['shift_name'] ?? 'Standard') . ' (' . $day['shift_hours'] . ' hrs target)';
                                    if (empty($day['missing_checkout'])) {
                                        $tooltip .= '&#10;Worked: ' . $day['worked_hours'] . ' hrs (' . $day['fill_percentage'] . '% completed)';
                                    }
                                }
                                if ($day['check_in']) {
                                    $tooltip .= '&#10;In: ' . \Carbon\Carbon::parse($day['check_in'])->format('h:i A');
                                    if ($day['check_out']) {
                                        $tooltip .= '&#10;Out: ' . \Carbon\Carbon::parse($day['check_out'])->format('h:i A');
                                    } else {
                                        $tooltip .= '&#10;Out: Missing Check-out';
                                    }
                                }

                                $dayDataJson = e(json_encode([
                                    'date' => $day['date']->format('D, M j, Y'),
                                    'status' => $statusText,
                                    'shift' => ($day['shift_name'] ?? 'Standard') . ' (' . $day['shift_hours'] . ' hrs target)',
                                    'worked' => empty($day['missing_checkout']) ? ($day['worked_hours'] . ' hrs (' . $day['fill_percentage'] . '% completed)') : 'Missing Check-out',
                                    'check_in' => $day['check_in'] ? \Carbon\Carbon::parse($day['check_in'])->format('h:i A') : 'N/A',
                                    'check_out' => $day['check_out'] ? \Carbon\Carbon::parse($day['check_out'])->format('h:i A') : ($day['check_in'] ? 'Missing Check-out' : 'N/A'),
                                    'statusClass' => $statusBadgeClass,
                                ]));
                            @endphp
                            
                            <div class="flex flex-col items-center flex-1 h-full gap-1 min-w-[16px] cursor-pointer"
                                 @click="selectedDay = (selectedDay && selectedDay.date === '{{ $day['date']->format('D, M j, Y') }}') ? null : JSON.parse('{{ $dayDataJson }}')"
                                 @mouseenter="if (!('ontouchstart' in window)) { selectedDay = JSON.parse('{{ $dayDataJson }}') }">
                                {{-- Bar Track Container --}}
                                <div class="w-full h-full rounded-md bg-gray-100 flex flex-col justify-end overflow-hidden"
                                     title="{!! $tooltip !!}">
                                    <div class="w-full rounded-md {{ $barColor }} transition-all duration-500 hover:opacity-90 hover:scale-105"
                                         style="height: {{ $day['fill_percentage'] > 0 ? $day['fill_percentage'] . '%' : ($day['status'] === 'absent' ? '100%' : '0%') }};"></div>
                                </div>
                                <div class="flex flex-col items-center text-center leading-tight mt-1 h-8">
                                    <span class="text-xs text-gray-700 font-bold">{{ $day['date']->format('j') }}</span>
                                    <span class="text-[10px] text-gray-400 italic">{{ $day['date']->format('D') }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Active Day Mobile & Click Popup Card -->
                <div x-show="selectedDay" x-cloak x-transition
                     class="mt-3 p-3.5 rounded-xl border border-slate-700 bg-slate-900 text-white shadow-xl text-xs flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-2">
                        <span class="font-bold text-sm text-indigo-300" x-text="selectedDay?.date"></span>
                        <span class="px-2 py-0.5 rounded-md font-bold text-[11px] uppercase tracking-wide border"
                              :class="selectedDay?.statusClass" x-text="selectedDay?.status"></span>
                    </div>
                    <div class="flex items-center gap-4 flex-wrap text-gray-300">
                        <div>Shift: <strong class="text-white" x-text="selectedDay?.shift"></strong></div>
                        <div>Worked: <strong class="text-white" x-text="selectedDay?.worked"></strong></div>
                        <div>Check-in: <strong class="text-emerald-400" x-text="selectedDay?.check_in"></strong></div>
                        <div>Check-out: <strong class="text-amber-400" x-text="selectedDay?.check_out"></strong></div>
                    </div>
                    <button type="button" @click="selectedDay = null" class="text-gray-400 hover:text-white p-1 ml-auto" title="Close">
                        ✕
                    </button>
                </div>

                <!-- Legend -->
                <div class="mt-4 flex flex-wrap items-center justify-center gap-x-6 gap-y-3 border-t border-gray-100 pt-4">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-sm bg-emerald-500"></div>
                        <span class="text-xs uppercase font-bold tracking-wider text-gray-600">Present ({{ $presentCount }})</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-sm bg-amber-400"></div>
                        <span class="text-xs uppercase font-bold tracking-wider text-gray-600">Late ({{ $lateCount }})</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-sm bg-red-500"></div>
                        <span class="text-xs uppercase font-bold tracking-wider text-gray-600">Absent ({{ $absentCount }})</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-sm bg-gray-400"></div>
                        <span class="text-xs uppercase font-bold tracking-wider text-gray-600">Leave ({{ $onLeaveCount }})</span>
                    </div>
                </div>
            </div>
        </x-portal.card>
    </div>

    {{-- 3. PERFORMANCE & RANK CARD (Commented out per user request) --}}
    {{--
    <div class="mb-8">
        <x-portal.card class="bg-gradient-to-br from-white via-purple-50/20 to-indigo-50/40 border border-purple-100 shadow-sm relative overflow-hidden">
            @if($isEmployeeOfTheMonth)
                <div class="absolute -right-6 -top-6 w-32 h-32 bg-amber-400/20 rounded-full blur-2xl pointer-events-none"></div>
            @endif

            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="flex items-center gap-4">
                    <div class="relative shrink-0">
                        @if($isEmployeeOfTheMonth)
                            <div class="w-16 h-16 rounded-2xl bg-amber-500 text-white flex items-center justify-center text-3xl shadow-md border-2 border-amber-300">
                                🏆
                            </div>
                        @elseif($rankPosition)
                            <div class="w-16 h-16 rounded-2xl bg-navy text-white flex flex-col items-center justify-center shadow-md">
                                <span class="text-xs font-semibold text-gray-300 uppercase">Rank</span>
                                <span class="text-xl font-black">#{{ $rankPosition }}</span>
                            </div>
                        @else
                            <div class="w-16 h-16 rounded-2xl bg-gray-200 text-gray-600 flex flex-col items-center justify-center shadow-xs border border-gray-300">
                                <span class="text-[10px] font-bold text-gray-400 uppercase">Rank</span>
                                <span class="text-lg font-bold text-gray-500">—</span>
                            </div>
                        @endif
                    </div>

                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <h3 class="text-lg font-bold text-gray-900">My Monthly Performance</h3>
                            @if($isEmployeeOfTheMonth)
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-black bg-amber-500 text-white shadow-xs">
                                    🏆 Employee of the Month
                                </span>
                            @elseif($rankPosition)
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-purple-100 text-purple-900">
                                    Ranked #{{ $rankPosition }} of {{ $totalRankedCount }} Employees
                                </span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-gray-100 text-gray-600 border border-gray-200">
                                    Unranked (No activity yet)
                                </span>
                            @endif
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Calculated for {{ $displayMonth }} using tasks, client feedback, and attendance.</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 flex-1 max-w-xl">
                    <div class="bg-white/80 p-2.5 rounded-xl border border-gray-100">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-gray-400 block">On-Time</span>
                        <div class="flex items-center justify-between mt-1">
                            <span class="text-xs font-extrabold text-emerald-700">{{ $performanceData['on_time_score'] }}%</span>
                            <span class="text-[10px] text-gray-400 font-medium">{{ $performanceData['on_time_count'] }}/{{ $performanceData['completed_count'] }}</span>
                        </div>
                    </div>

                    <div class="bg-white/80 p-2.5 rounded-xl border border-gray-100">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-gray-400 block">Completion</span>
                        <div class="flex items-center justify-between mt-1">
                            <span class="text-xs font-extrabold text-blue-700">{{ $performanceData['completion_score'] }}%</span>
                            <span class="text-[10px] text-gray-400 font-medium">{{ $performanceData['completed_count'] }}/{{ $performanceData['assigned_count'] }}</span>
                        </div>
                    </div>

                    <div class="bg-white/80 p-2.5 rounded-xl border border-gray-100">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-gray-400 block">Client Review</span>
                        <div class="flex items-center justify-between mt-1">
                            <span class="text-xs font-extrabold text-purple-700">{{ $performanceData['client_score'] }}%</span>
                            <span class="text-[10px] text-purple-400 font-medium">{{ $performanceData['reviewed_count'] }} rev</span>
                        </div>
                    </div>

                    <div class="bg-white/80 p-2.5 rounded-xl border border-gray-100">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-gray-400 block">Attendance</span>
                        <div class="flex items-center justify-between mt-1">
                            <span class="text-xs font-extrabold text-slate-700">{{ $performanceData['attendance_score'] }}%</span>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-3 self-end lg:self-center shrink-0">
                    <div class="text-right">
                        <span class="text-xs font-bold text-gray-400 block uppercase tracking-wider">Overall Score</span>
                        <span class="text-3xl font-black text-navy">{{ $performanceData['total_score'] }} <span class="text-xs text-gray-400 font-semibold">/ 100</span></span>
                    </div>
                </div>
            </div>
        </x-portal.card>
    </div>
    --}}

    <!-- Modals -->
    <x-ui.modal wire:model="showRequestModal" maxWidth="md">
        <div class="px-6 py-5 text-left">
            <h2 class="text-xl font-bold text-gray-900 mb-6">Request Leave</h2>
            <livewire:employee.leave-request-form />
        </div>
    </x-ui.modal>

    <!-- 4. BOTTOM GRID (Payslips, Leaves, Activity) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        
        <!-- Recent Payslips -->
        <x-portal.card variant="feature" class="flex flex-col">
            <h3 class="text-xs font-bold tracking-widest uppercase text-portal-tint/80 mb-4">RECENT PAYSLIPS</h3>
            
            @if($recentPayslips->isNotEmpty())
                <div class="flex-1 flex flex-col gap-3">
                    @foreach($recentPayslips as $payslip)
                        <div class="bg-white/10 rounded-xl p-4 flex items-center justify-between">
                            <div>
                                <p class="text-sm font-semibold text-white">
                                    {{ \Carbon\Carbon::parse($payslip->payrollRun->period_start)->format('F Y') }} Payslip
                                </p>
                                <p class="text-xs text-portal-tint font-medium mt-0.5">
                                    Period: {{ \Carbon\Carbon::parse($payslip->payrollRun->period_start)->format('M j') }} - {{ \Carbon\Carbon::parse($payslip->payrollRun->period_end)->format('M j, Y') }}
                                </p>
                            </div>
                            <a href="{{ route('payroll.payslip.show', $payslip->id) }}" target="_blank" class="shrink-0 p-2.5 rounded-lg bg-white/10 hover:bg-white/20 text-white transition-colors border border-white/10" title="View & Print Payslip">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </a>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="flex-1 flex flex-col items-center justify-center text-center">
                    <p class="text-sm text-portal-light">No payslips available yet.</p>
                </div>
            @endif
        </x-portal.card>

        <!-- Leave Requests -->
        <x-portal.card class="group flex flex-col">
            <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 rounded-full bg-amber-50 opacity-50 group-hover:scale-110 transition-transform"></div>
            
            <div class="relative z-10 flex-1 flex flex-col h-full">
                <h3 class="text-xs font-bold tracking-widest uppercase text-gray-400 mb-4">LEAVE REQUESTS</h3>
                
                <div class="flex-1 flex flex-col justify-center items-center text-center py-4">
                    <div class="w-16 h-16 rounded-2xl flex items-center justify-center mb-3 {{ $pendingLeaveCount > 0 ? 'bg-amber-100 text-amber-600' : 'bg-gray-100 text-gray-400' }}">
                        <span class="text-2xl font-bold">{{ $pendingLeaveCount }}</span>
                    </div>
                    <p class="text-sm font-semibold text-gray-600">Pending requests</p>
                </div>
                
                <div class="mt-auto">
                    <x-portal.button variant="primary" wire:click="$set('showRequestModal', true)" class="w-full justify-center">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Request Leave
                    </x-portal.button>
                </div>
            </div>
        </x-portal.card>

        <!-- Recent Activity (takes 1 col, adjusts layout if more room) -->
        <x-portal.card class="flex flex-col lg:col-span-1 md:col-span-2">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-bold text-gray-900 text-base">My Recent Activity</h2>
                <a href="{{ route('employee.attendance') }}" class="text-xs font-semibold text-portal hover:text-portal-dark">View all</a>
            </div>
            <div class="space-y-3 overflow-y-auto max-h-64 custom-scrollbar pr-2">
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
                    <div class="flex items-center gap-3 p-2 rounded-xl hover:bg-gray-50 transition-colors">
                        <div class="shrink-0 w-8 h-8 rounded-lg flex items-center justify-center {{ $iconData['bg'] }} {{ $iconData['color'] }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">{!! $iconData['svg'] !!}</svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-bold text-gray-700 truncate">{{ $activity->description ?? 'Unknown activity' }}</p>
                            <p class="text-[10px] text-gray-400 mt-0.5 font-medium truncate">{{ $activity->timestamp ?? 'Just now' }}</p>
                        </div>
                    </div>
                @empty
                    <div class="py-6 text-center flex flex-col justify-center h-full">
                        <p class="text-sm font-medium text-gray-400">No recent activity</p>
                    </div>
                @endforelse
            </div>
        </x-portal.card>
    </div>
</div>
