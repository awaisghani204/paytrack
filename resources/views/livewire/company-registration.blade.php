<div>
    {{-- 1. Logo --}}
    <div class="mb-8 flex justify-center">
        <x-logo />
    </div>

    {{-- 2. Card --}}
    <div class="mx-auto w-full max-w-[480px] rounded-xl border border-gray-200 bg-white p-8 shadow-card">

        {{-- Header --}}
        <div class="text-center">
            <h1 class="text-xl font-bold text-gray-900">Create a New Workspace</h1>
            <p class="mt-1 text-sm text-gray-500">Set up PayTrack for your company</p>
        </div>

        {{-- Form --}}
        <form wire:submit="openAuthModal" class="mt-6 space-y-5">
            
            <div class="rounded-md bg-blue-50 p-4 mb-4">
                <h3 class="text-sm font-semibold text-blue-800">Company Details</h3>
            </div>

            {{-- Company Name --}}
            <div>
                <label for="companyName" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-gray-700">
                    Company Name
                </label>
                <x-ui.input
                    id="companyName"
                    name="companyName"
                    wire:model="companyName"
                    type="text"
                    placeholder="Acme Corporation"
                    autofocus
                />
                @error('companyName')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="rounded-md bg-blue-50 p-4 mb-4 mt-6">
                <h3 class="text-sm font-semibold text-blue-800">Admin Account</h3>
            </div>

            {{-- Admin Name --}}
            <div>
                <label for="adminName" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-gray-700">
                    Your Full Name
                </label>
                <x-ui.input
                    id="adminName"
                    name="adminName"
                    wire:model="adminName"
                    type="text"
                    placeholder="John Doe"
                />
                @error('adminName')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Admin Email --}}
            <div>
                <label for="adminEmail" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-gray-700">
                    Work Email address
                </label>
                <x-ui.input
                    id="adminEmail"
                    name="adminEmail"
                    wire:model="adminEmail"
                    type="email"
                    placeholder="john@acme.com"
                />
                @error('adminEmail')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div>
                <label for="password" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-gray-700">
                    Password
                </label>
                <x-ui.input
                    id="password"
                    name="password"
                    wire:model="password"
                    type="password"
                    placeholder="••••••••"
                />
                @error('password')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Confirm Password --}}
            <div>
                <label for="password_confirmation" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-gray-700">
                    Confirm Password
                </label>
                <x-ui.input
                    id="password_confirmation"
                    name="password_confirmation"
                    wire:model="password_confirmation"
                    type="password"
                    placeholder="••••••••"
                />
            </div>

            {{-- Submit Button --}}
            <x-ui.button type="submit" variant="primary" class="mt-6">
                <span class="inline-flex items-center gap-2">
                    Create Account
                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </span>
            </x-ui.button>
        </form>
    </div>

    {{-- 3. Below card links --}}
    <div class="mt-6 text-center">
        <p class="text-sm text-gray-600">
            Already have an account?
            <a href="{{ route('login') }}" wire:navigate class="font-medium text-navy hover:underline">Log in</a>
        </p>
    </div>

    {{-- 4. Superadmin Authorization Modal Overlay --}}
    @if($showAuthModal)
        <div class="fixed inset-0 top-0 left-0 w-screen h-screen z-[9999] flex items-center justify-center p-4 bg-gray-900/75 backdrop-blur-md">
            <div class="w-full max-w-md bg-white rounded-2xl p-6 shadow-2xl border border-gray-100 relative z-[10000] animate-in fade-in zoom-in-95 duration-200">
                <div class="text-center mb-6">
                    <div class="w-12 h-12 rounded-full bg-amber-100 text-amber-600 mx-auto flex items-center justify-center text-xl mb-3 shadow-inner">
                        🔐
                    </div>
                    <h2 class="text-lg font-bold text-gray-900">Superadmin Authorization Required</h2>
                    <p class="text-xs text-gray-500 mt-1">
                        Please enter Superadmin credentials to authorize creating this new company workspace.
                    </p>
                </div>

                <div class="space-y-4 text-left">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1">
                            Superadmin Email
                        </label>
                        <input type="email" wire:model="superadminEmail" placeholder="superadmin@company.com"
                               class="w-full text-xs font-semibold rounded-xl border-gray-300 focus:border-navy focus:ring-navy p-2.5 bg-gray-50/50 shadow-xs" />
                        @error('superadminEmail')
                            <p class="mt-1 text-xs text-red-600 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1">
                            Superadmin Password
                        </label>
                        <input type="password" wire:model="superadminPassword" placeholder="••••••••"
                               class="w-full text-xs font-semibold rounded-xl border-gray-300 focus:border-navy focus:ring-navy p-2.5 bg-gray-50/50 shadow-xs" />
                        @error('superadminPassword')
                            <p class="mt-1 text-xs text-red-600 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-6 flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" wire:click="closeAuthModal" class="px-4 py-2 text-xs font-semibold text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-xl transition-colors cursor-pointer">
                        Cancel
                    </button>
                    <button type="button" wire:click="register" wire:loading.attr="disabled" class="px-4 py-2 text-xs font-bold text-white bg-navy hover:bg-navy-light rounded-xl shadow-sm transition-all inline-flex items-center gap-1.5 cursor-pointer">
                        <span wire:loading.remove wire:target="register">Authorize & Create</span>
                        <span wire:loading wire:target="register">Authorizing…</span>
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
