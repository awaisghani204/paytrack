<div>
    <x-ui.card class="max-w-3xl mx-auto p-0 sm:p-0">
        <!-- SECTION 1: Header Block -->
        <div class="bg-gray-50/50 px-6 pt-6 pb-4 border-b border-gray-100 rounded-t-xl mb-6">
            <h2 class="text-base font-bold text-navy">Employee Information</h2>
            <p class="text-sm text-gray-500 mt-1">Provide the necessary details to register a new team member in the payroll system.</p>
        </div>

        <!-- SECTION 2: Form Body -->
        <div class="px-6 pb-6">
            <form wire:submit="save" novalidate class="space-y-5">
                
                @if($formError)
                    <div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-md p-3 mb-4">
                        {{ $formError }}
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- ROW 1 -->
                    <div>
                        <label for="fullName" class="mb-1.5 block text-sm font-medium text-gray-700">Full Name</label>
                        <x-ui.input wire:model.blur="fullName" id="fullName" name="fullName" placeholder="e.g. Ahmad Hassan" aria-describedby="{{ $errors->has('fullName') ? 'fullName-error' : '' }}" />
                        @error('fullName')
                            <p id="fullName-error" class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="employeeId" class="mb-1.5 block text-sm font-medium text-gray-700">Employee ID</label>
                        <x-ui.input wire:model.blur="employeeId" id="employeeId" name="employeeId" aria-describedby="{{ $errors->has('employeeId') ? 'employeeId-error' : '' }}" />
                        @error('employeeId')
                            <p id="employeeId-error" class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- ROW 2 -->
                    <div>
                        <label for="departmentId" class="mb-1.5 block text-sm font-medium text-gray-700">Department</label>
                        <div class="relative">
                            <select wire:model.blur="departmentId" id="departmentId" aria-describedby="{{ $errors->has('departmentId') ? 'departmentId-error' : '' }}" class="w-full appearance-none rounded-md border bg-white px-3 py-2.5 text-sm text-gray-900 focus:border-navy focus:outline-none focus:ring-2 focus:ring-navy/20 {{ $errors->has('departmentId') ? 'border-red-400' : 'border-gray-300' }}">
                                <option value="">Select Department</option>
                                @foreach($departments as $department)
                                    <option value="{{ $department->id }}">{{ $department->name }}</option>
                                @endforeach
                            </select>
                            <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 pointer-events-none text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                            </svg>
                        </div>
                        @error('departmentId')
                            <p id="departmentId-error" class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="joinDate" class="mb-1.5 block text-sm font-medium text-gray-700">Join Date</label>
                        <div class="relative">
                            <input type="date" wire:model.blur="joinDate" id="joinDate" max="{{ now()->format('Y-m-d') }}" aria-describedby="{{ $errors->has('joinDate') ? 'joinDate-error' : '' }}" class="w-full rounded-md border bg-white px-3 py-2.5 text-sm text-gray-900 focus:border-navy focus:outline-none focus:ring-2 focus:ring-navy/20 {{ $errors->has('joinDate') ? 'border-red-400' : 'border-gray-300' }}" />
                        </div>
                        @error('joinDate')
                            <p id="joinDate-error" class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- ROW 3 -->
                    <div>
                        <label for="monthlySalary" class="mb-1.5 block text-sm font-medium text-gray-700">Monthly Base Salary (PKR)</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm text-gray-500">Rs.</span>
                            <!-- We strip non-digits for livewire, but visually format. We can just use an Alpine x-on:input to format, and keep a clean wire:model -->
                            <x-ui.input 
                                wire:model.blur="monthlySalary" 
                                id="monthlySalary" 
                                name="monthlySalary" 
                                type="text" 
                                inputmode="numeric" 
                                placeholder="50,000" 
                                class="pl-10" 
                                aria-describedby="{{ $errors->has('monthlySalary') ? 'monthlySalary-error' : '' }}" 
                                x-data 
                                x-on:input="$el.value = $el.value.replace(/\D/g, '').replace(/\B(?=(\d{3})+(?!\d))/g, ',')" 
                            />
                        </div>
                        @error('monthlySalary')
                            <p id="monthlySalary-error" class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phoneNumber" class="mb-1.5 block text-sm font-medium text-gray-700">Phone Number</label>
                        <x-ui.input 
                            wire:model.blur="phoneNumber" 
                            id="phoneNumber" 
                            name="phoneNumber" 
                            type="tel" 
                            placeholder="03XX-XXXXXXX" 
                            aria-describedby="{{ $errors->has('phoneNumber') ? 'phoneNumber-error' : '' }}" 
                            x-data
                            x-on:input="$el.value = $el.value.replace(/\D/g,'').replace(/(\d{4})(\d{1,7})/,'$1-$2').slice(0,12)" 
                        />
                        @error('phoneNumber')
                            <p id="phoneNumber-error" class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- ROW 4 -->
                    <div class="col-span-1 md:col-span-2">
                        <label for="cnicNumber" class="mb-1.5 block text-sm font-medium text-gray-700">CNIC Number</label>
                        <x-ui.input 
                            wire:model.blur="cnicNumber" 
                            id="cnicNumber" 
                            name="cnicNumber" 
                            placeholder="00000-0000000-0" 
                            aria-describedby="{{ $errors->has('cnicNumber') ? 'cnicNumber-error' : '' }}" 
                            x-data
                            x-on:input="$el.value = $el.value.replace(/\D/g,'').replace(/(\d{5})(\d{1,7})(\d{0,1})/,'$1-$2-$3').slice(0,15)" 
                        />
                        <p class="mt-1 text-xs text-gray-400">Format: 5 digits - 7 digits - 1 digit</p>
                        @error('cnicNumber')
                            <p id="cnicNumber-error" class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- FOOTER -->
                <div class="flex justify-end gap-3 pt-5 mt-2 border-t border-gray-100">
                    <button 
                        type="button" 
                        x-data 
                        x-on:click="if ((@js($fullName) || @js($cnicNumber) || @js($phoneNumber)) && !confirm('You have unsaved changes. Discard them?')) { return; } window.location.href = '{{ route('employees.index') }}'" 
                        class="inline-flex w-auto items-center justify-center gap-2 rounded-md bg-white text-navy border border-navy hover:bg-gray-50 px-4 py-2.5 text-sm font-medium transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-navy disabled:cursor-not-allowed disabled:opacity-70"
                    >
                        Cancel
                    </button>

                    <button 
                        type="submit" 
                        wire:loading.attr="disabled" 
                        wire:target="save"
                        class="inline-flex w-auto items-center justify-center gap-2 rounded-md bg-navy text-white hover:bg-navy-dark px-4 py-2.5 text-sm font-medium transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-navy disabled:cursor-not-allowed disabled:opacity-70"
                    >
                        <span wire:loading.remove wire:target="save">Save Employee</span>
                        <span wire:loading wire:target="save" class="flex items-center gap-2">
                            <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Saving&hellip;
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </x-ui.card>
</div>
