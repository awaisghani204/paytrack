<div>
    <!-- Success Message -->
    @if (session()->has('success'))
        <div class="mb-4 rounded-md bg-green-50 p-4 border border-green-200">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                </div>
            </div>
        </div>
    @endif

    <!-- 1. DATE + BATCH INFO BAR -->
    <x-ui.card class="mb-6 p-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <!-- Left side -->
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wide text-gray-500 mb-1">
                    ATTENDANCE DATE
                </label>
                <div class="flex items-center gap-2">
                    <input type="date" 
                           wire:model.live="selectedDate" 
                           class="text-navy font-bold text-sm border-none bg-transparent p-0 focus:ring-0 cursor-pointer" />
                    <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5m-9-6h.008v.008H12v-.008zM12 15h.008v.008H12V15zm0 2.25h.008v.008H12v-.008zM9.75 15h.008v.008H9.75V15zm0 2.25h.008v.008H9.75v-.008zM7.5 15h.008v.008H7.5V15zm0 2.25h.008v.008H7.5v-.008zm6.75-4.5h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V15zm0 2.25h.008v.008h-.008v-.008zm2.25-4.5h.008v.008H16.5v-.008zm0 2.25h.008v.008H16.5V15z" />
                    </svg>
                </div>
            </div>

            <!-- Right side -->
            <div class="flex items-center gap-6">
                <!-- TODO: real multi-location/batch filtering is a future enhancement once the company model supports multiple offices -->
                <div class="text-right">
                    <p class="font-semibold text-sm text-gray-900">Batch 01 - Main Office</p>
                    <p class="text-xs text-gray-500 mt-0.5">{{ $totalActiveEmployees }} Employees Total</p>
                </div>
                
                <div class="flex items-center">
                    <div class="flex -space-x-2">
                        @foreach($avatarEmployees as $ae)
                            <div class="w-8 h-8 rounded-full border-2 border-white overflow-hidden bg-gray-100 flex items-center justify-center text-xs font-semibold text-gray-600">
                                {{ strtoupper(substr($ae->full_name, 0, 2)) }}
                            </div>
                        @endforeach
                    </div>
                    @if($remainingCount > 0)
                        <div class="ml-2 px-2 py-0.5 rounded-full bg-gray-100 text-[10px] font-semibold text-gray-600 border border-gray-200">
                            +{{ $remainingCount }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </x-ui.card>

    <!-- 3. ATTENDANCE TABLE CARD -->
    <x-ui.card class="overflow-hidden p-0 sm:p-0">
        <!-- Dedicated search toolbar for the component -->
        <div class="p-4 border-b border-gray-100 flex items-center justify-between">
            <div class="relative w-full max-w-sm">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                    </svg>
                </div>
                <input type="text" 
                       wire:model.live.debounce.300ms="search"
                       class="block w-full rounded-full border-0 py-2 pl-11 pr-4 text-gray-900 bg-gray-50 ring-1 ring-inset ring-gray-200 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-navy sm:text-sm sm:leading-6 transition-colors" 
                       placeholder="Search employees...">
            </div>
        </div>

        <div class="w-full overflow-x-auto relative">
            <table class="w-full text-left border-collapse min-w-[700px]">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="py-3 px-4 text-xs font-semibold uppercase tracking-wide text-gray-500 whitespace-nowrap">Employee</th>
                        <th class="py-3 px-4 text-xs font-semibold uppercase tracking-wide text-gray-500 whitespace-nowrap">Employee ID</th>
                        <th class="py-3 px-4 text-xs font-semibold uppercase tracking-wide text-gray-500 whitespace-nowrap">Department</th>
                        <th class="py-3 px-4 text-xs font-semibold uppercase tracking-wide text-gray-500 whitespace-nowrap">Check-in Time</th>
                        <th class="py-3 px-4 text-xs font-semibold uppercase tracking-wide text-gray-500 whitespace-nowrap">Checkout</th>
                        <th class="py-3 px-4 text-xs font-semibold uppercase tracking-wide text-gray-500 whitespace-nowrap text-center">Status</th>
                        <th class="py-3 px-4 text-xs font-semibold uppercase tracking-wide text-gray-500 whitespace-nowrap text-center">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($employees as $employee)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="py-4 px-4">
                                <div class="flex items-center gap-3">
                                    <x-ui.avatar :name="$employee->full_name" :src="$employee->profile_photo_url" class="shrink-0" />
                                    <div>
                                        <p class="font-semibold text-sm text-gray-900">{{ $employee->full_name }}</p>
                                        <p class="text-xs text-gray-500 mt-0.5">{{ $employee->designation?->title ?? $employee->department?->name ?? 'Staff' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-4">
                                <span class="text-navy font-medium text-sm">
                                    {{ $employee->employee_code }}
                                </span>
                            </td>
                            <td class="py-4 px-4">
                                <span class="text-sm text-gray-600">
                                    {{ $employee->department->name ?? 'Unknown' }}
                                </span>
                            </td>
                            <td class="py-4 px-4">
                                @php $checkInTime = $this->checkInTimeFor($employee); @endphp
                                @if($checkInTime)
                                    <span class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-100">
                                        {{ $checkInTime }}
                                    </span>
                                @else
                                    <span class="text-sm text-gray-400">—</span>
                                @endif
                            </td>
                            <td class="py-4 px-4">
                                @php $checkOutTime = $this->checkOutTimeFor($employee); @endphp
                                @if($checkOutTime)
                                    <span class="inline-flex items-center rounded-full bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-700 ring-1 ring-inset ring-indigo-100">
                                        {{ $checkOutTime }}
                                    </span>
                                @else
                                    <span class="text-sm text-gray-400">—</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-center">
                                @php $statusDetails = $this->statusDetailsFor($employee); @endphp
                                <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset {{ $statusDetails['class'] }}">
                                    {{ $statusDetails['label'] }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-center">
                                <button type="button"
                                        wire:click="openEditModal({{ $employee->id }})"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-gray-300 text-gray-500 transition-colors hover:border-navy hover:text-navy"
                                        aria-label="Edit attendance">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L7.606 19.047a4.5 4.5 0 01-1.897 1.13L4 21l.823-2.592a4.5 4.5 0 011.13-1.897l10.909-10.909z" />
                                    </svg>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center">
                                <p class="text-sm text-gray-400">No employees found.</p>
                                @if($search)
                                    <button wire:click="$set('search', '')" class="mt-2 text-sm text-navy hover:underline focus-visible:outline-navy">
                                        Clear search
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- FOOTER -->
        <div class="p-4 border-t border-gray-100 flex items-center justify-between">
            <div class="text-sm text-gray-500">
                Showing {{ $employees->firstItem() ?? 0 }} of {{ $employees->total() }} employees
            </div>
            <div class="flex gap-2">
                <button type="button" 
                        wire:click="previousPage" 
                        @disabled($employees->onFirstPage())
                        class="p-2 rounded hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                    <svg class="w-4 h-4 text-gray-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                    </svg>
                </button>
                <button type="button" 
                        wire:click="nextPage" 
                        @disabled(!$employees->hasMorePages())
                        class="p-2 rounded hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                    <svg class="w-4 h-4 text-gray-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                    </svg>
                </button>
            </div>
        </div>
    </x-ui.card>

    <!-- 4. SUMMARY LEGEND -->
    <div class="mt-6 flex flex-col sm:flex-row items-center justify-between gap-4">
        <!-- Left: Legend -->
        <div class="flex items-center gap-4">
            <span class="flex items-center gap-1.5 text-sm font-medium text-gray-600">
                <span class="h-2.5 w-2.5 rounded-full bg-[#50E3C2]"></span>
                {{ $presentCount }} Present
            </span>
            <span class="flex items-center gap-1.5 text-sm font-medium text-gray-600">
                <span class="h-2.5 w-2.5 rounded-full bg-red-500"></span>
                {{ $absentCount }} Absent
            </span>
            <span class="flex items-center gap-1.5 text-sm font-medium text-gray-600">
                <span class="h-2.5 w-2.5 rounded-full bg-gray-800"></span>
                {{ $lateCount }} Late
            </span>
            <span class="flex items-center gap-1.5 text-sm font-medium text-gray-600">
                <span class="h-2.5 w-2.5 rounded-full bg-amber-500"></span>
                {{ $leaveCount }} Leave
            </span>
        </div>
    </div>

    @if($showEditModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center px-4 py-6">
            <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" wire:click="closeEditModal"></div>

            <div class="relative flex max-h-[90vh] w-full max-w-3xl flex-col overflow-hidden rounded-3xl bg-white shadow-2xl ring-1 ring-black/5">
                <div class="flex items-start justify-between border-b border-gray-100 px-6 py-5">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-gray-400">Edit Attendance</p>
                        <h3 class="mt-1 text-xl font-semibold text-gray-900">{{ $editingEmployeeName }}</h3>
                        <p class="mt-1 text-sm text-gray-500">Update attendance status and check-in time for {{ $selectedDate }}.</p>
                    </div>
                    <button type="button" wire:click="closeEditModal" class="rounded-full p-2 text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-600" aria-label="Close modal">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="overflow-y-auto px-6 py-6">
                    <div class="grid grid-cols-1 gap-6 lg:grid-cols-[1.1fr_0.9fr]">
                        <div class="rounded-2xl border border-gray-100 bg-gray-50/80 p-5">
                            <h4 class="text-sm font-semibold uppercase tracking-[0.18em] text-gray-500">Employee Info</h4>
                            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">Employee ID</p>
                                    <p class="mt-1 text-sm font-semibold text-gray-900">{{ $editingEmployeeCode }}</p>
                                </div>
                                <div>
                                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">Department</p>
                                    <p class="mt-1 text-sm font-semibold text-gray-900">{{ $editingEmployeeDepartment }}</p>
                                </div>
                                <div>
                                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">Designation</p>
                                    <p class="mt-1 text-sm font-semibold text-gray-900">{{ $editingEmployeeDesignation }}</p>
                                </div>
                                <div>
                                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">Join Date</p>
                                    <p class="mt-1 text-sm font-semibold text-gray-900">{{ $editingEmployeeJoinDate }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-gray-100 p-5">
                            <h4 class="text-sm font-semibold uppercase tracking-[0.18em] text-gray-500">Attendance Update</h4>
                            <div class="mt-4 space-y-4">
                                <div>
                                    <label for="editingStatus" class="mb-1.5 block text-sm font-semibold text-gray-700">Status</label>
                                    <select id="editingStatus" wire:model.live="editingStatus" class="w-full rounded-full border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 shadow-sm focus:border-navy focus:outline-none focus:ring-2 focus:ring-navy/20">
                                        <option value="">Select status</option>
                                        <option value="present">Present</option>
                                        <option value="absent">Absent</option>
                                        <option value="late">Late</option>
                                        <option value="on_leave">Leave</option>
                                    </select>
                                    @error('editingStatus')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="editingCheckInTime" class="mb-1.5 block text-sm font-semibold text-gray-700">Check-in Time</label>
                                    <input
                                        id="editingCheckInTime"
                                        type="time"
                                        wire:model.blur="editingCheckInTime"
                                        @disabled(!in_array($editingStatus, ['present', 'late'], true))
                                        class="w-full rounded-full border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 shadow-sm focus:border-navy focus:outline-none focus:ring-2 focus:ring-navy/20 disabled:cursor-not-allowed disabled:bg-gray-100 disabled:text-gray-400"
                                    />
                                    <div class="mt-1 text-xs text-gray-500">
                                        @if(in_array($editingStatus, ['present', 'late'], true))
                                            Confirm or adjust the check-in time.
                                        @else
                                            Dash shown for Absent or Leave.
                                        @endif
                                    </div>
                                    @error('editingCheckInTime')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="editingCheckOutTime" class="mb-1.5 block text-sm font-semibold text-gray-700">Checkout</label>
                                    <input
                                        id="editingCheckOutTime"
                                        type="time"
                                        wire:model.blur="editingCheckOutTime"
                                        @disabled(!in_array($editingStatus, ['present', 'late'], true))
                                        class="w-full rounded-full border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 shadow-sm focus:border-navy focus:outline-none focus:ring-2 focus:ring-navy/20 disabled:cursor-not-allowed disabled:bg-gray-100 disabled:text-gray-400"
                                    />
                                    <div class="mt-1 text-xs text-gray-500">Optional. Add checkout time when available.</div>
                                    @error('editingCheckOutTime')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="flex items-center justify-end gap-3 pt-2">
                                    <button type="button" wire:click="closeEditModal" class="rounded-full border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 shadow-sm transition-colors hover:border-navy hover:text-navy">
                                        Cancel
                                    </button>
                                    <button type="button" wire:click="updateAttendance" wire:loading.attr="disabled" class="rounded-full bg-navy px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-navy-dark disabled:opacity-70">
                                        Update Changes
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
