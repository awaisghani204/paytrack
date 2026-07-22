<div>
    {{-- ===== 1. TOP STAT CARDS ROW ===== --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-6">
        {{-- Overall Presence --}}
        <x-ui.card class="flex items-start justify-between">
            <div>
                <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Overall Presence</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $overallPresence }}%</p>
            </div>
            <div class="flex-shrink-0 w-10 h-10 rounded-full bg-green-50 flex items-center justify-center">
                <svg class="w-5 h-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" />
                </svg>
            </div>
        </x-ui.card>

        {{-- Late Arrivals --}}
        <x-ui.card class="flex items-start justify-between">
            <div>
                <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Late Arrivals</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $lateArrivals }}</p>
            </div>
            <div class="flex-shrink-0 w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center">
                <svg class="w-5 h-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </x-ui.card>

        {{-- Unplanned Absence --}}
        <x-ui.card class="flex items-start justify-between">
            <div>
                <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Unplanned Absence</p>
                <p class="text-2xl font-bold text-red-600 mt-1">{{ str_pad($unplannedAbsences, 2, '0', STR_PAD_LEFT) }}</p>
            </div>
            <div class="flex-shrink-0 w-10 h-10 rounded-full bg-red-50 flex items-center justify-center">
                <svg class="w-5 h-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M22 10.5h-6m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z" />
                </svg>
            </div>
        </x-ui.card>

        {{-- Avg Work Hours --}}
        <x-ui.card class="flex items-start justify-between">
            <div>
                <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Avg. Work Hours</p>
                @if($avgWorkHours !== null)
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ $avgWorkHours }}h</p>
                @else
                    <p class="text-2xl font-bold text-gray-900 mt-1">&mdash;</p>
                    <p class="text-xs text-gray-400 mt-0.5">No clock-in data recorded yet.</p>
                @endif
            </div>
            <div class="flex-shrink-0 w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center">
                <svg class="w-5 h-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </x-ui.card>
    </div>

    {{-- ===== 2. TOOLBAR ROW ===== --}}
    <div class="flex items-center justify-between mb-4">
        <div class="flex items-center gap-3">
            {{-- Search --}}
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text" wire:model.live.debounce.300ms="search"
                       placeholder="Search employee..."
                       class="pl-10 block w-full rounded-full border-gray-300 shadow-sm focus:border-navy focus:ring-navy sm:text-sm h-[38px] transition-colors">
            </div>

            {{-- Department Filter --}}
            <div x-data="{ open: false }" @click.outside="open = false" class="relative">
                <button @click="open = !open" type="button"
                        class="inline-flex items-center justify-center rounded-full border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 h-[38px] transition-colors">
                    <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    Filter
                </button>

                <div x-show="open" style="display: none;"
                     x-transition
                     class="absolute left-0 z-50 mt-2 w-56 origin-top-left rounded-xl bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none p-3">
                    <label class="block text-xs font-medium text-gray-700 mb-1">Department</label>
                    <select wire:model.live="departmentFilter"
                            class="mt-1 block w-full rounded-md border-gray-300 text-sm focus:border-navy focus:ring-navy">
                        <option value="">All Departments</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Month Selector (inline) --}}
            <div class="relative inline-flex items-center gap-1.5 rounded-full border border-gray-300 bg-white px-4 py-2 shadow-sm h-[38px]">
                <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                </svg>
                <select wire:model.live="selectedMonth"
                        class="border-none bg-transparent text-sm font-medium text-gray-700 focus:ring-0 cursor-pointer py-0 pl-0 pr-6">
                    @foreach($availablePeriods as $period)
                        <option value="{{ $period['value'] }}">{{ $period['label'] }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Export Button --}}
        <x-ui.button variant="secondary" wire:click="exportSummary"
                     wire:loading.attr="disabled" wire:target="exportSummary"
                     class="!rounded-full !w-auto transition-colors px-5">
            <svg wire:loading.remove wire:target="exportSummary" class="w-4 h-4 -ml-1" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
            </svg>
            <svg wire:loading wire:target="exportSummary" class="animate-spin w-4 h-4 -ml-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Export Summary
        </x-ui.button>
    </div>

    {{-- ===== 3. ATTENDANCE TABLE CARD ===== --}}
    <x-ui.card class="overflow-hidden p-0 border-0 shadow-sm ring-1 ring-black/5 rounded-xl mb-6">
        @if($employees->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Employee</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Days</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Present</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Absent</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Late</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($employees as $employee)
                            @php $stats = $this->computeStats($employee, $totalWorkingDays); @endphp
                            <tr>
                                {{-- Employee --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <x-ui.avatar :name="$employee->full_name" :src="$employee->profile_photo_url" class="h-10 w-10" />
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-semibold text-gray-900">{{ $employee->full_name }}</div>
                                            <div class="text-xs text-gray-500">{{ $employee->designation?->title ?? $employee->department->name }}</div>
                                        </div>
                                    </div>
                                </td>

                                {{-- Total Days --}}
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    {{ $totalWorkingDays }}
                                </td>

                                {{-- Present --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-1.5 text-sm text-gray-700">
                                        <span class="w-2 h-2 rounded-full bg-green-500 flex-shrink-0"></span>
                                        {{ str_pad($stats['present'], 2, '0', STR_PAD_LEFT) }}
                                    </div>
                                </td>

                                {{-- Absent --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-1.5 text-sm text-gray-700">
                                        <span class="w-2 h-2 rounded-full bg-red-500 flex-shrink-0"></span>
                                        {{ str_pad($stats['absent'], 2, '0', STR_PAD_LEFT) }}
                                    </div>
                                </td>

                                {{-- Late --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-1.5 text-sm text-gray-700">
                                        <span class="w-2 h-2 rounded-full bg-amber-500 flex-shrink-0"></span>
                                        {{ str_pad($stats['late'], 2, '0', STR_PAD_LEFT) }}
                                    </div>
                                </td>

                                {{-- Status --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <x-ui.badge :color="$stats['statusColor']">{{ $stats['statusLabel'] }}</x-ui.badge>
                                </td>

                                {{-- Actions --}}
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <button type="button"
                                            wire:click="viewEmployeeDetail({{ $employee->id }})"
                                            class="text-gray-400 hover:text-navy transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-navy rounded cursor-pointer"
                                            aria-label="View {{ $employee->full_name }}'s attendance detail"
                                            title="View attendance detail">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination Footer --}}
            <div class="px-6 py-4 bg-white border-t border-gray-200 flex items-center justify-between">
                <p class="text-sm text-gray-500">
                    Showing {{ $employees->firstItem() ?? 0 }}-{{ $employees->lastItem() ?? 0 }} of {{ $employees->total() }} employees
                </p>
                <div>
                    {{ $employees->links(data: ['scrollTo' => false]) }}
                </div>
            </div>
        @else
            <div class="py-12 text-center text-sm text-gray-500 bg-white">
                No attendance records found for this period.
            </div>
        @endif
    </x-ui.card>

    {{-- ===== 4. BOTTOM ROW — Chart + CTA ===== --}}
    <div class="grid grid-cols-1 lg:grid-cols-[60%_40%] gap-5 mt-6 mb-8">
        {{-- Weekly Attendance Trend (CSS bar chart) --}}
        <x-ui.card>
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-base font-semibold text-gray-900">Weekly Attendance Trend</h3>
                <div class="flex items-center gap-4 text-xs text-gray-500">
                    <span class="flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-navy"></span>
                        Present
                    </span>
                    <span class="flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-red-300"></span>
                        Absent
                    </span>
                </div>
            </div>

            @php
                $maxPresent = collect($weeklyTrend)->max('present') ?: 1;
            @endphp

            <div class="w-full overflow-x-auto custom-scrollbar">
                <div class="flex items-end justify-between gap-3 h-40 min-w-[500px] pb-2" aria-hidden="true">
                    @foreach($weeklyTrend as $day)
                        <div class="flex-1 flex flex-col items-center gap-1.5 h-full justify-end min-w-[40px]">
                            @if($day['hasData'] && ($day['present'] > 0 || $day['absent'] > 0))
                                {{-- Present bar --}}
                                <div class="w-full max-w-[40px] bg-navy rounded-t transition-all duration-300"
                                     style="height: {{ max(4, ($day['present'] / $maxPresent) * 100) }}%"
                                     title="{{ $day['day'] }}: {{ $day['present'] }} present"></div>
                            @else
                                {{-- No data / weekend placeholder --}}
                                <div class="w-full max-w-[40px] bg-gray-100 rounded-t"
                                     style="height: 4%"
                                     title="{{ $day['day'] }}: No data"></div>
                            @endif
                            <span class="text-xs text-gray-500 whitespace-nowrap">{{ $day['day'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Accessible text summary (visually hidden) --}}
            <div class="sr-only">
                <table>
                    <caption>Weekly attendance trend for {{ \Carbon\Carbon::createFromFormat('Y-m', $selectedMonth)->format('F Y') }}</caption>
                    <thead><tr><th>Day</th><th>Present</th><th>Absent</th></tr></thead>
                    <tbody>
                        @foreach($weeklyTrend as $day)
                            <tr><td>{{ $day['day'] }}</td><td>{{ $day['present'] }}</td><td>{{ $day['absent'] }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-ui.card>

        {{-- Automate Daily Tracking CTA --}}
        <div class="bg-navy text-white rounded-xl p-6 flex flex-col justify-between shadow-sm">
            <div>
                <h3 class="text-lg font-bold text-white">Automate Daily Tracking</h3>
                <p class="text-sm text-blue-100 mt-2">Connect biometric devices to automatically sync attendance logs directly with PayTrack payroll.</p>
            </div>
            {{-- TODO: This is a placeholder for a future hardware integration feature.
                 The "Setup Integration" button links to a stub route for now. --}}
            <div class="mt-6">
                <button type="button"
                        class="inline-flex items-center gap-2 bg-green-500 hover:bg-green-600 text-white rounded-full px-5 py-2.5 text-sm font-medium transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-600">
                    Setup Integration
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- ===== 5. SLIDE-OVER PANEL — Employee Attendance Detail ===== --}}
    <div x-data="{ open: false }"
         x-on:open-employee-detail.window="open = true"
         x-on:keydown.escape.window="if(open) { open = false; $wire.closeDetail(); }"
         class="relative z-50">

        {{-- Backdrop --}}
        <div x-show="open"
             x-transition:enter="transition-opacity ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="open = false; $wire.closeDetail()"
             class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm"
             style="display: none;"></div>

        {{-- Modal Container --}}
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 pointer-events-none" x-show="open" style="display: none;">
            {{-- Panel --}}
            <div x-show="open"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95 translate-y-4 sm:translate-y-0"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                 x-transition:leave-end="opacity-0 scale-95 translate-y-4 sm:translate-y-0"
                 @click.away="open = false; $wire.closeDetail()"
                 class="relative w-full max-w-5xl bg-white rounded-2xl shadow-2xl overflow-hidden flex flex-col max-h-[95vh] sm:max-h-[90vh] pointer-events-auto"
                 style="display: none;">

            @if($employeeDetail)
                @php
                    $det = $employeeDetail;
                    $emp = $det['employee'];
                    $st  = $det['stats'];
                    $twd = $det['totalWorkingDays'];
                @endphp

                {{-- Gradient Header --}}
                <div class="bg-gradient-to-r from-navy to-indigo-800 text-white px-6 py-5 relative overflow-hidden shrink-0">
                    {{-- Decorative circles --}}
                    <div class="absolute -top-6 -right-6 w-24 h-24 rounded-full bg-white/5"></div>
                    <div class="absolute -bottom-4 -right-10 w-20 h-20 rounded-full bg-white/5"></div>

                    <div class="flex items-start justify-between relative z-10">
                        <div class="flex items-center gap-4">
                            <x-ui.avatar :name="$emp->full_name" :src="$emp->profile_photo_url" size="lg" />
                            <div>
                                <h2 class="text-lg font-bold">{{ $emp->full_name }}</h2>
                                <p class="text-sm text-blue-200 mt-0.5">
                                    {{ $emp->designation?->title ?? $emp->department->name }}
                                    &middot;
                                    {{ $emp->employee_code }}
                                </p>
                            </div>
                        </div>
                        <button @click="open = false; $wire.closeDetail()"
                                class="p-1.5 rounded-full hover:bg-white/10 transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-white"
                                aria-label="Close panel">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    {{-- Period label --}}
                    <div class="mt-3 inline-flex items-center gap-1.5 bg-white/10 rounded-full px-3 py-1 text-xs font-medium text-blue-100">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                        </svg>
                        {{ \Carbon\Carbon::createFromFormat('Y-m', $selectedMonth)->format('F Y') }}
                    </div>
                </div>

                {{-- Scrollable body --}}
                <div class="flex-1 overflow-y-auto px-6 py-5 space-y-5">

                    {{-- Mini stat cards (4-column grid for wide modal) --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="bg-green-50 rounded-xl p-4 border border-green-100">
                            <p class="text-xs font-medium text-green-600 uppercase tracking-wider">Attendance Rate</p>
                            <div class="flex items-end gap-2 mt-1">
                                <span class="text-2xl font-bold text-green-700">{{ $st['attendanceRate'] }}%</span>
                                <x-ui.badge :color="$st['statusColor']" class="mb-0.5">{{ $st['statusLabel'] }}</x-ui.badge>
                            </div>
                        </div>
                        <div class="bg-blue-50 rounded-xl p-4 border border-blue-100">
                            <p class="text-xs font-medium text-blue-600 uppercase tracking-wider">Present</p>
                            <span class="text-2xl font-bold text-blue-700">{{ $st['presentCount'] }}</span>
                            <span class="text-xs text-blue-400 ml-1">/ {{ $twd }}</span>
                        </div>
                        <div class="bg-red-50 rounded-xl p-4 border border-red-100">
                            <p class="text-xs font-medium text-red-600 uppercase tracking-wider">Absent</p>
                            <span class="text-2xl font-bold text-red-600">{{ str_pad($st['absentCount'], 2, '0', STR_PAD_LEFT) }}</span>
                            @if($st['onLeaveCount'] > 0)
                                <p class="text-xs text-red-400 mt-0.5">{{ $st['onLeaveCount'] }} on leave</p>
                            @endif
                        </div>
                        <div class="bg-amber-50 rounded-xl p-4 border border-amber-100">
                            <p class="text-xs font-medium text-amber-600 uppercase tracking-wider">Late Arrivals</p>
                            <span class="text-2xl font-bold text-amber-700">{{ str_pad($st['lateCount'], 2, '0', STR_PAD_LEFT) }}</span>
                        </div>
                    </div>

                    {{-- Daily Breakdown --}}
                    <div>
                        <h3 class="text-sm font-semibold text-gray-900 mb-3 flex items-center gap-2">
                            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                            </svg>
                            Daily Breakdown
                        </h3>

                        <div class="rounded-xl border border-gray-200 overflow-hidden">
                            <div class="max-h-80 overflow-y-auto">
                                @forelse($det['dailyBreakdown'] as $index => $entry)
                                    <div class="flex items-center justify-between px-4 py-2.5 {{ $entry['isToday'] ? 'bg-blue-50 border-l-2 border-l-blue-500' : ($index % 2 === 0 ? 'bg-white' : 'bg-gray-50/50') }}">
                                        <div class="flex items-center gap-3">
                                            <div class="text-center w-10">
                                                <div class="text-base font-bold text-gray-800 leading-tight">{{ $entry['date']->format('d') }}</div>
                                                <div class="text-[10px] uppercase text-gray-400 font-medium">{{ $entry['date']->format('M') }}</div>
                                            </div>
                                            <div>
                                                <span class="text-sm text-gray-700">{{ $entry['date']->format('l') }}</span>
                                                @if($entry['isToday'])
                                                    <span class="ml-1.5 text-[10px] font-bold text-blue-600 uppercase">Today</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div>
                                            @if(is_null($entry['status']))
                                                <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-medium bg-gray-100 text-gray-500">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                                                    Not Marked
                                                </span>
                                            @else
                                                @php
                                                    $statusStyles = [
                                                        'present'  => 'bg-green-100 text-green-700',
                                                        'absent'   => 'bg-red-100 text-red-700',
                                                        'late'     => 'bg-amber-100 text-amber-700',
                                                        'on_leave' => 'bg-blue-100 text-blue-700',
                                                    ];
                                                    $dotColors = [
                                                        'present'  => 'bg-green-500',
                                                        'absent'   => 'bg-red-500',
                                                        'late'     => 'bg-amber-500',
                                                        'on_leave' => 'bg-blue-500',
                                                    ];
                                                @endphp
                                                <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-medium {{ $statusStyles[$entry['status']] ?? 'bg-gray-100 text-gray-600' }}">
                                                    <span class="w-1.5 h-1.5 rounded-full {{ $dotColors[$entry['status']] ?? 'bg-gray-400' }}"></span>
                                                    {{ ucfirst(str_replace('_', ' ', $entry['status'])) }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                @empty
                                    <div class="px-4 py-8 text-center text-sm text-gray-400">
                                        No working days found for this period.
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    {{-- Legend --}}
                    <div class="flex flex-wrap items-center gap-3 pt-2 text-xs text-gray-500">
                        <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-green-500"></span> Present</span>
                        <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-red-500"></span> Absent</span>
                        <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-amber-500"></span> Late</span>
                        <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-blue-400"></span> On Leave</span>
                        <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-gray-300"></span> Not Marked</span>
                    </div>

                </div>

                {{-- Footer --}}
                <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 shrink-0 flex items-center justify-between">
                    <p class="text-xs text-gray-400">Read-only view &middot; Mark attendance on the Daily Attendance page</p>
                    <a href="{{ route('attendance.employee-detail', $emp->id) }}"
                       class="text-xs font-medium text-navy hover:text-navy-dark transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-navy rounded">
                        Open full page &rarr;
                    </a>
                </div>
            @else
                {{-- Loading state --}}
                <div class="flex-1 flex items-center justify-center">
                    <div class="text-center">
                        <svg class="animate-spin h-8 w-8 text-navy mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <p class="text-sm text-gray-500 mt-3">Loading attendance detail...</p>
                    </div>
                </div>
            @endif
        </div>
        </div>
    </div>
</div>
