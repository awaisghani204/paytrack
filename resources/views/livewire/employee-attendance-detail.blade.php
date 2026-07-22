<div>
    {{-- ===== BACK LINK ===== --}}
    <div class="mb-5">
        <a href="{{ route('attendance.summary') }}" wire:navigate
           class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-navy transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-navy rounded">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
            </svg>
            Back to Attendance Summary
        </a>
    </div>

    {{-- ===== HEADER ROW ===== --}}
    <div class="flex items-center justify-between mb-6">
        {{-- Left: avatar + name + meta --}}
        <div class="flex items-center gap-4">
            <x-ui.avatar :name="$employee->full_name" :src="$employee->profile_photo_url" size="lg" />
            <div>
                <h2 class="text-xl font-bold text-navy">{{ $employee->full_name }}</h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    {{ $employee->designation?->title ?? $employee->department->name }}
                    &middot;
                    {{ $employee->employee_code }}
                </p>
            </div>
        </div>

        {{-- Right: month selector --}}
        <div class="relative inline-flex items-center gap-1.5 rounded-md border border-gray-300 bg-white px-3 py-2 shadow-sm">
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

    {{-- ===== STAT CARDS ===== --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-6">
        {{-- Attendance Rate --}}
        <x-ui.card>
            <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Attendance Rate</p>
            <p class="text-2xl font-bold text-gray-900 mt-1">{{ $attendanceRate }}%</p>
            <div class="mt-2">
                <x-ui.badge :color="$statusColor">{{ $statusLabel }}</x-ui.badge>
            </div>
        </x-ui.card>

        {{-- Present --}}
        <x-ui.card>
            <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Present</p>
            <p class="text-2xl font-bold text-green-600 mt-1">{{ $presentCount }}</p>
            <p class="text-xs text-gray-400 mt-1">of {{ $totalWorkingDays }} working days</p>
        </x-ui.card>

        {{-- Absent --}}
        <x-ui.card>
            <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Absent</p>
            <p class="text-2xl font-bold text-red-600 mt-1">{{ str_pad($absentCount, 2, '0', STR_PAD_LEFT) }}</p>
            <p class="text-xs text-gray-400 mt-1">{{ $onLeaveCount }} on approved leave</p>
        </x-ui.card>

        {{-- Late Arrivals --}}
        <x-ui.card>
            <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Late Arrivals</p>
            <p class="text-2xl font-bold text-gray-900 mt-1">{{ str_pad($lateCount, 2, '0', STR_PAD_LEFT) }}</p>
        </x-ui.card>
    </div>

    {{-- ===== DAILY BREAKDOWN ===== --}}
    <x-ui.card class="p-0 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-base font-semibold text-gray-900">
                Daily Breakdown &mdash; {{ \Carbon\Carbon::createFromFormat('Y-m', $selectedMonth)->format('F Y') }}
            </h3>
            <p class="text-xs text-gray-500 mt-0.5">Read-only. To mark attendance, use the <a href="{{ route('attendance.index') }}" wire:navigate class="text-navy hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-navy rounded">Daily Attendance</a> page.</p>
        </div>

        <div class="max-h-[30rem] overflow-y-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50 sticky top-0 z-10">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Day</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @forelse($dailyBreakdown as $entry)
                        <tr class="{{ $entry['isToday'] ? 'bg-blue-50' : '' }}">
                            <td class="px-6 py-3 whitespace-nowrap text-sm text-gray-700 font-medium">
                                {{ $entry['date']->format('d M') }}
                                @if($entry['isToday'])
                                    <span class="ml-1.5 inline-flex items-center rounded-full bg-blue-100 px-2 py-0.5 text-xs font-medium text-blue-700">Today</span>
                                @endif
                            </td>
                            <td class="px-6 py-3 whitespace-nowrap text-sm text-gray-500">
                                {{ $entry['date']->format('l') }}
                            </td>
                            <td class="px-6 py-3 whitespace-nowrap">
                                @if(is_null($entry['status']))
                                    <x-ui.badge color="gray">Not Marked</x-ui.badge>
                                @else
                                    @php
                                        $statusColorMap = [
                                            'present'  => 'green',
                                            'absent'   => 'red',
                                            'late'     => 'amber',
                                            'on_leave' => 'blue',
                                        ];
                                    @endphp
                                    <x-ui.badge :color="$statusColorMap[$entry['status']] ?? 'gray'">
                                        {{ ucfirst(str_replace('_', ' ', $entry['status'])) }}
                                    </x-ui.badge>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-8 text-center text-sm text-gray-400">
                                No working days found for this period.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Legend --}}
        <div class="px-6 py-3 bg-gray-50 border-t border-gray-200 flex flex-wrap items-center gap-4 text-xs text-gray-500">
            <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-green-500"></span> Present</span>
            <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-red-500"></span> Absent</span>
            <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-amber-500"></span> Late</span>
            <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-blue-400"></span> On Leave</span>
            <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-gray-300"></span> Not Marked</span>
        </div>
    </x-ui.card>
</div>
