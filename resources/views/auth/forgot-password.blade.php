<x-guest-layout :is-employee="$isEmployee ?? false">
    {{-- 1. Logo --}}
    <div class="mb-8 flex justify-center">
        <x-logo />
    </div>

    {{-- 2. Card --}}
    <div class="mx-auto w-full max-w-[420px] rounded-xl border border-gray-200 bg-white p-8 shadow-card">
        {{-- Header --}}
        <div class="text-center">
            <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-indigo-50 text-indigo-600">
                <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z" />
                </svg>
            </div>
            <h1 class="text-xl font-bold text-gray-900">
                {{ isset($isEmployee) && $isEmployee ? 'Employee Password Reset' : 'Reset Your Password' }}
            </h1>
            <p class="mt-2 text-sm text-gray-500 leading-relaxed">
                Enter your email address and we'll send you a link to verify your email and reset your password.
            </p>
        </div>

        {{-- Session Status --}}
        @if (session('status'))
            <div class="mt-4 rounded-md bg-green-50 border border-green-200 p-4 text-sm text-green-700">
                {{ session('status') }}
            </div>
        @endif

        {{-- Form --}}
        <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-5"
              x-data="{ submitting: false }" @submit="submitting = true">
            @csrf

            <input type="hidden" name="login_type" value="{{ isset($isEmployee) && $isEmployee ? 'employee' : 'hr' }}">

            {{-- Email --}}
            <div>
                <label for="email" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-gray-700">
                    Email address
                </label>
                <x-ui.input
                    id="email"
                    name="email"
                    type="email"
                    placeholder="name@company.com"
                    :value="old('email')"
                    autofocus
                    required
                />
                @error('email')
                    <p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- Submit Button --}}
            <x-ui.button type="submit" variant="primary"
                         :disabled="false"
                         x-bind:disabled="submitting">
                <span x-show="!submitting" class="inline-flex items-center gap-2">
                    Send Verification Link
                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3 21l18-9L3 3l3 9zm0 0h75" />
                    </svg>
                </span>
                <span x-show="submitting" x-cloak>Sending email…</span>
            </x-ui.button>
        </form>

        {{-- Back to Login Link --}}
        <div class="mt-6 text-center border-t border-gray-100 pt-4">
            <a href="{{ isset($isEmployee) && $isEmployee ? route('employee.login') : route('login') }}"
               class="inline-flex items-center gap-1.5 text-sm font-medium text-navy hover:underline">
                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                Back to {{ isset($isEmployee) && $isEmployee ? 'Employee Login' : 'HR Login' }}
            </a>
        </div>
    </div>
</x-guest-layout>
