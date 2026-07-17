<div>
    <div class="mb-6 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
        <h1 class="text-2xl font-bold text-navy">Leave Requests</h1>
    </div>

    @if (session()->has('success'))
        <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded relative">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <x-ui.card>
        <div class="border-b border-gray-200 mb-4">
            <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                <button wire:click="$set('statusFilter', 'pending')" class="whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium {{ $statusFilter === 'pending' ? 'border-navy text-navy' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }}">
                    Pending
                </button>
                <button wire:click="$set('statusFilter', 'approved')" class="whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium {{ $statusFilter === 'approved' ? 'border-green-500 text-green-600' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }}">
                    Approved
                </button>
                <button wire:click="$set('statusFilter', 'rejected')" class="whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium {{ $statusFilter === 'rejected' ? 'border-red-500 text-red-600' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }}">
                    Rejected
                </button>
            </nav>
        </div>

        <div class="overflow-x-auto overflow-y-auto max-h-[60vh] custom-scrollbar">
            <table class="min-w-full divide-y divide-gray-300">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900">Employee</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Dates</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Days</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Reason</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Status</th>
                        @if($statusFilter === 'pending')
                            <th scope="col" class="relative py-3.5 pl-3 pr-4 text-right text-sm font-semibold text-gray-900">Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse($leaveRequests as $request)
                        <tr>
                            <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm">
                                <div class="font-medium text-gray-900">{{ $request->employee->full_name }}</div>
                                <div class="text-gray-500">{{ $request->employee->employee_code }}</div>
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                {{ $request->start_date->format('M j, Y') }} - {{ $request->end_date->format('M j, Y') }}
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                {{ $request->days_count }}
                            </td>
                            <td class="px-3 py-4 text-sm text-gray-500 max-w-xs truncate" title="{{ $request->reason }}">
                                {{ $request->reason }}
                                @if($request->review_note)
                                    <p class="text-xs text-gray-400 mt-1">Note: {{ $request->review_note }}</p>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                @if($request->status === 'pending')
                                    <span class="inline-flex items-center rounded-md bg-amber-50 px-2 py-1 text-xs font-medium text-amber-700 ring-1 ring-inset ring-amber-600/20">Pending</span>
                                @elseif($request->status === 'approved')
                                    <span class="inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">Approved</span>
                                @else
                                    <span class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/20">Rejected</span>
                                @endif
                            </td>
                            @if($statusFilter === 'pending')
                                <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium" x-data="{ rejecting: false, note: '' }">
                                    <div x-show="!rejecting" class="flex justify-end gap-2">
                                        <button wire:click="approve({{ $request->id }})" onclick="confirm('Approve this leave request? Attendance will be automatically updated.') || event.stopImmediatePropagation()" class="text-green-600 hover:text-green-900 bg-green-50 p-1.5 rounded-full" title="Approve">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                            </svg>
                                        </button>
                                        <button @click="rejecting = true" class="text-red-600 hover:text-red-900 bg-red-50 p-1.5 rounded-full" title="Reject">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </div>
                                    <div x-show="rejecting" x-cloak class="flex items-center justify-end gap-2">
                                        <input type="text" x-model="note" placeholder="Reason (optional)" class="block w-40 rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-xs py-1">
                                        <button @click="$wire.reject({{ $request->id }}, note)" class="bg-red-600 text-white px-2 py-1 rounded text-xs hover:bg-red-700">Confirm</button>
                                        <button @click="rejecting = false" class="text-gray-500 hover:text-gray-700 px-2 py-1 text-xs">Cancel</button>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $statusFilter === 'pending' ? '6' : '5' }}" class="py-10 text-center text-sm text-gray-500">
                                No {{ $statusFilter }} leave requests.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $leaveRequests->links() }}
        </div>
    </x-ui.card>
</div>
