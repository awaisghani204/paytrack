<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>PayTrack — Professional HR & Payroll Management</title>
        <meta name="description" content="PayTrack — The modern HR & Payroll Management System. Manage employees, attendance, shifts, and payroll effortlessly.">

        <!-- Favicon / Title Icon -->
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        <link rel="alternate icon" href="{{ asset('favicon.ico') }}">

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Google Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

        <style>
            body { font-family: 'Inter', sans-serif; }
            .bg-mesh {
                background-color: #0b132b;
                background-image: 
                    radial-gradient(at 0% 0%, rgba(30, 58, 138, 0.7) 0px, transparent 50%),
                    radial-gradient(at 100% 0%, rgba(79, 70, 229, 0.6) 0px, transparent 50%),
                    radial-gradient(at 50% 100%, rgba(15, 23, 42, 0.95) 0px, transparent 50%);
            }
        </style>
    </head>
    <body class="bg-mesh text-slate-100 min-h-screen flex flex-col justify-between antialiased selection:bg-indigo-500 selection:text-white">

        <!-- Top Navigation -->
        <header class="w-full max-w-7xl mx-auto px-6 py-6 flex items-center justify-between z-20">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-lg shadow-indigo-600/40">
                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <span class="text-2xl font-black tracking-tight text-white">PayTrack</span>
            </div>

            <div class="flex items-center gap-4">
                @auth
                    @if(auth()->user()->hasRole('employee'))
                        <a href="{{ route('employee.dashboard') }}" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-bold text-white shadow-md shadow-indigo-600/30 hover:bg-indigo-500 transition-all">
                            Go to Employee Portal
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-bold text-white shadow-md shadow-indigo-600/30 hover:bg-indigo-500 transition-all">
                            Go to HR Dashboard
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-xl bg-white/15 backdrop-blur-md px-5 py-2.5 text-sm font-bold text-white border border-white/20 hover:bg-white/25 transition-all shadow-sm">
                        Proceed to Login
                        <svg class="w-4 h-4 text-indigo-200" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l3 3m0 0l-3 3m3-3H2.25" /></svg>
                    </a>
                @endauth
            </div>
        </header>

        <!-- Main Hero Section -->
        <main class="w-full max-w-7xl mx-auto px-6 py-12 lg:py-20 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <!-- Hero Text Left Column -->
            <div class="lg:col-span-6 space-y-6 text-center lg:text-left">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-indigo-500/20 border border-indigo-400/30 text-indigo-200 text-xs font-bold uppercase tracking-wider">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    Next-Gen HR & Payroll Suite
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-white tracking-tight leading-tight">
                    Smart HR Management for <span class="bg-gradient-to-r from-indigo-300 via-sky-200 to-white bg-clip-text text-transparent">Modern Teams</span>
                </h1>

                <p class="text-base sm:text-lg text-slate-200 font-medium leading-relaxed max-w-2xl mx-auto lg:mx-0">
                    Streamline attendance, automated Wi-Fi check-ins, multi-tenant company isolation, shift scheduling, and monthly payroll in one beautifully integrated platform.
                </p>

                <div class="pt-4 flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4">
                    <a href="{{ route('login') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-3 rounded-2xl bg-indigo-600 hover:bg-indigo-500 px-8 py-4 text-base font-extrabold text-white shadow-xl shadow-indigo-600/40 transition-all hover:scale-105">
                        <span>Proceed to Portal Login</span>
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                </div>

                <div class="pt-6 grid grid-cols-3 gap-4 border-t border-white/15 max-w-lg mx-auto lg:mx-0">
                    <div>
                        <span class="block text-2xl font-black text-white">100%</span>
                        <span class="text-xs text-slate-300 font-semibold">Multi-Tenant Secure</span>
                    </div>
                    <div>
                        <span class="block text-2xl font-black text-indigo-300">Wi-Fi</span>
                        <span class="text-xs text-slate-300 font-semibold">Auto Attendance</span>
                    </div>
                    <div>
                        <span class="block text-2xl font-black text-emerald-400">Instant</span>
                        <span class="text-xs text-slate-300 font-semibold">Payslip Generation</span>
                    </div>
                </div>
            </div>

            <!-- Hero PayTrack System Thumbnail (Mockup Card) -->
            <div class="lg:col-span-6 relative">
                <!-- Background ambient glow -->
                <div class="absolute -top-10 -right-10 w-72 h-72 bg-indigo-500/30 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute -bottom-10 -left-10 w-72 h-72 bg-purple-500/20 rounded-full blur-3xl pointer-events-none"></div>

                <!-- PayTrack Portal Mockup Card -->
                <div class="relative rounded-3xl bg-slate-900/95 border border-white/20 p-6 shadow-2xl backdrop-blur-2xl overflow-hidden group">
                    
                    <!-- Top Window Toolbar -->
                    <div class="flex items-center justify-between pb-4 mb-5 border-b border-white/15">
                        <div class="flex items-center gap-2">
                            <div class="w-3 h-3 rounded-full bg-rose-500"></div>
                            <div class="w-3 h-3 rounded-full bg-amber-500"></div>
                            <div class="w-3 h-3 rounded-full bg-emerald-500"></div>
                            <span class="ml-2 text-xs font-bold text-slate-200">paytrack.devstic.com</span>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-black uppercase bg-emerald-500/20 text-emerald-300 border border-emerald-500/40">System Active</span>
                    </div>

                    <!-- Dashboard Stats Preview Grid -->
                    <div class="grid grid-cols-2 gap-4 mb-5">
                        <div class="bg-white/10 p-4 rounded-2xl border border-white/10">
                            <span class="text-xs text-slate-200 font-semibold block">Total Workforce</span>
                            <span class="text-2xl font-black text-white mt-1 block">128 Employees</span>
                            <span class="text-[11px] text-emerald-300 font-bold mt-1 inline-block">↑ 98.4% Active Status</span>
                        </div>

                        <div class="bg-white/10 p-4 rounded-2xl border border-white/10">
                            <span class="text-xs text-slate-200 font-semibold block">Wi-Fi Attendance</span>
                            <span class="text-2xl font-black text-indigo-200 mt-1 block">Automated</span>
                            <span class="text-[11px] text-indigo-300 font-bold mt-1 inline-block">MAC / Android ID Verified</span>
                        </div>
                    </div>

                    <!-- Attendance Chart Visual Bar Preview -->
                    <div class="bg-slate-950/80 p-4 rounded-2xl border border-white/10">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-black text-white uppercase tracking-wider">Attendance Breakdown</span>
                            <span class="text-[11px] font-semibold text-slate-300">Monthly Overview</span>
                        </div>
                        <div class="flex items-end justify-between gap-1.5 h-24 pt-2">
                            <div class="w-full bg-emerald-500 h-[90%] rounded-md"></div>
                            <div class="w-full bg-emerald-500 h-[100%] rounded-md"></div>
                            <div class="w-full bg-amber-400 h-[65%] rounded-md"></div>
                            <div class="w-full bg-emerald-500 h-[95%] rounded-md"></div>
                            <div class="w-full bg-emerald-500 h-[85%] rounded-md"></div>
                            <div class="w-full bg-red-500 h-[100%] rounded-md"></div>
                            <div class="w-full bg-emerald-500 h-[90%] rounded-md"></div>
                            <div class="w-full bg-slate-600 h-[30%] rounded-md"></div>
                            <div class="w-full bg-emerald-500 h-[95%] rounded-md"></div>
                            <div class="w-full bg-emerald-500 h-[100%] rounded-md"></div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="w-full max-w-7xl mx-auto px-6 py-6 border-t border-white/15 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-300 font-medium">
            <p>© {{ date('Y') }} PayTrack. All rights reserved.</p>
            <div class="flex items-center gap-6">
                <a href="{{ route('login') }}" class="hover:text-white transition-colors font-bold">Portal Login</a>
            </div>
        </footer>

    </body>
</html>
