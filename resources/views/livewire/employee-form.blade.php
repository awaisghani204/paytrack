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

                <div class="rounded-xl border border-gray-200 bg-gray-50/60 p-4">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-center gap-3">
                            <img id="employee-photo-preview" src="{{ $profilePhotoCropped ?: '' }}" alt="Preview" class="{{ $profilePhotoCropped ? '' : 'hidden' }} h-14 w-14 rounded-full object-cover ring-2 ring-navy/20 shadow-sm" />
                            <div id="employee-photo-fallback" class="{{ $profilePhotoCropped ? 'hidden' : '' }}">
                                <x-ui.avatar :name="$fullName ?: 'New Employee'" class="h-14 w-14" />
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-900">Profile Picture</p>
                                <p class="text-xs text-gray-500">Crop and adjust your headshot photo before saving.</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <input type="hidden" id="employeeProfilePhotoCropped" wire:model="profilePhotoCropped" />
                            <input type="file" id="employeeProfilePhotoFile" accept="image/png,image/jpeg,image/webp" class="hidden" onchange="window.employeePhotoCropper && window.employeePhotoCropper.openFile(this.files[0]); this.value='';" />
                            <button type="button" onclick="document.getElementById('employeeProfilePhotoFile').click();" class="inline-flex items-center justify-center rounded-full border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:border-navy hover:text-navy cursor-pointer">
                                Upload & Crop
                            </button>
                        </div>
                    </div>
                    @error('profilePhotoCropped')
                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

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
                        <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700">Email Address</label>
                        <x-ui.input wire:model.blur="email" id="email" type="email" placeholder="e.g. ahmad.hassan@company.com" :error="$errors->has('email')" />
                        @error('email')
                            <p id="email-error" class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div x-data="{ editEmployeeId: false }">
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="employeeId" class="block text-sm font-medium text-gray-700">Employee ID</label>
                            <button type="button" @click="editEmployeeId = !editEmployeeId" class="text-xs font-medium text-navy hover:underline focus:outline-none">
                                <span x-show="!editEmployeeId">Edit</span>
                                <span x-show="editEmployeeId" class="text-gray-500 hover:text-gray-700">Lock</span>
                            </button>
                        </div>
                        <x-ui.input 
                            wire:model.blur="employeeId" 
                            id="employeeId" 
                            name="employeeId" 
                            x-bind:readonly="!editEmployeeId" 
                            x-bind:class="!editEmployeeId ? 'bg-gray-50 text-gray-500 cursor-not-allowed opacity-80' : ''" 
                            aria-describedby="{{ $errors->has('employeeId') ? 'employeeId-error' : '' }}" 
                        />
                        <p x-show="!editEmployeeId" class="mt-1 text-[11px] text-gray-400">Auto-generated. Click 'Edit' to customize.</p>
                        @error('employeeId')
                            <p id="employeeId-error" class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- ROW 2 -->
                    <div>
                        <div>
                            <label for="departmentId" class="mb-1.5 block text-sm font-medium text-gray-700">Department</label>
                            <div class="relative">
                                <select wire:model.blur="departmentId" id="departmentId" aria-describedby="{{ $errors->has('departmentId') ? 'departmentId-error' : '' }}" class="w-full appearance-none rounded-md border bg-white px-3 py-2.5 text-sm text-gray-900 focus:border-navy focus:outline-none focus:ring-2 focus:ring-navy/20 [background-image:none] {{ $errors->has('departmentId') ? 'border-red-400' : 'border-gray-300' }}">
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
                    </div>

                    <div>
                        <label for="designationId" class="mb-1.5 block text-sm font-medium text-gray-700">Designation</label>
                        <div class="relative">
                            <select wire:model.blur="designationId" id="designationId" aria-describedby="{{ $errors->has('designationId') ? 'designationId-error' : '' }}" class="w-full appearance-none rounded-md border bg-white px-3 py-2.5 text-sm text-gray-900 focus:border-navy focus:outline-none focus:ring-2 focus:ring-navy/20 [background-image:none] {{ $errors->has('designationId') ? 'border-red-400' : 'border-gray-300' }}">
                                <option value="">Select Designation</option>
                                @foreach($designations as $designation)
                                    <option value="{{ $designation->id }}">{{ $designation->title }}</option>
                                @endforeach
                            </select>
                            <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 pointer-events-none text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                            </svg>
                        </div>
                        @error('designationId')
                            <p id="designationId-error" class="mt-1 text-xs text-red-600">{{ $message }}</p>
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

                    <!-- ROW 3 -->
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
                    <div>
                        <label for="joinDate" class="mb-1.5 block text-sm font-medium text-gray-700">Join Date</label>
                        <div class="relative">
                            <input type="date" wire:model.blur="joinDate" id="joinDate" max="{{ now()->format('Y-m-d') }}" aria-describedby="{{ $errors->has('joinDate') ? 'joinDate-error' : '' }}" class="w-full rounded-md border bg-white px-3 py-2.5 text-sm text-gray-900 focus:border-navy focus:outline-none focus:ring-2 focus:ring-navy/20 {{ $errors->has('joinDate') ? 'border-red-400' : 'border-gray-300' }}" />
                        </div>
                        @error('joinDate')
                            <p id="joinDate-error" class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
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

                    <!-- ROW 5: Wi-Fi / Device ID & Shift -->
                    <div>
                        <label for="androidId" class="mb-1.5 block text-sm font-medium text-gray-700">
                            Android ID (Automated Wi-Fi Attendance)
                        </label>
                        <x-ui.input 
                            wire:model.blur="androidId" 
                            id="androidId" 
                            name="androidId" 
                            placeholder="e.g. 9774d56d682e549c" 
                            aria-describedby="{{ $errors->has('androidId') ? 'androidId-error' : '' }}" 
                        />
                        <p class="mt-1 text-xs text-gray-500">Optional. 64-bit Android ID for auto Wi-Fi check-in.</p>
                        @error('androidId')
                            <p id="androidId-error" class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="shiftId" class="mb-1.5 block text-sm font-medium text-gray-700">Employee Shift</label>
                        <div class="relative">
                            <select wire:model.blur="shiftId" id="shiftId" aria-describedby="{{ $errors->has('shiftId') ? 'shiftId-error' : '' }}" class="w-full appearance-none rounded-md border bg-white px-3 py-2.5 text-sm text-gray-900 focus:border-navy focus:outline-none focus:ring-2 focus:ring-navy/20 {{ $errors->has('shiftId') ? 'border-red-400' : 'border-gray-300' }}">
                                <option value="">Select Shift (Default: 8 hrs)</option>
                                @foreach($shifts as $shift)
                                    <option value="{{ $shift->id }}">{{ $shift->name }} ({{ $shift->formatted_timing }})</option>
                                @endforeach
                            </select>
                            <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 pointer-events-none text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                            </svg>
                        </div>
                        <p class="mt-1 text-xs text-gray-500">Assigned work shift for attendance targets.</p>
                        @error('shiftId')
                            <p id="shiftId-error" class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- SALARY STRUCTURE SECTION -->
                @if($salaryComponents && $salaryComponents->isNotEmpty())
                <div class="pt-5 mt-2 border-t border-gray-100">
                    <h3 class="text-sm font-semibold text-navy">Salary Structure (Monthly Allowances)</h3>
                    <p class="text-xs text-gray-500 mb-3">Optional — leave any field blank if not applicable.</p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($salaryComponents as $salaryComponent)
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-gray-700">{{ $salaryComponent->name }} (PKR)</label>
                                <div class="relative">
                                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm text-gray-500">Rs.</span>
                                    <x-ui.input 
                                        name="componentAmounts.{{ $salaryComponent->id }}"
                                        wire:model.blur="componentAmounts.{{ $salaryComponent->id }}" 
                                        type="text" 
                                        inputmode="numeric" 
                                        placeholder="0" 
                                        class="pl-10" 
                                        x-data
                                        x-on:input="$el.value = $el.value.replace(/\D/g, '')"
                                    />
                                </div>
                                @error('componentAmounts.'.$salaryComponent->id)
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif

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

    <div id="employeePhotoCropModal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-900/70 p-4">
        <div class="w-full max-w-3xl overflow-hidden rounded-2xl bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
                <h3 class="text-lg font-semibold text-gray-900">Crop Profile Photo</h3>
                <button type="button" onclick="window.employeePhotoCropper && window.employeePhotoCropper.close();" class="rounded-full p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-600" aria-label="Close">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
            <div class="space-y-4 p-5">
                <div class="max-h-[60vh] overflow-hidden rounded-xl bg-gray-100">
                    <img id="employeeCropImage" alt="Crop area" class="max-h-[60vh] w-full object-contain" />
                </div>
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-3">
                        <button type="button" onclick="window.employeePhotoCropper && window.employeePhotoCropper.zoom(-0.1);" class="rounded-full border border-gray-300 px-3 py-1.5 text-sm font-medium text-gray-700">-</button>
                        <input id="employeeZoomRange" type="range" min="1" max="300" value="100" class="w-48" />
                        <button type="button" onclick="window.employeePhotoCropper && window.employeePhotoCropper.zoom(0.1);" class="rounded-full border border-gray-300 px-3 py-1.5 text-sm font-medium text-gray-700">+</button>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="window.employeePhotoCropper && window.employeePhotoCropper.close();" class="rounded-full border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700">Cancel</button>
                        <button type="button" onclick="window.employeePhotoCropper && window.employeePhotoCropper.confirm();" class="rounded-full bg-navy px-4 py-2 text-sm font-semibold text-white">Confirm</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            if (window.employeePhotoCropperBooted) {
                return;
            }
            window.employeePhotoCropperBooted = true;

            const ensureCropper = () => {
                if (window.Cropper) return Promise.resolve();
                return new Promise((resolve) => {
                    const css = document.createElement('link');
                    css.rel = 'stylesheet';
                    css.href = 'https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.css';
                    document.head.appendChild(css);

                    const script = document.createElement('script');
                    script.src = 'https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.js';
                    script.onload = resolve;
                    document.head.appendChild(script);
                });
            };

        const outputInput = document.getElementById('employeeProfilePhotoCropped');
        const preview = document.getElementById('employee-photo-preview');
        const fallback = document.getElementById('employee-photo-fallback');

        let cropper = null;
        let objectUrl = null;

        window.employeePhotoCropper = {
            openFile(file) {
                if (!file) return;
                ensureCropper().then(() => {
                    if (objectUrl) {
                        URL.revokeObjectURL(objectUrl);
                    }
                    objectUrl = URL.createObjectURL(file);
                    
                    const imageEl = document.getElementById('employeeCropImage');
                    const modal = document.getElementById('employeePhotoCropModal');
                    const zoomRange = document.getElementById('employeeZoomRange');
                    
                    if (!imageEl || !modal) return;
                    
                    imageEl.src = objectUrl;
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');

                    setTimeout(() => {
                        if (cropper) {
                            cropper.destroy();
                        }
                        cropper = new window.Cropper(imageEl, {
                            aspectRatio: 1,
                            viewMode: 1,
                            dragMode: 'move',
                            autoCropArea: 1,
                            responsive: true,
                            background: false,
                        });
                        if (zoomRange) zoomRange.value = 100;
                    }, 30);
                });
            },
            zoom(delta) {
                if (!cropper) return;
                cropper.zoom(delta);
            },
            close() {
                const modal = document.getElementById('employeePhotoCropModal');
                if (modal) {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                }
                if (cropper) {
                    cropper.destroy();
                    cropper = null;
                }
                if (objectUrl) {
                    URL.revokeObjectURL(objectUrl);
                    objectUrl = null;
                }
            },
            confirm() {
                if (!cropper) return;
                const outputInput = document.getElementById('employeeProfilePhotoCropped');
                const preview = document.getElementById('employee-photo-preview');
                const fallback = document.getElementById('employee-photo-fallback');
                
                const canvas = cropper.getCroppedCanvas({ width: 480, height: 480, imageSmoothingQuality: 'high' });
                const dataUrl = canvas.toDataURL('image/jpeg', 0.92);
                
                if (outputInput) {
                    outputInput.value = dataUrl;
                    outputInput.dispatchEvent(new Event('input', { bubbles: true }));
                }
                
                if (preview) {
                    preview.src = dataUrl;
                    preview.classList.remove('hidden');
                }
                
                if (fallback) {
                    fallback.classList.add('hidden');
                }
                this.close();
            }
        };

        document.addEventListener('input', (e) => {
            if (e.target && e.target.id === 'employeeZoomRange') {
                if (!cropper) return;
                const ratio = parseInt(e.target.value, 10) / 100;
                cropper.zoomTo(ratio);
            }
        });
    })();
</script>
</div>
