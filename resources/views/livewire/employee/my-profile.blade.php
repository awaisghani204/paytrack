<div>

    <div class="px-4 sm:px-6 lg:px-8 py-8 w-full max-w-5xl mx-auto">
        <!-- 1. HEADER with Cropper -->
        <div x-data="imageCropper()">
            <link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet">
            <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>

            <x-portal.card class="mb-6 !p-8 relative">
                @if (session()->has('success_photo'))
                    <div class="absolute top-4 right-4 bg-emerald-50 border border-emerald-200 text-emerald-700 px-3 py-1.5 rounded-lg text-xs shadow-sm font-medium">
                        {{ session('success_photo') }}
                    </div>
                @endif
                @error('croppedImage')
                    <div class="absolute top-4 right-4 bg-red-50 border border-red-200 text-red-700 px-3 py-1.5 rounded-lg text-xs shadow-sm font-medium">
                        {{ $message }}
                    </div>
                @enderror
                
                <div class="flex items-center gap-6">
                    <div class="relative group">
                        @if($employee->profile_photo_url)
                            <img class="h-24 w-24 rounded-full bg-gray-100 object-cover border-4 border-portal-tint shadow-md" src="{{ $employee->profile_photo_url }}" alt="{{ $employee->full_name }}">
                        @else
                            <div class="h-24 w-24 rounded-full bg-portal-tint flex items-center justify-center text-portal font-bold text-4xl border-4 border-white shadow-md">
                                {{ substr($employee->full_name, 0, 1) }}
                            </div>
                        @endif
                        
                        <label for="photo-upload" class="absolute inset-0 bg-black/40 rounded-full flex flex-col items-center justify-center text-white opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer">
                            <svg class="w-6 h-6 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" /></svg>
                            <span class="text-[10px] font-bold uppercase tracking-wider">Change</span>
                        </label>
                        <input type="file" id="photo-upload" class="hidden" accept="image/png,image/jpeg,image/webp" @change="fileChosen">
                        
                        <div wire:loading wire:target="newProfilePhoto" class="absolute inset-0 bg-white/60 backdrop-blur-sm rounded-full flex items-center justify-center z-10">
                            <svg class="animate-spin h-6 w-6 text-portal" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        </div>
                    </div>
                    
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 tracking-tight">{{ $employee->full_name }}</h1>
                        <p class="text-sm font-medium text-gray-500 mt-1">
                            Employee ID: {{ $employee->employee_code }} • {{ $employee->department->name ?? 'No Dept' }} / {{ $employee->designation->title ?? 'No Designation' }}
                        </p>
                    </div>
                </div>
            </x-portal.card>

            <!-- Cropping Modal -->
            <div x-show="showCropper" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm" style="display: none;" x-cloak>
                <div class="bg-white rounded-3xl p-6 max-w-lg w-full shadow-2xl mx-4">
                    <h3 class="text-xl font-bold mb-4 text-gray-900">Crop Profile Picture</h3>
                    <div class="w-full max-h-96 overflow-hidden bg-gray-100 rounded-xl relative">
                        <img id="cropper-image" class="max-w-full block">
                    </div>
                    <div class="mt-6 flex justify-end gap-3">
                        <button type="button" @click="cancelCrop" class="px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-100 rounded-xl transition-colors">Cancel</button>
                        <button type="button" @click="saveCrop" class="px-5 py-2.5 text-sm font-semibold text-white bg-portal hover:bg-portal-dark rounded-xl transition-colors shadow-sm">Confirm & Save</button>
                    </div>
                </div>
            </div>
            
            <script>
                document.addEventListener('alpine:init', () => {
                    Alpine.data('imageCropper', () => ({
                        showCropper: false,
                        cropper: null,
                        fileChosen(event) {
                            let file = event.target.files[0];
                            if (!file) return;

                            let reader = new FileReader();
                            reader.onload = (e) => {
                                let imageElement = document.getElementById('cropper-image');
                                imageElement.src = e.target.result;
                                this.showCropper = true;

                                setTimeout(() => {
                                    if (this.cropper) {
                                        this.cropper.destroy();
                                    }
                                    this.cropper = new Cropper(imageElement, {
                                        aspectRatio: 1,
                                        viewMode: 1,
                                        background: false,
                                        autoCropArea: 1,
                                    });
                                }, 100);
                            };
                            reader.readAsDataURL(file);
                        },
                        cancelCrop() {
                            this.showCropper = false;
                            if (this.cropper) {
                                this.cropper.destroy();
                                this.cropper = null;
                            }
                            document.getElementById('photo-upload').value = '';
                        },
                        saveCrop() {
                            if (!this.cropper) return;
                            
                            let canvas = this.cropper.getCroppedCanvas({
                                width: 400,
                                height: 400,
                            });
                            
                            let base64 = canvas.toDataURL('image/png');
                            
                            this.$wire.set('croppedImage', base64);
                            this.$wire.saveCroppedImage().then(() => {
                                this.cancelCrop();
                            });
                        }
                    }));
                });
            </script>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <!-- 2. EMPLOYMENT DETAILS (read-only) -->
            <div class="xl:col-span-2 space-y-6">
                <x-portal.card>
                    <div class="mb-6 pb-4 border-b border-gray-100/60">
                        <h2 class="text-lg font-bold text-gray-900">Employment Details</h2>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-1">Full Name</p>
                            <p class="text-sm font-medium text-gray-900">{{ $employee->full_name }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-1">Employee ID</p>
                            <p class="text-sm font-medium text-gray-900">{{ $employee->employee_code }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-1">Department</p>
                            <p class="text-sm font-medium text-gray-900">{{ $employee->department->name ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-1">Designation</p>
                            <p class="text-sm font-medium text-gray-900">{{ $employee->designation->title ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-1">Join Date</p>
                            <p class="text-sm font-medium text-gray-900">{{ $employee->join_date ? $employee->join_date->format('M j, Y') : '-' }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-1">Monthly Salary</p>
                            <p class="text-sm font-medium text-gray-900">Rs. {{ number_format($employee->monthly_salary ?? 0) }}</p>
                        </div>
                        <div x-data="{ show: false }">
                            <p class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-1">CNIC Number</p>
                            <div class="flex items-center gap-3">
                                <p class="text-sm font-medium text-gray-900 font-mono" x-text="show ? '{{ $employee->cnic_number }}' : '•••••-•••••••-{{ substr($employee->cnic_number ?? '0', -1) }}'"></p>
                                <button type="button" @click="show = !show" class="text-xs font-semibold text-portal hover:text-portal-dark transition-colors">
                                    <span x-text="show ? 'Hide' : 'Show'"></span>
                                </button>
                            </div>
                        </div>
                    </div>

                    @if($employee->salaryComponents->count() > 0)
                        <div class="mt-8 pt-6 border-t border-gray-100/60">
                            <p class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-4">Salary Components & Allowances</p>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach($employee->salaryComponents as $empComponent)
                                    <div class="bg-gray-50/50 rounded-xl p-3 border border-gray-100 flex justify-between items-center">
                                        <span class="text-sm text-gray-600 font-medium">{{ $empComponent->salaryComponent->name }}</span>
                                        <span class="text-sm font-bold text-gray-900">Rs. {{ number_format($empComponent->amount) }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="mt-8 pt-4 border-t border-gray-100/60">
                        <p class="text-xs text-gray-400 text-center font-medium">To update any of these details, please contact your HR administrator.</p>
                    </div>
                </x-portal.card>
            </div>

            <!-- 3 & 4. CONTACT & PASSWORD (editable) -->
            <div class="space-y-6">
                <!-- Contact Information -->
                <x-portal.card>
                    <div class="mb-6 pb-4 border-b border-gray-100/60">
                        <h2 class="text-lg font-bold text-gray-900">Contact Information</h2>
                    </div>

                    @if (session()->has('success_contact'))
                        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl relative text-sm mb-6 shadow-sm font-medium">
                            {{ session('success_contact') }}
                        </div>
                    @endif

                    <form wire:submit="updateContactInfo" class="space-y-5">
                        <x-portal.input wire:model.blur="phoneNumber" id="phoneNumber" label="Phone Number" error="phoneNumber" placeholder="03XX-XXXXXXX" />

                        <div>
                            <label class="block text-sm font-semibold leading-6 text-gray-900">Email Address</label>
                            <div class="mt-2">
                                <div class="block w-full rounded-xl border-0 py-2.5 px-3 text-gray-500 bg-gray-50 shadow-sm ring-1 ring-inset ring-gray-200 sm:text-sm sm:leading-6">
                                    {{ auth()->user()->email }}
                                </div>
                            </div>
                            <p class="mt-2 text-xs text-gray-400 font-medium">Contact HR to update your email address.</p>
                        </div>

                        <div class="pt-2 flex justify-end">
                            <x-portal.button variant="primary" type="submit">Save Changes</x-portal.button>
                        </div>
                    </form>
                </x-portal.card>

                <!-- Change Password -->
                <x-portal.card x-data="{ showCurrent: false, showNew: false, showConfirm: false }">
                    <div class="mb-6 pb-4 border-b border-gray-100/60">
                        <h2 class="text-lg font-bold text-gray-900">Change Password</h2>
                    </div>

                    @if (session()->has('success_password'))
                        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl relative text-sm mb-6 shadow-sm font-medium">
                            {{ session('success_password') }}
                        </div>
                    @endif

                    <form wire:submit="changePassword" class="space-y-5">
                        <div class="relative">
                            <x-portal.input x-bind:type="showCurrent ? 'text' : 'password'" wire:model="currentPassword" id="currentPassword" label="Current Password" error="currentPassword" />
                            <button type="button" @click="showCurrent = !showCurrent" class="absolute right-3 top-9 text-gray-400 hover:text-gray-600">
                                <svg x-show="!showCurrent" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                <svg x-show="showCurrent" style="display: none;" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" /></svg>
                            </button>
                        </div>

                        <div class="relative">
                            <x-portal.input x-bind:type="showNew ? 'text' : 'password'" wire:model="newPassword" id="newPassword" label="New Password" error="newPassword" />
                            <button type="button" @click="showNew = !showNew" class="absolute right-3 top-9 text-gray-400 hover:text-gray-600">
                                <svg x-show="!showNew" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                <svg x-show="showNew" style="display: none;" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" /></svg>
                            </button>
                        </div>

                        <div class="relative">
                            <x-portal.input x-bind:type="showConfirm ? 'text' : 'password'" wire:model="newPasswordConfirmation" id="newPasswordConfirmation" label="Confirm New Password" error="newPasswordConfirmation" />
                            <button type="button" @click="showConfirm = !showConfirm" class="absolute right-3 top-9 text-gray-400 hover:text-gray-600">
                                <svg x-show="!showConfirm" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                <svg x-show="showConfirm" style="display: none;" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" /></svg>
                            </button>
                        </div>

                        <div class="pt-2 flex justify-end">
                            <x-portal.button variant="primary" type="submit">Update Password</x-portal.button>
                        </div>
                    </form>
                </x-portal.card>
            </div>
        </div>
    </div>
</div>
