<x-guest-layout :is-employee="$isEmployee ?? false">
    {{-- 1. Logo --}}
    <div class="mb-8 flex justify-center">
        <x-logo />
    </div>

    {{-- 2. Card --}}
    <div class="mx-auto w-full max-w-[420px] rounded-xl border border-gray-200 bg-white p-8 shadow-card">

        {{-- Header --}}
        <div class="text-center">
            <h1 class="text-xl font-bold text-gray-900">
                {{ isset($isEmployee) && $isEmployee ? 'Employee Portal' : 'HR Portal Login' }}
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                {{ isset($isEmployee) && $isEmployee ? 'Sign in to your employee account' : 'Sign in to your HR & Management account' }}
            </p>
        </div>

        {{-- Form --}}
        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-5"
              x-data="{ submitting: false }" @submit="submitting = true">
            @csrf
            
            <input type="hidden" name="login_type" value="{{ isset($isEmployee) && $isEmployee ? 'employee' : 'hr' }}">

            {{-- Session Status (e.g. password reset confirmation) --}}
            @if (session('status'))
                <div class="rounded-md bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700">
                    {{ session('status') }}
                </div>
            @endif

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
                    autocomplete="username"
                />
                @error('email')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div>
                <div class="mb-1.5 flex items-center justify-between">
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wide text-gray-700">
                        Password
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request', ['type' => (isset($isEmployee) && $isEmployee) ? 'employee' : 'hr']) }}"
                           class="text-xs font-medium text-navy hover:underline">
                            Forgot password?
                        </a>
                    @endif
                </div>

                {{-- Password input with show/hide toggle --}}
                <div x-data="{ show: false }" class="relative">
                    <input
                        id="password"
                        name="password"
                        type="password"
                        x-bind:type="show ? 'text' : 'password'"
                        placeholder="••••••••"
                        autocomplete="current-password"
                        class="w-full rounded-full border bg-white px-4 py-2.5 pr-10 text-sm text-gray-900 placeholder:text-gray-400 transition-colors focus:outline-none focus:ring-2 {{ $errors->has('password') ? 'border-red-400 focus:border-red-500 focus:ring-red-500/20' : 'border-gray-300 focus:border-navy focus:ring-navy/20' }}"
                    />
                    <button
                        type="button"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600"
                        @click="show = !show"
                        :aria-label="show ? 'Hide password' : 'Show password'"
                    >
                        {{-- Eye icon (show state) --}}
                        <svg x-show="!show" class="h-[18px] w-[18px]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.64 0 8.577 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.64 0-8.577-3.007-9.963-7.178z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        {{-- Eye-off icon (hide state) --}}
                        <svg x-show="show" x-cloak class="h-[18px] w-[18px]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12c1.292 4.338 5.31 7.5 10.066 7.5.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                        </svg>
                    </button>
                </div>
                @error('password')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Remember Me --}}
            <div class="flex items-center gap-2">
                <input type="checkbox" name="remember" id="remember"
                       class="h-4 w-4 rounded border-gray-300 text-navy focus:ring-navy/30">
                <label for="remember" class="text-sm text-gray-600">Keep me logged in for 30 days</label>
            </div>

            {{-- Submit Button --}}
            <x-ui.button type="submit" variant="primary"
                         :disabled="false"
                         x-bind:disabled="submitting">
                <span x-show="!submitting" class="inline-flex items-center gap-2">
                    Login
                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </span>
                <span x-show="submitting" x-cloak>Logging in…</span>
            </x-ui.button>

            {{-- Divider --}}
            <div class="relative pt-2 text-center">
                <div class="absolute inset-x-0 top-1/2 h-px bg-gray-200"></div>
                <span class="relative bg-white px-3 text-[11px] font-medium uppercase tracking-wide text-gray-400">
                    Secure Login
                </span>
            </div>

            {{-- SSL Encrypted badge --}}
            <div class="flex items-center justify-center gap-1.5">
                <svg class="h-3.5 w-3.5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                </svg>
                <span class="text-xs text-gray-500">SSL Encrypted</span>
            </div>
        </form>
    </div>

    {{-- 3. Below card links --}}
    <div class="mt-6 text-center">
        <p class="text-sm text-gray-600">
            Don't have an account?
            <a href="mailto:sales@paytrack.com" class="font-medium text-navy hover:underline">Contact Sales</a>
        </p>
        <p class="mt-2 text-xs text-gray-400">
            <a href="#" class="hover:text-gray-500">Privacy Policy</a>
            <span class="mx-1">·</span>
            <a href="#" class="hover:text-gray-500">Terms of Service</a>
        </p>
    </div>
</x-guest-layout>
