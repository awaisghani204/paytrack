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
                           wire:model="selectedDate" 
                           x-on:change="if (@js($hasUnsavedChanges) && !confirm('You have unsaved attendance changes. Discard them and switch date?')) { $event.target.value = @js($selectedDate); return; }"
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
                       class="block w-full rounded-md border-0 py-1.5 pl-10 pr-3 text-gray-900 bg-gray-50 ring-1 ring-inset ring-gray-200 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-navy sm:text-sm sm:leading-6" 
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
                        <th class="py-3 px-4 text-xs font-semibold uppercase tracking-wide text-gray-500 whitespace-nowrap text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($employees as $employee)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="py-4 px-4">
                                <div class="flex items-center gap-3">
                                    <x-ui.avatar :name="$employee->full_name" class="shrink-0" />
                                    <div>
                                        <p class="font-semibold text-sm text-gray-900">{{ $employee->full_name }}</p>
                                        <!-- TODO: a dedicated job_title field would better match the reference design -->
                                        <p class="text-xs text-gray-500 mt-0.5">{{ $employee->department->name ?? 'Staff' }}</p>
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
                            <td class="py-4 px-4 text-center">
                                @php $currentStatus = $this->statusFor($employee); @endphp
                                
                                @if($currentStatus === 'on_leave' && !isset($pendingChanges[$employee->id]))
                                    <div class="inline-flex justify-center w-full">
                                        <x-ui.badge color="gray">On Leave</x-ui.badge>
                                    </div>
                                @else
                                    <div class="inline-flex rounded-md border border-gray-200 overflow-hidden bg-white shadow-sm">
                                        <button type="button" 
                                                wire:click="markStatus({{ $employee->id }}, 'present')"
                                                class="px-4 py-1.5 text-xs font-medium transition-colors border-r border-gray-200 min-w-[80px]
                                                {{ $currentStatus === 'present' ? 'bg-[#50E3C2] text-gray-900 border-transparent shadow-[inset_0_0_0_1px_#50E3C2]' : 'text-gray-600 hover:bg-gray-50' }}">
                                            Present
                                        </button>
                                        <button type="button" 
                                                wire:click="markStatus({{ $employee->id }}, 'absent')"
                                                class="px-4 py-1.5 text-xs font-medium transition-colors border-r border-gray-200 min-w-[80px]
                                                {{ $currentStatus === 'absent' ? 'bg-red-500 text-white border-transparent shadow-[inset_0_0_0_1px_#ef4444]' : 'text-gray-600 hover:bg-gray-50' }}">
                                            Absent
                                        </button>
                                        <button type="button" 
                                                wire:click="markStatus({{ $employee->id }}, 'late')"
                                                class="px-4 py-1.5 text-xs font-medium transition-colors min-w-[80px]
                                                {{ $currentStatus === 'late' ? 'bg-gray-800 text-white border-transparent shadow-[inset_0_0_0_1px_#1f2937]' : 'text-gray-600 hover:bg-gray-50' }}">
                                            Late
                                        </button>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center">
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
            
            <!-- Loading overlay during save to prevent multi-clicks -->
            <div wire:loading wire:target="saveAttendance" class="absolute inset-0 bg-white/50 backdrop-blur-sm z-10 flex items-center justify-center">
                <div class="flex items-center gap-2 px-4 py-2 bg-white rounded-full shadow-md text-sm font-medium text-navy">
                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-navy" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Saving Changes...
                </div>
            </div>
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

    <!-- 4. SUMMARY LEGEND + ACTION BUTTONS ROW -->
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
        </div>

        <!-- Right: Actions -->
        <div class="flex items-center gap-3 w-full sm:w-auto">
            <x-ui.button type="button" variant="secondary" 
                         wire:click="cancelChanges" 
                         class="w-full sm:w-auto disabled:opacity-50"
                         :disabled="!$hasUnsavedChanges">
                Cancel Changes
            </x-ui.button>
            
            <x-ui.button type="button" variant="primary" 
                         wire:click="saveAttendance" 
                         wire:loading.attr="disabled" 
                         wire:target="saveAttendance" 
                         class="w-full sm:w-auto disabled:opacity-50"
                         :disabled="!$hasUnsavedChanges">
                <span class="inline-flex items-center gap-2">
                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                    </svg>
                    Save Attendance
                </span>
            </x-ui.button>
        </div>
    </div>
</div>
