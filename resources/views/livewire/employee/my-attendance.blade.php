<div>
    <div class="px-4 sm:px-6 lg:px-8 py-8 w-full max-w-9xl mx-auto">
        <!-- HEADER ROW -->
        <div class="flex justify-end mb-8">
            <div class="flex items-center gap-3">
                <select wire:model.live="selectedMonth" class="rounded-xl border-gray-200 text-sm focus:ring-portal focus:border-portal shadow-sm bg-white/80 backdrop-blur-xl">
                    @foreach($availablePeriods as $period)
                        <option value="{{ $period['value'] }}">{{ $period['label'] }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- STAT CARDS -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <!-- Rate Card -->
            <x-portal.card>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-xs font-bold tracking-widest uppercase text-gray-400">Attendance Rate</h3>
                    <x-ui.badge :color="$statusColor">{{ $statusLabel }}</x-ui.badge>
                </div>
                <div class="flex items-end gap-2">
                    <p class="text-3xl font-extrabold text-gray-900">{{ $attendanceRate }}%</p>
                </div>
            </x-portal.card>

            <!-- Present Card -->
            <x-portal.card>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-xs font-bold tracking-widest uppercase text-gray-400">Present</h3>
                </div>
                <div class="flex items-end gap-2">
                    <p class="text-3xl font-extrabold text-emerald-500">{{ $presentCount }}</p>
                    <p class="text-sm font-medium text-gray-500 mb-1">days</p>
                </div>
            </x-portal.card>

            <!-- Absent Card -->
            <x-portal.card>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-xs font-bold tracking-widest uppercase text-gray-400">Absent</h3>
                </div>
                <div class="flex items-end gap-2">
                    <p class="text-3xl font-extrabold text-rose-500">{{ $absentCount }}</p>
                    <p class="text-sm font-medium text-gray-500 mb-1">days</p>
                </div>
                @if($onLeaveCount > 0)
                    <p class="text-xs font-medium text-amber-500 mt-2">+ {{ $onLeaveCount }} days on leave</p>
                @endif
            </x-portal.card>

            <!-- Late Card -->
            <x-portal.card>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-xs font-bold tracking-widest uppercase text-gray-400">Late</h3>
                </div>
                <div class="flex items-end gap-2">
                    <p class="text-3xl font-extrabold text-gray-700">{{ $lateCount }}</p>
                    <p class="text-sm font-medium text-gray-500 mb-1">days</p>
                </div>
            </x-portal.card>
        </div>

        <!-- BREAKDOWN TABLE -->
        <x-portal.card class="!p-0 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100/50">
                <h3 class="text-lg font-bold text-gray-900">Day-by-Day Breakdown</h3>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm whitespace-nowrap">
                    <thead class="text-xs text-gray-500 bg-gray-50/50 uppercase">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Date</th>
                            <th class="px-6 py-4 font-semibold">Check In</th>
                            <th class="px-6 py-4 font-semibold">Check Out</th>
                            <th class="px-6 py-4 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100/50">
                        @foreach($dailyBreakdown as $day)
                            <tr class="hover:bg-gray-50/30 transition-colors {{ $day['isToday'] ? 'bg-portal-tint/30' : '' }}">
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900">{{ $day['date']->format('D, M j, Y') }}</div>
                                    @if($day['isToday'])
                                        <span class="text-[10px] font-bold text-portal uppercase tracking-wider">Today</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-gray-600">
                                    @if($day['check_in'])
                                        {{ \Carbon\Carbon::parse($day['check_in'])->format('h:i A') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-gray-600">
                                    @if($day['check_out'])
                                        {{ \Carbon\Carbon::parse($day['check_out'])->format('h:i A') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @if($day['status'] === 'present')
                                        <x-ui.badge color="green">Present</x-ui.badge>
                                    @elseif($day['status'] === 'late')
                                        <x-ui.badge color="gray-outline">Late</x-ui.badge>
                                    @elseif($day['status'] === 'absent')
                                        <x-ui.badge color="red">Absent</x-ui.badge>
                                    @elseif($day['status'] === 'on_leave')
                                        <x-ui.badge color="amber">On Leave</x-ui.badge>
                                    @elseif($day['isWeekend'])
                                        <span class="text-xs font-medium text-gray-400 italic">Weekend</span>
                                    @else
                                        <span class="text-xs font-medium text-gray-400">Not Marked</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-portal.card>
    </div>
</div>
