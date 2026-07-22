<div>
    <!-- TOP SELECTOR (Always visible if there's any history) -->
    @if(isset($availablePeriods) && $availablePeriods->isNotEmpty())
        <div class="mb-4 flex items-center gap-3 bg-white p-3 rounded-full border border-gray-100 shadow-sm inline-flex">
            <span class="text-sm font-medium text-gray-500">Select Pay Period:</span>
            <div class="relative inline-flex items-center gap-1.5">
                <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <select wire:model.live="selectedPeriod" class="border-none bg-transparent text-sm font-semibold text-gray-700 focus:ring-0 cursor-pointer py-1 pl-1 pr-6">
                    @foreach($availablePeriods as $period)
                        <option value="{{ $period['value'] }}">{{ $period['label'] }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    @else
        <div class="mb-4 flex items-center gap-3 bg-white p-3 rounded-full border border-gray-100 shadow-sm inline-flex">
            <span class="text-sm font-medium text-gray-500">Current Period:</span>
            <span class="text-sm font-semibold text-gray-700">{{ \Carbon\Carbon::createFromFormat('Y-m', $selectedPeriod)->format('F Y') }}</span>
        </div>
    @endif

    @if(!$payrollRun)
        <div class="flex flex-col items-center justify-center py-20 bg-white rounded-xl shadow-sm border border-gray-100">
            <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
            </svg>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No Active Payroll Run</h3>
            <p class="text-gray-500 mb-6 text-sm text-center max-w-sm">No payroll run found for {{ \Carbon\Carbon::createFromFormat('Y-m', $selectedPeriod)->format('F Y') }}.</p>
            
            <form action="{{ route('payroll.run') }}" method="POST">
                @csrf
                <input type="hidden" name="month" value="{{ $selectedPeriod }}">
                <x-ui.button type="submit" variant="primary">Initialize Payroll for {{ \Carbon\Carbon::createFromFormat('Y-m', $selectedPeriod)->format('F Y') }}</x-ui.button>
            </form>
        </div>
    @else
        <!-- 1. SUB-HEADER ROW -->
        <div class="flex items-start justify-between mb-6">
            <div>
                <h1 class="text-xl font-bold text-navy">Monthly Disbursals</h1>
                <p class="text-sm text-gray-500 mt-1">Review and generate employee payslips for the current cycle.</p>
            </div>
            <div>
                <x-ui.button variant="primary" wire:click="generateAllPayslips" wire:loading.attr="disabled" wire:target="generateAllPayslips" :disabled="!$payrollRun->isEditable()">
                    <svg wire:loading.remove wire:target="generateAllPayslips" class="w-4 h-4 mr-2 -ml-1 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    <svg wire:loading wire:target="generateAllPayslips" class="animate-spin w-4 h-4 mr-2 -ml-1 inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    {{ $payrollRun->isEditable() ? 'Generate All Payslips' : 'Payslips Generated' }}
                </x-ui.button>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-4 bg-green-50 text-green-700 px-4 py-3 rounded-md text-sm">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-4 bg-red-50 text-red-700 px-4 py-3 rounded-md text-sm">
                {{ session('error') }}
            </div>
        @endif

        <!-- 2. TOOLBAR ROW -->
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-3 relative z-20">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search employees..." class="pl-10 block w-full rounded-full border-gray-300 shadow-sm focus:border-navy focus:ring-navy sm:text-sm h-[38px] transition-colors">
                </div>
                
                <div x-data="{ open: false }" @click.outside="open = false" class="relative">
                    <button @click="open = !open" type="button" class="inline-flex items-center justify-center rounded-full border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 h-[38px] transition-colors">
                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                        Filters
                    </button>
                    
                    <div x-show="open" style="display: none;" x-transition class="absolute left-0 z-50 mt-2 w-56 origin-top-left rounded-xl bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none p-3">
                        <label class="block text-xs font-medium text-gray-700 mb-1">Department</label>
                        <select wire:model.live="departmentFilter" class="mt-1 block w-full rounded-md border-gray-300 text-sm focus:border-navy focus:ring-navy">
                            <option value="">All Departments</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="text-sm text-gray-500">
                Showing {{ $payslips->total() }} Employees
            </div>
        </div>

        <!-- 3. PAYSLIP TABLE CARD -->
        <x-ui.card class="overflow-hidden mb-6 p-0 border-0 shadow-sm ring-1 ring-black/5 rounded-xl">
            @if(!$payrollRun->isEditable())
                <div class="bg-gray-50 border-b border-gray-200 px-4 py-3 flex items-center justify-center gap-2 text-sm text-gray-500">
                    <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                    <strong>Read-only</strong> — this payroll cycle is closed.
                </div>
            @endif
            @if($payslips->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Employee Name</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Base Salary</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deductions</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Overtime</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Net Salary (PKR)</th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($payslips as $payslip)
                                <tr x-data="{ expanded: false }">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10">
                                                <x-ui.avatar :name="$payslip->employee->full_name" :src="$payslip->employee?->profile_photo_url" class="h-10 w-10" />
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-semibold text-gray-900">{{ $payslip->employee->full_name }}</div>
                                                <div class="text-xs text-gray-500">{{ $payslip->employee->designation?->title ?? $payslip->employee->department->name }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-700">Rs. {{ number_format($payslip->base_salary) }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($payslip->deductions > 0)
                                            <div class="text-sm font-semibold text-red-600">- Rs. {{ number_format($payslip->deductions) }}</div>
                                            <div class="text-xs text-gray-400">{{ $payslip->absences_count }} Absence(s)</div>
                                        @else
                                            <div class="text-sm text-gray-400">Rs. 0</div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap" x-data="{ editing: false, hrs: {{ $payslip->overtime_hours }}, amt: {{ $payslip->overtime_amount }} }">
                                        @if($payslip->overtime_amount > 0)
                                            <div class="text-sm font-semibold text-green-600" x-show="!editing">
                                                + Rs. {{ number_format($payslip->overtime_amount) }}
                                                @if($payrollRun->isEditable())
                                                    <button @click="editing = true" class="ml-1 text-gray-400 hover:text-navy inline-flex align-middle">
                                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                                    </button>
                                                @endif
                                            </div>
                                        @else
                                            <div class="text-sm text-gray-400" x-show="!editing">
                                                Rs. 0
                                                @if($payrollRun->isEditable())
                                                    <button @click="editing = true" class="ml-1 text-gray-400 hover:text-navy inline-flex align-middle">
                                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                                    </button>
                                                @endif
                                            </div>
                                        @endif
                                        
                                        @if($payrollRun->isEditable())
                                            <div x-show="editing" style="display: none;" class="flex items-center gap-2 mt-1">
                                                <input type="number" x-model="hrs" class="w-16 rounded-full border-gray-300 text-xs py-1 px-2.5 focus:ring-navy focus:border-navy" placeholder="Hrs">
                                                <input type="number" x-model="amt" class="w-24 rounded-full border-gray-300 text-xs py-1 px-2.5 focus:ring-navy focus:border-navy" placeholder="Amount">
                                                <button @click="$wire.updateOvertime({{ $payslip->id }}, hrs, amt); editing = false;" class="text-green-600 hover:text-green-800">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                                </button>
                                                <button @click="editing = false; hrs = {{ $payslip->overtime_hours }}; amt = {{ $payslip->overtime_amount }}" class="text-gray-400 hover:text-gray-600">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                                </button>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-2">
                                            <span class="text-sm font-bold text-navy">Rs. {{ number_format($payslip->net_pay) }}</span>
                                            @if($payslip->manual_adjustment != 0)
                                                <svg class="w-4 h-4 text-amber-500" title="Adjusted: {{ $payslip->adjustment_note }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            @endif
                                            <button @click="expanded = !expanded" class="text-gray-400 hover:text-navy focus:outline-none">
                                                <svg x-show="!expanded" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                                                <svg x-show="expanded" class="w-4 h-4" style="display: none;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" /></svg>
                                            </button>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="flex items-center justify-end gap-3">
                                            @if($payrollRun->isEditable())
                                                <button wire:click="openAdjustment({{ $payslip->id }})" class="text-xs text-navy hover:underline">Adjust</button>
                                            @endif
                                            
                                            @if($payslip->pdf_path)
                                                <a href="{{ route('payroll.payslip.show', $payslip->id) }}" target="_blank" class="text-blue-600 hover:text-blue-900 inline-flex items-center gap-1" title="View Payslip" aria-label="View Payslip">
                                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                </a>
                                            @else
                                                <span class="text-gray-300" title="Not yet generated">
                                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                    </svg>
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                
                                <tr x-show="expanded" style="display: none;" class="bg-gray-50/80">
                                    <td colspan="6" class="px-6 py-4">
                                        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-sm">
                                            <div>
                                                <div class="text-gray-500 font-medium mb-2">Earnings</div>
                                                <div class="space-y-1">
                                                    <div class="flex justify-between">
                                                        <span class="text-gray-600">Base Salary:</span>
                                                        <span class="text-gray-900 font-medium">Rs. {{ number_format($payslip->base_salary) }}</span>
                                                    </div>
                                                    @foreach($payslip->components as $component)
                                                        @if($component->type === 'earning')
                                                            <div class="flex justify-between">
                                                                <span class="text-gray-600">{{ $component->name }}:</span>
                                                                <span class="text-green-600 font-medium">+ Rs. {{ number_format($component->amount) }}</span>
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                    @if($payslip->overtime_amount > 0)
                                                        <div class="flex justify-between">
                                                            <span class="text-gray-600">Overtime:</span>
                                                            <span class="text-green-600 font-medium">+ Rs. {{ number_format($payslip->overtime_amount) }}</span>
                                                        </div>
                                                    @endif
                                                    @if($payslip->manual_adjustment > 0)
                                                        <div class="flex justify-between">
                                                            <span class="text-gray-600">Adjustment:</span>
                                                            <span class="text-green-600 font-medium">+ Rs. {{ number_format($payslip->manual_adjustment) }}</span>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                            <div>
                                                <div class="text-gray-500 font-medium mb-2">Deductions</div>
                                                <div class="space-y-1">
                                                    @if($payslip->deductions > 0)
                                                        <div class="flex justify-between">
                                                            <span class="text-gray-600">Attendance:</span>
                                                            <span class="text-red-600 font-medium">- Rs. {{ number_format($payslip->deductions) }}</span>
                                                        </div>
                                                    @endif
                                                    @foreach($payslip->components as $component)
                                                        @if($component->type === 'deduction')
                                                            <div class="flex justify-between">
                                                                <span class="text-gray-600">{{ $component->name }}:</span>
                                                                <span class="text-red-600 font-medium">- Rs. {{ number_format($component->amount) }}</span>
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                    @if($payslip->manual_adjustment < 0)
                                                        <div class="flex justify-between">
                                                            <span class="text-gray-600">Adjustment:</span>
                                                            <span class="text-red-600 font-medium">- Rs. {{ number_format(abs($payslip->manual_adjustment)) }}</span>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="md:col-span-2 flex flex-col justify-end">
                                                <div class="flex justify-between items-center border-t border-gray-200 pt-2 mt-2">
                                                    <span class="text-gray-700 font-bold">Net Pay:</span>
                                                    <span class="text-lg font-bold text-navy">Rs. {{ number_format($payslip->net_pay) }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                
                                @if($adjustingPayslipId === $payslip->id)
                                <tr class="bg-amber-50/50">
                                    <td colspan="6" class="px-6 py-4">
                                        <div class="bg-white rounded-lg border border-amber-200 p-4 shadow-sm">
                                            <h4 class="text-sm font-semibold text-gray-900 mb-1">Adjust Net Pay — {{ $payslip->employee->full_name }}</h4>
                                            <p class="text-xs text-gray-500 mb-4">This is separate from the automatic attendance-based deduction (currently Rs. {{ number_format($payslip->deductions) }}). Use this only for one-off corrections or waivers.</p>
                                            
                                            <div class="flex flex-col md:flex-row gap-4 items-start">
                                                <div class="w-full md:w-1/3">
                                                    <label class="block text-xs font-medium text-gray-700 mb-1">Adjustment Amount (Rs.)</label>
                                                    <x-ui.input wire:model="adjustmentAmount" type="number" placeholder="e.g. -2000 or 2000" />
                                                    <p class="mt-1 text-[10px] text-gray-400">Negative deducts further, positive adds back.</p>
                                                    @error('adjustmentAmount') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                                                </div>
                                                <div class="w-full md:w-2/3">
                                                    <label class="block text-xs font-medium text-gray-700 mb-1">Reason</label>
                                                    <x-ui.input wire:model="adjustmentNote" placeholder="e.g. Waived late deduction — approved by manager" />
                                                    @error('adjustmentNote') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            
                                            <div class="mt-4 flex justify-end gap-2">
                                                <x-ui.button variant="secondary" wire:click="cancelAdjustment">Cancel</x-ui.button>
                                                <x-ui.button variant="primary" wire:click="saveAdjustment">Save Adjustment</x-ui.button>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4 bg-white border-t border-gray-200">
                    {{ $payslips->links(data: ['scrollTo' => false]) }}
                </div>
            @else
                <div class="py-12 text-center text-sm text-gray-500 bg-white">
                    No employees found for this payroll cycle.
                </div>
            @endif
        </x-ui.card>

        <!-- 4. BOTTOM STAT CARDS ROW -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-5 mt-6 mb-8">
            <div class="bg-navy text-white rounded-xl p-5 shadow-sm">
                <h4 class="text-xs uppercase tracking-wide text-blue-200 mb-1">TOTAL DISBURSEMENT</h4>
                <div class="text-2xl font-bold">Rs. {{ number_format($totalDisbursement) }}</div>
            </div>
            
            <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
                <h4 class="text-xs uppercase tracking-wide text-gray-500 mb-1">TOTAL DEDUCTIONS</h4>
                <div class="text-2xl font-bold text-red-600">Rs. {{ number_format($totalDeductions) }}</div>
                <p class="text-xs text-gray-400 mt-1">Absence recovery for {{ $employeesWithDeductions }} employees</p>
            </div>
            
            <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
                <h4 class="text-xs uppercase tracking-wide text-gray-500 mb-1">OVERTIME PAID</h4>
                <div class="text-2xl font-bold text-green-600">Rs. {{ number_format($totalOvertimePaid) }}</div>
                <p class="text-xs text-gray-400 mt-1">{{ $totalOvertimeHours }} total overtime hours logged</p>
            </div>
            
            <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 flex flex-col justify-center">
                <h4 class="text-xs uppercase tracking-wide text-gray-500 mb-1">STATUS</h4>
                <div class="flex items-center gap-2 mb-2">
                    <span class="w-2.5 h-2.5 rounded-full {{ $payrollRun->status === 'completed' ? 'bg-green-500' : ($payrollRun->status === 'processing' ? 'bg-amber-500' : 'bg-gray-400') }}"></span>
                    <span class="font-bold text-gray-900">{{ ucfirst($payrollRun->status ?? 'Not Started') }}</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-1.5 mb-1.5">
                    <div class="bg-green-500 h-1.5 rounded-full" style="width: {{ $generationPercent }}%"></div>
                </div>
                <p class="text-xs text-gray-500">{{ $generationPercent }}% generated</p>
            </div>
        </div>

        <!-- 5. PAGE FOOTER BAR -->
        <div class="border-t border-gray-200 px-2 py-4 flex flex-col md:flex-row items-center justify-between text-xs text-gray-500 mt-auto">
            <div>
                &copy; {{ date('Y') }} PayTrack Systems. All calculations comply with FBR and Provincial Labor Laws.
            </div>
            <div class="flex items-center gap-4 mt-3 md:mt-0">
                <!-- // TODO: Future features, stubbed for now -->
                <a href="#" class="hover:text-navy">Compliance Reports</a>
                <a href="#" class="hover:text-navy">Tax Declarations</a>
                <a href="#" class="hover:text-navy">Download Audit Log</a>
            </div>
        </div>
    @endif
</div>
