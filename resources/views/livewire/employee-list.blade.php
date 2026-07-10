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
        <a wire:navigate href="{{ route('employees.create') }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-navy px-5 py-2.5 text-sm font-medium text-white transition-colors hover:bg-opacity-90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-navy">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z" />
            </svg>
            Add Employee
        </a>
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
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100" wire:loading.class="hidden" wire:target="search">
                    @forelse($employees as $employee)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="py-4 px-4">
                                <div class="flex items-center gap-3">
                                    <x-ui.avatar :name="$employee->full_name" class="shrink-0" />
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
                                    <button type="button" class="text-gray-400 hover:text-navy focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-navy rounded" aria-label="View {{ $employee->full_name }}" title="View">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </button>
                                    <button type="button" class="text-gray-400 hover:text-navy focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-navy rounded" aria-label="Edit {{ $employee->full_name }}" title="Edit">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center">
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
</div>
