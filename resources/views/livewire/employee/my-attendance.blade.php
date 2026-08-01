<div>
    <!-- HEADER ROW -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">My Attendance</h1>
            <p class="text-sm text-gray-500 mt-2 font-medium">Track your daily clock-ins and attendance history.</p>
        </div>
        <div class="flex items-center gap-3">
            <select wire:model.live="selectedMonth" class="rounded-xl border-gray-200 text-sm focus:ring-portal focus:border-portal shadow-sm bg-white/80 backdrop-blur-xl">
                @foreach($availablePeriods as $period)
                    <option value="{{ $period['value'] }}">{{ $period['label'] }}</option>
                @endforeach
            </select>
            <x-portal.button variant="primary" wire:click="openRequestModal">
                <svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                New Request
            </x-portal.button>
        </div>
    </div>

    @if (session()->has('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-2xl relative text-sm mb-6 shadow-sm flex items-center justify-between">
            <span>{{ session('success') }}</span>
        </div>
    @endif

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

    <!-- ATTENDANCE REQUESTS TABLE -->
    <x-portal.card class="!p-0 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100/50 flex items-center justify-between">
            <h3 class="text-lg font-bold text-gray-900">My Attendance Requests</h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="text-xs text-gray-500 bg-gray-50/50 uppercase">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Date of Concern</th>
                        <th class="px-6 py-4 font-semibold">Requested Times</th>
                        <th class="px-6 py-4 font-semibold">Reason</th>
                        <th class="px-6 py-4 font-semibold">Submitted</th>
                        <th class="px-6 py-4 font-semibold text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100/50">
                    @forelse($attendanceRequests as $request)
                        <tr class="hover:bg-gray-50/30 transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-semibold text-gray-900">{{ $request->date->format('D, M j, Y') }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2 font-mono text-xs">
                                    @if($request->requested_check_in)
                                        <span class="bg-emerald-50 text-emerald-700 px-2 py-0.5 rounded border border-emerald-200">
                                            In: <strong>{{ $request->requested_check_in }}</strong>
                                        </span>
                                    @endif
                                    @if($request->requested_check_out)
                                        <span class="bg-blue-50 text-blue-700 px-2 py-0.5 rounded border border-blue-200">
                                            Out: <strong>{{ $request->requested_check_out }}</strong>
                                        </span>
                                    @endif
                                    @if(!$request->requested_check_in && !$request->requested_check_out)
                                        <span class="text-gray-400 font-sans italic">Correction Request</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-600 whitespace-normal min-w-[250px]">
                                <div class="mb-1">{{ $request->reason }}</div>
                                @if($request->status === 'rejected' && $request->review_note)
                                    <div class="text-xs text-rose-600 bg-rose-50 p-2 rounded mt-2 border border-rose-100">
                                        <strong>HR Note:</strong> {{ $request->review_note }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-gray-500 text-xs">
                                {{ $request->created_at->format('M j, Y g:i A') }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                @if($request->status === 'approved')
                                    <x-ui.badge color="green">Approved & Synced</x-ui.badge>
                                @elseif($request->status === 'rejected')
                                    <x-ui.badge color="red">Rejected</x-ui.badge>
                                @else
                                    <x-ui.badge color="amber">Pending HR</x-ui.badge>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-sm text-gray-500 font-medium">
                                <div class="flex flex-col items-center justify-center text-gray-400">
                                    <svg class="w-12 h-12 mb-3 text-gray-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                    No attendance requests found.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-portal.card>

    <!-- New Request Modal -->
    <x-ui.modal wire:model="showRequestModal" maxWidth="md">
        <div class="px-6 py-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold text-gray-900">Attendance Request</h2>
            </div>
            
            <form wire:submit="submitRequest" class="space-y-4">
                
                <!-- Date of Concern -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1.5">Date of Concern <span class="text-red-500">*</span></label>
                    <input 
                        type="date" 
                        wire:model.live="requestDate" 
                        max="{{ now()->format('Y-m-d') }}" 
                        class="w-full rounded-xl border-gray-200 text-sm focus:ring-portal focus:border-portal shadow-sm font-medium text-gray-900" 
                        required
                    >
                    @error('requestDate') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Shift / WiFi Check-in Status Alert -->
                @if($isCheckoutDisabled)
                    <div class="p-3 bg-amber-50 rounded-xl border border-amber-200 text-amber-900 text-xs flex items-start gap-2.5">
                        <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                        </svg>
                        <div>
                            <p class="font-bold text-amber-950">Active Shift Ongoing (Checked in at {{ $existingCheckInTime }})</p>
                            <p class="mt-0.5 leading-relaxed">
                                Check-out request is locked while your shift is active today. It will unlock automatically once your shift ends or when selecting a past date if you forgot to check out.
                            </p>
                        </div>
                    </div>
                @endif

                <!-- Requested Check-in and Check-out Fields -->
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1">Check-in Time</label>
                        <input 
                            type="time" 
                            wire:model="requestedCheckIn" 
                            class="w-full rounded-xl border-gray-200 text-sm focus:ring-portal focus:border-portal shadow-sm font-mono"
                        >
                        @error('requestedCheckIn') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1 flex items-center justify-between">
                            <span>Check-out Time</span>
                            @if($isCheckoutDisabled)
                                <span class="text-[10px] text-amber-600 font-semibold uppercase">Locked</span>
                            @endif
                        </label>
                        <input 
                            type="time" 
                            wire:model="requestedCheckOut" 
                            {{ $isCheckoutDisabled ? 'disabled' : '' }}
                            class="w-full rounded-xl border-gray-200 text-sm focus:ring-portal focus:border-portal shadow-sm font-mono {{ $isCheckoutDisabled ? 'bg-gray-100 text-gray-400 cursor-not-allowed border-gray-200' : '' }}"
                        >
                        @error('requestedCheckOut') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Reason & Explanation -->
                <div x-data="{ chars: 0 }">
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1.5">Reason & Explanation <span class="text-red-500">*</span></label>
                    <textarea 
                        wire:model="requestReason" 
                        x-on:input="chars = $event.target.value.length" 
                        rows="3" 
                        class="w-full rounded-xl border-gray-200 text-sm focus:ring-portal focus:border-portal shadow-sm resize-none" 
                        placeholder="Explain why this adjustment is requested..." 
                        required
                    ></textarea>
                    <div class="mt-1 flex justify-between items-center text-xs">
                        <span class="text-gray-400 text-[11px]">Maximum 300 characters.</span>
                        <span :class="chars > 300 ? 'text-red-500 font-bold' : 'text-gray-400'" x-text="chars + ' / 300'"></span>
                    </div>
                    @error('requestReason') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <x-portal.button type="button" variant="secondary" wire:click="$set('showRequestModal', false)">
                        Cancel
                    </x-portal.button>
                    <x-portal.button type="submit" variant="primary">
                        Submit Request
                    </x-portal.button>
                </div>
            </form>
        </div>
    </x-ui.modal>
</div>
