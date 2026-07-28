<x-guest-layout :is-employee="$isEmployee ?? false">
    {{-- 1. Logo --}}
    <div class="mb-8 flex justify-center">
        <x-logo />
    </div>

    {{-- 2. Card --}}
    <div class="mx-auto w-full max-w-[420px] rounded-xl border border-gray-200 bg-white p-8 shadow-card">
        {{-- Header --}}
        <div class="text-center">
            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-blue-50 text-blue-600 ring-8 ring-blue-50/50">
                <svg class="h-7 w-7" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                </svg>
            </div>
            <h1 class="text-xl font-bold text-gray-900">
                Verify Your Email
            </h1>
            <p class="mt-2 text-sm text-gray-500 leading-relaxed">
                We have emailed a password reset verification link to:
            </p>
            @if ($email)
                <p class="mt-1 font-semibold text-gray-900 text-sm bg-gray-50 py-1.5 px-3 rounded-md border border-gray-200 inline-block">
                    {{ $email }}
                </p>
            @endif
        </div>

        {{-- Status Notification --}}
        @if ($status)
            <div class="mt-5 rounded-md bg-green-50 border border-green-200 p-3.5 text-xs text-green-700 font-medium text-center">
                {{ $status }}
            </div>
        @endif

        {{-- Instructions --}}
        <div class="mt-6 rounded-lg bg-blue-50/70 border border-blue-100 p-4 text-xs text-blue-800 leading-relaxed space-y-1">
            <p class="font-semibold text-blue-900">Next Steps:</p>
            <ol class="list-decimal list-inside space-y-1 text-blue-700">
                <li>Open your email inbox.</li>
                <li>Click on the <strong>Reset Password</strong> link inside the email.</li>
                <li>Set your new secure password on the verification screen.</li>
            </ol>
        </div>

        {{-- Resend Option --}}
        <form method="POST" action="{{ route('password.email') }}" class="mt-6"
              x-data="{ submitting: false }" @submit="submitting = true">
            @csrf
            <input type="hidden" name="email" value="{{ $email }}">
            <input type="hidden" name="login_type" value="{{ isset($isEmployee) && $isEmployee ? 'employee' : 'hr' }}">

            <x-ui.button type="submit" variant="secondary" class="w-full"
                         :disabled="false"
                         x-bind:disabled="submitting">
                <span x-show="!submitting" class="inline-flex items-center justify-center gap-2">
                    Resend Verification Email
                    <svg class="h-4 w-4 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                    </svg>
                </span>
                <span x-show="submitting" x-cloak>Resending link…</span>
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
