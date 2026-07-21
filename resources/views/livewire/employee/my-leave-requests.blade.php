<div>
    <!-- HEADER ROW -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">My Leave Requests</h1>
            <p class="text-sm text-gray-500 mt-2 font-medium">Manage and track the status of your time off.</p>
        </div>
        <div class="flex items-center gap-3">
            <x-portal.button variant="primary" wire:click="$set('showRequestModal', true)">
                Request Leave
            </x-portal.button>
        </div>
    </div>

    <x-portal.card>
        <div class="overflow-x-auto overflow-y-auto max-h-[60vh] custom-scrollbar">
            <table class="min-w-full divide-y divide-gray-200/60">
                <thead>
                    <tr>
                        <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900">Start Date</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">End Date</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Days</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Reason</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Status</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Note</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200/50">
                    @forelse($leaveRequests as $request)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm text-gray-900">
                                {{ $request->start_date->format('M j, Y') }}
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-900">
                                {{ $request->end_date->format('M j, Y') }}
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 font-medium">
                                {{ $request->days_count }}
                            </td>
                            <td class="px-3 py-4 text-sm text-gray-500 max-w-xs truncate" title="{{ $request->reason }}">
                                {{ $request->reason }}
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
                            <td class="px-3 py-4 text-sm text-gray-500">
                                {{ $request->review_note ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-sm text-gray-500">
                                You haven't submitted any leave requests yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $leaveRequests->links() }}
        </div>
    </x-portal.card>

    <!-- Request Modal -->
    <x-ui.modal wire:model="showRequestModal" maxWidth="md">
        <div class="px-6 py-4 text-left">
            <h2 class="text-xl font-bold text-gray-900 mb-6">Request Leave</h2>
            <livewire:employee.leave-request-form />
        </div>
    </x-ui.modal>
</div>
