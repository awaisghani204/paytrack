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
        <form wire:submit="register" class="mt-6 space-y-5" x-data="{ submitting: false }" x-on:submit="submitting = true; $wire.register().finally(() => submitting = false)">
            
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
            <x-ui.button type="submit" variant="primary"
                         x-bind:disabled="submitting"
                         class="mt-6">
                <span x-show="!submitting" class="inline-flex items-center gap-2">
                    Create Account
                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </span>
                <span x-show="submitting" x-cloak>Creating Workspace…</span>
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
</div>
