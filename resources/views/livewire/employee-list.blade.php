<div>
    <!-- 1. PAGE HEADER ROW -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <p class="text-sm text-gray-500">Manage your workforce and payroll details.</p>
            <div class="mt-2 flex gap-2">
                <x-ui.badge color="gray">Total: {{ $totalEmployees }} Employees</x-ui.badge>
                <x-ui.badge color="green">Active: {{ $activeEmployees }}</x-ui.badge>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <button type="button"
                    wire:click="exportCsv"
                    wire:loading.attr="disabled"
                    class="inline-flex items-center justify-center gap-2 rounded-full border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 shadow-sm transition-colors hover:border-navy hover:text-navy focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-navy">
                <svg class="w-4 h-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                </svg>
                <span wire:loading.remove wire:target="exportCsv">Export CSV</span>
                <span wire:loading wire:target="exportCsv">Exporting…</span>
            </button>
            <a wire:navigate href="{{ route('employees.create') }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-navy px-5 py-2.5 text-sm font-medium text-white transition-colors hover:bg-opacity-90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-navy">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z" />
                </svg>
                Add Employee
            </a>
        </div>
    </div>

    <!-- 2. EMPLOYEE TABLE CARD -->
    <x-ui.card class="overflow-hidden p-0 sm:p-0">
        <!-- TOOLBAR -->
        <div class="p-5 border-b border-gray-100">
            <label for="employee-search" class="sr-only">Search employees</label>
            <div class="relative w-full max-w-md">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                    </svg>
                </div>
                <input type="text" 
                       id="employee-search"
                       wire:model.live.debounce.300ms="search"
                       class="block w-full rounded-full border-0 py-2 pl-10 pr-4 text-gray-900 bg-gray-50 ring-1 ring-inset ring-gray-200 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-navy sm:text-sm sm:leading-6" 
                       placeholder="Search by name, ID or department...">
            </div>
        </div>

        <!-- TABLE -->
        <div class="w-full overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="py-3 px-4 text-xs font-semibold uppercase tracking-wide text-gray-500 whitespace-nowrap">Name</th>
                        <th class="py-3 px-4 text-xs font-semibold uppercase tracking-wide text-gray-500 whitespace-nowrap">Employee ID</th>
                        <th class="py-3 px-4 text-xs font-semibold uppercase tracking-wide text-gray-500 whitespace-nowrap">Department</th>
                        <th class="py-3 px-4 text-xs font-semibold uppercase tracking-wide text-gray-500 whitespace-nowrap">Join Date</th>
                        <th class="py-3 px-4 text-xs font-semibold uppercase tracking-wide text-gray-500">Monthly Salary</th>
                        <th class="py-3 px-4 text-xs font-semibold uppercase tracking-wide text-gray-500 whitespace-nowrap">Actions</th>
                        <th class="py-3 px-4 text-xs font-semibold uppercase tracking-wide text-gray-500 whitespace-nowrap">Portal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100" wire:loading.class="hidden" wire:target="search">
                    @forelse($employees as $employee)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="py-4 px-4">
                                <div class="flex items-center gap-3">
                                    <x-ui.avatar :name="$employee->full_name" :src="$employee->profile_photo_url" class="shrink-0" />
                                    <div>
                                        <p class="font-semibold text-sm text-gray-900">{{ $employee->full_name }}</p>
                                        <p class="text-xs text-gray-500 mt-0.5">{{ $employee->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-4">
                                <span class="inline-block rounded-md bg-gray-100 px-2 py-1 font-mono text-xs text-gray-700">
                                    {{ $employee->employee_code }}
                                </span>
                            </td>
                            <td class="py-4 px-4">
                                @php
                                    $colorMap = App\Models\Department::getColorMap();
                                    $badgeColor = $colorMap[$employee->department->name ?? ''] ?? 'gray';
                                @endphp
                                <x-ui.badge :color="$badgeColor">
                                    {{ $employee->department->name ?? 'Unknown' }}
                                </x-ui.badge>
                            </td>
                            <td class="py-4 px-4 text-sm text-gray-600">
                                {{ $employee->join_date ? $employee->join_date->format('d M Y') : '—' }}
                            </td>
                            <td class="py-4 px-4 text-sm font-bold text-navy">
                                Rs. {{ number_format($employee->monthly_salary, 0) }}
                            </td>
                            <td class="py-4 px-4">
                                <div class="flex gap-2">
                                    <button type="button" wire:click="openEmployeeModal({{ $employee->id }}, 'view')" class="text-gray-400 hover:text-navy focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-navy rounded" aria-label="View {{ $employee->full_name }}" title="View">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </button>
                                    <button type="button" wire:click="openEmployeeModal({{ $employee->id }}, 'edit')" class="text-gray-400 hover:text-navy focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-navy rounded" aria-label="Edit {{ $employee->full_name }}" title="Edit">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                            <td class="py-4 px-4">
                                @if(!$employee->user)
                                    <button wire:click="inviteEmployee({{ $employee->id }})"
                                            wire:loading.attr="disabled"
                                            wire:target="inviteEmployee({{ $employee->id }})"
                                            class="inline-flex items-center gap-1.5 text-xs font-medium text-navy hover:text-navy-dark transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-navy rounded">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                                        </svg>
                                        <span wire:loading.remove wire:target="inviteEmployee({{ $employee->id }})">Invite to Portal</span>
                                        <span wire:loading wire:target="inviteEmployee({{ $employee->id }})">Sending…</span>
                                    </button>
                                @elseif($employee->user->activated_at)
                                    <x-ui.badge color="green">Portal Active</x-ui.badge>
                                @else
                                    <div class="flex flex-col gap-1">
                                        <span class="text-xs text-gray-400">Invited {{ $employee->user->invited_at->diffForHumans() }}</span>
                                        <button wire:click="inviteEmployee({{ $employee->id }})"
                                                wire:loading.attr="disabled"
                                                wire:target="inviteEmployee({{ $employee->id }})"
                                                class="text-xs text-navy hover:underline focus-visible:outline-navy">
                                            <span wire:loading.remove wire:target="inviteEmployee({{ $employee->id }})">Resend</span>
                                            <span wire:loading wire:target="inviteEmployee({{ $employee->id }})">Sending…</span>
                                        </button>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center">
                                <p class="text-sm text-gray-400">No employees found</p>
                                @if($search)
                                    <button wire:click="$set('search', '')" class="mt-2 text-sm text-navy hover:underline focus-visible:outline-navy">
                                        Clear search
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                
                <!-- LOADING SKELETON (only visible when searching) -->
                <tbody class="divide-y divide-gray-100 hidden" wire:loading.class.remove="hidden" wire:loading.delay wire:target="search">
                    @for($i = 0; $i < 4; $i++)
                        <tr>
                            <td class="py-4 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-gray-200 animate-pulse"></div>
                                    <div class="space-y-2">
                                        <div class="h-4 w-24 bg-gray-200 animate-pulse rounded"></div>
                                        <div class="h-3 w-32 bg-gray-200 animate-pulse rounded"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-4"><div class="h-6 w-20 bg-gray-200 animate-pulse rounded-md"></div></td>
                            <td class="py-4 px-4"><div class="h-6 w-24 bg-gray-200 animate-pulse rounded-md"></div></td>
                            <td class="py-4 px-4"><div class="h-4 w-24 bg-gray-200 animate-pulse rounded"></div></td>
                            <td class="py-4 px-4"><div class="h-4 w-20 bg-gray-200 animate-pulse rounded"></div></td>
                            <td class="py-4 px-4">
                                <div class="flex gap-2">
                                    <div class="w-5 h-5 bg-gray-200 animate-pulse rounded"></div>
                                    <div class="w-5 h-5 bg-gray-200 animate-pulse rounded"></div>
                                </div>
                            </td>
                            <td class="py-4 px-4"><div class="h-6 w-20 bg-gray-200 animate-pulse rounded-md"></div></td>
                        </tr>
                    @endfor
                </tbody>
            </table>
        </div>

        <!-- FOOTER / PAGINATION -->
        <div class="p-4 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="text-sm text-gray-500 text-center sm:text-left">
                Showing {{ $employees->firstItem() ?? 0 }}-{{ $employees->lastItem() ?? 0 }} of {{ $employees->total() }} employees
            </div>
            <div class="w-full sm:w-auto">
                {{ $employees->links() }}
            </div>
        </div>
    </x-ui.card>

    <!-- 3. BOTTOM STAT CARDS ROW -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mt-6">
        <!-- Card 1: Total Monthly Payroll -->
        <x-ui.card>
            <div class="absolute top-5 right-5 w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-600">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" />
                </svg>
            </div>
            
            <h3 class="text-xs font-semibold tracking-wide uppercase text-gray-500 mb-2">TOTAL MONTHLY PAYROLL</h3>
            <p class="text-2xl font-bold text-gray-900">Rs. {{ number_format($totalMonthlyPayroll) }}</p>
            
            @if(!is_null($payrollTrendPercent))
                <p class="absolute top-5 left-5 mt-10 text-xs font-semibold text-green-600 flex items-center gap-1" style="top: 1rem; left: auto; right: 4.5rem;">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25" /></svg>
                    +{{ $payrollTrendPercent }}%
                </p>
            @endif
        </x-ui.card>

        <!-- Card 2: Compliance Status -->
        <x-ui.card>
            <div class="flex items-center justify-between mb-2">
                <div class="w-10 h-10 rounded-full bg-green-50 flex items-center justify-center text-green-600 shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <span class="text-xs text-gray-400">Updated today</span>
            </div>
            
            <h3 class="text-xs font-semibold tracking-wide uppercase text-gray-500 mt-4 mb-2">COMPLIANCE STATUS</h3>
            <p class="text-2xl font-bold text-gray-900">{{ $complianceStatusPercent ?? '—' }}% Verified</p>
        </x-ui.card>

        <!-- Card 3: Pending Approvals -->
        <x-ui.card>
            <div class="flex items-center justify-between mb-2">
                <div class="w-10 h-10 rounded-full bg-amber-50 flex items-center justify-center text-amber-600 shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                @if($pendingApprovalsCount > 0)
                    <span class="text-xs font-semibold text-red-600">Action Needed</span>
                @endif
            </div>
            
            <h3 class="text-xs font-semibold tracking-wide uppercase text-gray-500 mt-4 mb-2">PENDING APPROVALS</h3>
            <p class="text-2xl font-bold text-gray-900">{{ $pendingApprovalsCount }} Pending</p>
        </x-ui.card>
    </div>

    @if($showEmployeeModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center px-4 py-6">
            <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" wire:click="closeEmployeeModal"></div>

            <div class="relative flex max-h-[90vh] w-full max-w-4xl flex-col overflow-hidden rounded-3xl bg-white shadow-2xl ring-1 ring-black/5">
                <div class="flex items-start justify-between border-b border-gray-100 px-6 py-5 sm:px-8">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-gray-400">{{ $modalMode === 'edit' ? 'Edit Employee' : 'Employee Details' }}</p>
                        <h3 class="mt-1 text-2xl font-semibold text-gray-900">{{ $fullName }}</h3>
                        <p class="mt-1 text-sm text-gray-500">{{ $employeeCode }} · {{ $email }}</p>
                    </div>
                    <button type="button" wire:click="closeEmployeeModal" class="rounded-full p-2 text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-600" aria-label="Close modal">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="overflow-y-auto px-6 py-6 sm:px-8 sm:py-7">
                    @if($modalMode === 'view')
                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
                            <div class="rounded-2xl border border-gray-100 bg-gray-50/70 p-5">
                                <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Full Name</p>
                                <p class="mt-2 text-sm font-semibold text-gray-900">{{ $fullName }}</p>
                            </div>
                            <div class="rounded-2xl border border-gray-100 bg-gray-50/70 p-5">
                                <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Employee ID</p>
                                <p class="mt-2 text-sm font-semibold text-gray-900">{{ $employeeCode }}</p>
                            </div>
                            <div class="rounded-2xl border border-gray-100 bg-gray-50/70 p-5">
                                <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Department</p>
                                <p class="mt-2 text-sm font-semibold text-gray-900">{{ $departments->firstWhere('id', $departmentId)?->name ?? 'Unknown' }}</p>
                            </div>
                            <div class="rounded-2xl border border-gray-100 bg-gray-50/70 p-5">
                                <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Designation</p>
                                <p class="mt-2 text-sm font-semibold text-gray-900">{{ $designations->firstWhere('id', $designationId)?->title ?: '—' }}</p>
                            </div>
                            <div class="rounded-2xl border border-gray-100 bg-gray-50/70 p-5">
                                <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Join Date</p>
                                <p class="mt-2 text-sm font-semibold text-gray-900">{{ $joinDate ? \Carbon\Carbon::parse($joinDate)->format('d M Y') : '—' }}</p>
                            </div>
                            <div class="rounded-2xl border border-gray-100 bg-gray-50/70 p-5">
                                <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Monthly Salary</p>
                                <p class="mt-2 text-sm font-semibold text-gray-900">Rs. {{ number_format((float) $monthlySalary, 0) }}</p>
                            </div>
                            <div class="rounded-2xl border border-gray-100 bg-gray-50/70 p-5">
                                <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Phone Number</p>
                                <p class="mt-2 text-sm font-semibold text-gray-900">{{ $phoneNumber ?: '—' }}</p>
                            </div>
                            <div class="rounded-2xl border border-gray-100 bg-gray-50/70 p-5">
                                <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">CNIC Number</p>
                                <p class="mt-2 text-sm font-semibold text-gray-900">{{ $cnicNumber ?: '—' }}</p>
                            </div>
                            <div class="rounded-2xl border border-gray-100 bg-gray-50/70 p-5">
                                <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Android ID (Wi-Fi Check-In)</p>
                                <p class="mt-2 text-sm font-semibold text-gray-900 font-mono text-indigo-600">{{ $androidId ?: '—' }}</p>
                            </div>
                            <div class="rounded-2xl border border-gray-100 bg-gray-50/70 p-5">
                                <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Work Shift</p>
                                <p class="mt-2 text-sm font-semibold text-gray-900">
                                    {{ $shifts->firstWhere('id', $shiftId)?->name ?? 'Standard (8 hrs)' }}
                                </p>
                            </div>
                        </div>

                        @if($salaryComponents && $salaryComponents->isNotEmpty())
                            <div class="mt-6 border-t border-gray-100 pt-5">
                                <h4 class="text-xs font-semibold uppercase tracking-wide text-gray-500 mb-3">Salary Structure & Allowances</h4>
                                <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                                    @foreach($salaryComponents as $sc)
                                        @php
                                            $amt = (float) ($componentAmounts[$sc->id] ?? 0);
                                        @endphp
                                        <div class="rounded-2xl border border-gray-100 bg-gray-50/70 p-4">
                                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">{{ $sc->name }}</p>
                                            <p class="mt-1 text-sm font-semibold text-gray-900">
                                                {{ $amt > 0 ? 'Rs. ' . number_format($amt, 0) : '—' }}
                                            </p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @else
                        <form wire:submit.prevent="saveEmployee" class="space-y-6">
                            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                                <div>
                                    <label class="mb-1.5 block text-sm font-semibold text-gray-700" for="edit-full-name">Full Name</label>
                                    <x-ui.input id="edit-full-name" wire:model.blur="fullName" name="fullName" />
                                    @error('fullName') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="mb-1.5 block text-sm font-semibold text-gray-700" for="edit-employee-code">Employee ID</label>
                                    <x-ui.input id="edit-employee-code" wire:model.blur="employeeCode" name="employeeCode" readonly class="bg-gray-100 text-gray-500 cursor-not-allowed opacity-80" />
                                    @error('employeeCode') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="mb-1.5 block text-sm font-semibold text-gray-700" for="edit-email">Email Address</label>
                                    <x-ui.input id="edit-email" wire:model.blur="email" name="email" type="email" />
                                    @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="mb-1.5 block text-sm font-semibold text-gray-700" for="edit-department">Department</label>
                                    <div class="relative">
                                        <select id="edit-department" wire:model.blur="departmentId" class="w-full appearance-none rounded-full border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 shadow-sm focus:border-navy focus:outline-none focus:ring-2 focus:ring-navy/20 [background-image:none]">
                                            <option value="">Select Department</option>
                                            @foreach($departments as $department)
                                                <option value="{{ $department->id }}">{{ $department->name }}</option>
                                            @endforeach
                                        </select>
                                        <svg class="pointer-events-none absolute right-4 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" /></svg>
                                    </div>
                                    @error('departmentId') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="mb-1.5 block text-sm font-semibold text-gray-700" for="edit-designation">Designation</label>
                                    <div class="relative">
                                        <select id="edit-designation" wire:model.blur="designationId" class="w-full appearance-none rounded-full border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 shadow-sm focus:border-navy focus:outline-none focus:ring-2 focus:ring-navy/20 [background-image:none]">
                                            <option value="">Select Designation</option>
                                            @foreach($designations as $designation)
                                                <option value="{{ $designation->id }}">{{ $designation->title }}</option>
                                            @endforeach
                                        </select>
                                        <svg class="pointer-events-none absolute right-4 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" /></svg>
                                    </div>
                                    @error('designationId') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="mb-1.5 block text-sm font-semibold text-gray-700" for="edit-join-date">Join Date</label>
                                    <x-ui.input id="edit-join-date" wire:model.blur="joinDate" name="joinDate" type="date" />
                                    @error('joinDate') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="mb-1.5 block text-sm font-semibold text-gray-700" for="edit-monthly-salary">Monthly Base Salary (PKR)</label>
                                    <x-ui.input id="edit-monthly-salary" wire:model.blur="monthlySalary" name="monthlySalary" type="text" inputmode="numeric" />
                                    @error('monthlySalary') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="mb-1.5 block text-sm font-semibold text-gray-700" for="edit-phone">Phone Number</label>
                                    <x-ui.input id="edit-phone" wire:model.blur="phoneNumber" name="phoneNumber" type="tel" />
                                    @error('phoneNumber') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="mb-1.5 block text-sm font-semibold text-gray-700" for="edit-cnic">CNIC Number</label>
                                    <x-ui.input id="edit-cnic" wire:model.blur="cnicNumber" name="cnicNumber" />
                                    @error('cnicNumber') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="mb-1.5 block text-sm font-semibold text-gray-700" for="edit-android-id">Android ID (Automated Wi-Fi)</label>
                                    <x-ui.input id="edit-android-id" wire:model.blur="androidId" name="androidId" placeholder="e.g. 9774d56d682e549c" />
                                    @error('androidId') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="mb-1.5 block text-sm font-semibold text-gray-700" for="edit-shift">Employee Shift</label>
                                    <div class="relative">
                                        <select id="edit-shift" wire:model.blur="shiftId" class="w-full appearance-none rounded-full border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 shadow-sm focus:border-navy focus:outline-none focus:ring-2 focus:ring-navy/20 [background-image:none]">
                                            <option value="">Select Shift (Default: 8 hrs)</option>
                                            @foreach($shifts as $shift)
                                                <option value="{{ $shift->id }}">{{ $shift->name }} ({{ $shift->formatted_timing }})</option>
                                            @endforeach
                                        </select>
                                        <svg class="pointer-events-none absolute right-4 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" /></svg>
                                    </div>
                                    @error('shiftId') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            @if($salaryComponents && $salaryComponents->isNotEmpty())
                                <div class="pt-5 mt-4 border-t border-gray-100">
                                    <h4 class="text-sm font-semibold text-navy mb-1">Salary Structure (Monthly Allowances)</h4>
                                    <p class="text-xs text-gray-500 mb-4">Set or update monthly allowance amounts (leave 0 if not applicable).</p>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        @foreach($salaryComponents as $sc)
                                            <div>
                                                <label class="mb-1.5 block text-sm font-semibold text-gray-700" for="edit-comp-{{ $sc->id }}">{{ $sc->name }} (PKR)</label>
                                                <div class="relative">
                                                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm text-gray-500">Rs.</span>
                                                    <x-ui.input 
                                                        id="edit-comp-{{ $sc->id }}"
                                                        wire:model.blur="componentAmounts.{{ $sc->id }}"
                                                        type="text"
                                                        inputmode="numeric"
                                                        placeholder="0"
                                                        class="pl-10"
                                                        x-data
                                                        x-on:input="$el.value = $el.value.replace(/\D/g, '')"
                                                    />
                                                </div>
                                                @error('componentAmounts.'.$sc->id)
                                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <div class="flex items-center justify-between border-t border-gray-100 pt-5">
                                <button type="button" 
                                        wire:click="deleteEmployee" 
                                        wire:confirm="Are you sure you want to delete this employee? This action cannot be undone." 
                                        class="rounded-full border border-red-200 bg-red-50 px-5 py-2.5 text-sm font-semibold text-red-600 shadow-sm transition-colors hover:bg-red-100 hover:text-red-700">
                                    Delete Employee
                                </button>
                                <div class="flex items-center gap-3">
                                    <button type="button" wire:click="closeEmployeeModal" class="rounded-full border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 shadow-sm transition-colors hover:border-navy hover:text-navy">Cancel</button>
                                    <button type="submit" class="rounded-full bg-navy px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-navy-dark">Update Changes</button>
                                </div>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>
