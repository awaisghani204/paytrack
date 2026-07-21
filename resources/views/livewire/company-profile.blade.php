<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Settings') }}
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
        <x-layout.settings-nav />

        <x-ui.card class="max-w-3xl">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Company Profile</h3>

            @if (session()->has('success'))
                <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <form wire:submit="save">
                <div class="space-y-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Company Name</label>
                        <input type="text" id="name" wire:model="name" class="mt-1 block w-full rounded-full border-gray-300 shadow-sm focus:border-navy focus:ring-navy sm:text-sm px-4">
                        @error('name') <span class="mt-1 text-sm text-red-600">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="workingDaysPerMonth" class="block text-sm font-medium text-gray-700">Working Days per Month</label>
                        <input type="number" id="workingDaysPerMonth" wire:model="workingDaysPerMonth" min="1" max="31" class="mt-1 block w-full md:w-1/3 rounded-full border-gray-300 shadow-sm focus:border-navy focus:ring-navy sm:text-sm px-4">
                        <p class="mt-2 text-sm text-gray-500">
                            Used to calculate daily salary deductions for unpaid absences. Changing this only affects FUTURE payroll runs — already generated payslips are not recalculated.
                        </p>
                        @error('workingDaysPerMonth') <span class="mt-1 text-sm text-red-600">{{ $message }}</span> @enderror
                    </div>

                    <div class="pt-4 flex justify-end">
                        <button type="submit" class="inline-flex justify-center rounded-full border border-transparent bg-navy py-2 px-5 text-sm font-medium text-white shadow-sm hover:bg-navy-dark focus:outline-none focus:ring-2 focus:ring-navy focus:ring-offset-2 disabled:opacity-50 transition-colors" wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="save">Save Changes</span>
                            <span wire:loading wire:target="save">Saving...</span>
                        </button>
                    </div>
                </div>
            </form>
        </x-ui.card>
    </div>
</div>
