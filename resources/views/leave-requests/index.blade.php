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
                                <div class="flex items-center gap-3">
                                    <x-ui.avatar :name="$request->employee->full_name" :src="$request->employee?->profile_photo_url" class="shrink-0" />
                                    <div>
                                        <div class="font-medium text-gray-900">{{ $request->employee->full_name }}</div>
                                        <div class="text-xs text-gray-500">{{ $request->employee->employee_code }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                {{ $request->start_date->format('M j, Y') }} - {{ $request->end_date->format('M j, Y') }}
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                {{ $request->days_count }}
                            </td>
                            <td class="px-3 py-4 text-sm text-gray-500 min-w-[250px] whitespace-normal">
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
                                <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium">
                                    <div class="flex justify-end gap-2">
                                        <button wire:click="approve({{ $request->id }})" onclick="confirm('Approve this leave request? Attendance will be automatically updated.') || event.stopImmediatePropagation()" class="text-green-600 hover:text-green-900 bg-green-50 p-1.5 rounded-full transition-colors" title="Approve">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                            </svg>
                                        </button>
                                        <button wire:click="openRejectModal({{ $request->id }})" class="text-red-600 hover:text-red-900 bg-red-50 p-1.5 rounded-full transition-colors" title="Reject">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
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

    <!-- Reject Modal -->
    @if($rejectingId)
        <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                
                <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" aria-hidden="true" wire:click="closeRejectModal"></div>

                <!-- This element is to trick the browser into centering the modal contents. -->
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div class="inline-block px-4 pt-5 pb-4 overflow-hidden text-left align-bottom transition-all transform bg-white rounded-lg shadow-xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
                    <div class="sm:flex sm:items-start">
                        <div class="flex items-center justify-center flex-shrink-0 w-12 h-12 mx-auto bg-red-100 rounded-full sm:mx-0 sm:h-10 sm:w-10">
                            <svg class="w-6 h-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                            <h3 class="text-lg font-medium leading-6 text-gray-900" id="modal-title">
                                Reject Leave Request
                            </h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500">
                                    Please provide a reason for rejecting this leave request. This will be sent to the employee.
                                </p>
                                <div class="mt-4" x-data="{ chars: 0 }">
                                    <textarea wire:model.defer="rejectNote" x-on:input="chars = $event.target.value.length" rows="3" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500 sm:text-sm placeholder:text-gray-400" placeholder="Optional reasoning..."></textarea>
                                    <div class="mt-1.5 flex justify-between items-center text-xs">
                                        <span class="text-gray-500">Maximum 300 characters.</span>
                                        <span :class="chars > 300 ? 'text-red-500 font-bold' : 'text-gray-400'" x-text="chars + ' / 300'"></span>
                                    </div>
                                    @error('rejectNote') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
                        <button type="button" wire:click="confirmReject" class="inline-flex justify-center w-full px-4 py-2 text-base font-medium text-white bg-red-600 border border-transparent rounded-md shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm">
                            Reject Request
                        </button>
                        <button type="button" wire:click="closeRejectModal" class="inline-flex justify-center w-full px-4 py-2 mt-3 text-base font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm">
                            Cancel
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
