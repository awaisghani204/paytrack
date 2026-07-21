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
            <x-portal.button variant="primary" wire:click="$set('showRequestModal', true)">
                <svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                New Request
            </x-portal.button>
        </div>
    </div>

    @if (session()->has('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-2xl relative text-sm mb-6 shadow-sm">
            {{ session('success') }}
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
                            <th class="px-6 py-4 font-semibold">Type</th>
                            <th class="px-6 py-4 font-semibold">Reason</th>
                            <th class="px-6 py-4 font-semibold">Submitted</th>
                            <th class="px-6 py-4 font-semibold text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100/50">
                        @forelse($attendanceRequests as $request)
                            <tr class="hover:bg-gray-50/30 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900">{{ $request->date->format('D, M j, Y') }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-gray-700 font-medium">
                                        {{ ucwords(str_replace('_', ' ', $request->type)) }}
                                    </span>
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
                                        <x-ui.badge color="green">Approved</x-ui.badge>
                                    @elseif($request->status === 'rejected')
                                        <x-ui.badge color="red">Rejected</x-ui.badge>
                                    @else
                                        <x-ui.badge color="amber">Pending</x-ui.badge>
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
                <h2 class="text-xl font-bold text-gray-900 mb-6">New Attendance Request</h2>
                
                <form wire:submit="submitRequest" class="space-y-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Date of Concern <span class="text-red-500">*</span></label>
                        <input type="date" wire:model="requestDate" max="{{ now()->format('Y-m-d') }}" class="w-full rounded-xl border-gray-200 text-sm focus:ring-portal focus:border-portal shadow-sm" required>
                        @error('requestDate') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Request Type <span class="text-red-500">*</span></label>
                        <select wire:model="requestType" class="w-full rounded-xl border-gray-200 text-sm focus:ring-portal focus:border-portal shadow-sm" required>
                            <option value="">Select an issue type</option>
                            <option value="missed_checkin">Missed Check-in / Check-out</option>
                            <option value="wrong_status">Wrong Attendance Status</option>
                            <option value="other">Other Issue</option>
                        </select>
                        @error('requestType') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div x-data="{ chars: 0 }">
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Reason & Details <span class="text-red-500">*</span></label>
                        <textarea wire:model="requestReason" x-on:input="chars = $event.target.value.length" rows="4" class="w-full rounded-xl border-gray-200 text-sm focus:ring-portal focus:border-portal shadow-sm resize-none" placeholder="Please explain the issue..." required></textarea>
                        <div class="mt-1.5 flex justify-between items-center text-xs">
                            <span class="text-gray-500">Maximum 300 characters.</span>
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
