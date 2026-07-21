<div>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Attendance Requests') }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">Review and manage employee attendance issues.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if (session()->has('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-2xl relative text-sm mb-6 shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-gray-100">
                <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-gray-900">Requests List</h3>
                    <select wire:model.live="statusFilter" class="rounded-xl border-gray-200 text-sm focus:ring-portal focus:border-portal shadow-sm">
                        <option value="">All Statuses</option>
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm whitespace-nowrap">
                        <thead class="text-xs text-gray-500 bg-gray-50/50 uppercase border-b border-gray-100">
                            <tr>
                                <th class="px-6 py-4 font-semibold">Employee</th>
                                <th class="px-6 py-4 font-semibold">Date of Concern</th>
                                <th class="px-6 py-4 font-semibold">Type</th>
                                <th class="px-6 py-4 font-semibold">Reason</th>
                                <th class="px-6 py-4 font-semibold">Status</th>
                                <th class="px-6 py-4 font-semibold text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100/50">
                            @forelse($requests as $request)
                                <tr class="hover:bg-gray-50/30 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full bg-portal-tint text-portal flex items-center justify-center font-bold text-xs">
                                                {{ substr($request->employee->user->name, 0, 1) }}
                                            </div>
                                            <div>
                                                <div class="font-medium text-gray-900">{{ $request->employee->user->name }}</div>
                                                <div class="text-xs text-gray-500">{{ $request->employee->employee_id }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-900">{{ $request->date->format('M j, Y') }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="text-gray-700 font-medium text-xs">
                                            {{ ucwords(str_replace('_', ' ', $request->type)) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-gray-600 whitespace-normal min-w-[250px]">
                                        {{ $request->reason }}
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($request->status === 'approved')
                                            <x-ui.badge color="green">Approved</x-ui.badge>
                                        @elseif($request->status === 'rejected')
                                            <x-ui.badge color="red">Rejected</x-ui.badge>
                                        @else
                                            <x-ui.badge color="amber">Pending</x-ui.badge>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        @if($request->status === 'pending')
                                            <div class="flex justify-end gap-2">
                                                <button wire:click="approve({{ $request->id }})" class="text-emerald-600 hover:text-emerald-900 text-sm font-semibold transition-colors bg-emerald-50 hover:bg-emerald-100 px-3 py-1.5 rounded-lg">Approve</button>
                                                <button wire:click="openRejectModal({{ $request->id }})" class="text-rose-600 hover:text-rose-900 text-sm font-semibold transition-colors bg-rose-50 hover:bg-rose-100 px-3 py-1.5 rounded-lg">Reject</button>
                                            </div>
                                        @else
                                            <span class="text-xs text-gray-400">Processed</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-sm text-gray-500 font-medium">
                                        No attendance requests found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($requests->hasPages())
                    <div class="px-6 py-4 border-t border-gray-100">
                        {{ $requests->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Reject Request Modal -->
    <x-ui.modal wire:model="showRejectModal" maxWidth="md">
        <div class="px-6 py-5">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Reject Request</h2>
            
            <form wire:submit="confirmReject" class="space-y-5">
                <div x-data="{ chars: 0 }">
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Reason for Rejection (Optional)</label>
                    <textarea wire:model="rejectReason" x-on:input="chars = $event.target.value.length" rows="3" class="w-full rounded-xl border-gray-200 text-sm focus:ring-portal focus:border-portal shadow-sm resize-none" placeholder="Provide a reason..."></textarea>
                    <div class="mt-1.5 flex justify-between items-center text-xs">
                        <span class="text-gray-500">Maximum 300 characters.</span>
                        <span :class="chars > 300 ? 'text-red-500 font-bold' : 'text-gray-400'" x-text="chars + ' / 300'"></span>
                    </div>
                    @error('rejectReason') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <x-portal.button type="button" variant="secondary" wire:click="$set('showRejectModal', false)">
                        Cancel
                    </x-portal.button>
                    <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white rounded-lg px-4 py-2 text-sm font-medium transition-colors">
                        Confirm Rejection
                    </button>
                </div>
            </form>
        </div>
    </x-ui.modal>
</div>
