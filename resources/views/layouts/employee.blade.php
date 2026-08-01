<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ isset($title) ? $title . ' - ' : '' }}{{ config('app.name', 'PayTrack') }}</title>

        <!-- Favicon / Title Icon -->
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        <link rel="alternate icon" href="{{ asset('favicon.ico') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-slate-800 h-full bg-slate-50" x-data="{ mobileNavOpen: false }">
        <!-- Abstract Background Shapes -->
        <div class="fixed inset-0 z-0 pointer-events-none overflow-hidden">
            <div class="absolute -top-40 -right-40 w-96 h-96 rounded-full bg-indigo-100/50 blur-3xl opacity-50"></div>
            <div class="absolute top-40 -left-40 w-96 h-96 rounded-full bg-purple-100/50 blur-3xl opacity-50"></div>
            <div class="absolute bottom-0 right-1/3 w-80 h-80 rounded-full bg-blue-50/40 blur-3xl opacity-40"></div>
        </div>

        <div class="relative z-10 flex flex-col h-full">
            <!-- ═══════════════════════════════════════════════════════════════ -->
            <!-- TOP NAVIGATION BAR                                            -->
            <!-- ═══════════════════════════════════════════════════════════════ -->
            <header class="sticky top-0 z-40 shrink-0">
                <div class="bg-white/80 backdrop-blur-xl border-b border-gray-100/60 shadow-[0_1px_20px_-6px_rgba(0,0,0,0.06)]">
                    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="flex items-center justify-between h-16">
                            
                            <!-- LEFT: Logo + Desktop Nav -->
                            <div class="flex items-center gap-8">
                                <!-- Logo -->
                                <a href="{{ route('employee.dashboard') }}" class="flex items-center gap-2.5 shrink-0">
                                    <div class="w-9 h-9 rounded-xl bg-portal shadow-lg shadow-portal/20 flex items-center justify-center text-white font-bold text-lg">
                                        P
                                    </div>
                                    <div class="hidden sm:flex flex-col">
                                        <h1 class="text-lg tracking-tight leading-none">
                                            <span class="font-bold text-gray-900">Pay</span><span class="font-bold text-portal">Track</span>
                                        </h1>
                                        <p class="text-[9px] font-semibold text-gray-400 uppercase tracking-widest leading-none mt-0.5">
                                            Employee Portal
                                        </p>
                                    </div>
                                </a>
                                
                                <!-- Desktop Navigation -->
                                <nav class="hidden lg:flex items-center gap-1">
                                    @php
                                        $navItems = [
                                            ['route' => 'employee.dashboard', 'pattern' => 'employee.dashboard', 'label' => 'Dashboard', 'icon' => 'M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z'],
                                            ['route' => 'employee.attendance', 'pattern' => 'employee.attendance*', 'label' => 'Attendance', 'icon' => 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5m-9-6h.008v.008H12v-.008z'],
                                            ['route' => 'employee.leave-requests', 'pattern' => 'employee.leave-requests*', 'label' => 'Leaves', 'icon' => 'M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5'],
                                            ['route' => 'employee.tasks', 'pattern' => 'employee.tasks*', 'label' => 'Projects', 'icon' => 'M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z'],
                                            ['route' => 'employee.payslips', 'pattern' => 'employee.payslips*', 'label' => 'Payslips', 'icon' => 'M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z'],
                                        ];
                                    @endphp

                                    @foreach($navItems as $item)
                                        <a href="{{ route($item['route']) }}" wire:navigate
                                           class="relative flex items-center gap-2 px-3.5 py-2 text-sm font-medium rounded-xl transition-all duration-200 
                                                  {{ request()->routeIs($item['pattern']) 
                                                      ? 'text-portal bg-portal-tint/60 shadow-sm' 
                                                      : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50' }}">
                                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}" />
                                            </svg>
                                            {{ $item['label'] }}
                                            @if(request()->routeIs($item['pattern']))
                                                <span class="absolute -bottom-[13px] left-1/2 -translate-x-1/2 w-6 h-0.5 bg-portal rounded-full"></span>
                                            @endif
                                        </a>
                                    @endforeach
                                </nav>
                            </div>
                            
                            <!-- RIGHT: Notifications + Profile + Mobile Toggle -->
                            <div class="flex items-center gap-3">
                                <!-- Notifications -->
                                <livewire:notification-bell />

                                <!-- Divider -->
                                <div class="h-7 border-l border-gray-200/60 hidden sm:block"></div>

                                <!-- Profile Dropdown -->
                                <div class="relative hidden sm:block" x-data="{ profileMenuOpen: false }" @click.outside="profileMenuOpen = false">
                                    <button type="button" 
                                            @click="profileMenuOpen = !profileMenuOpen"
                                            class="flex items-center gap-2.5 p-1.5 hover:bg-gray-50 rounded-xl transition-colors focus:outline-none focus:ring-2 focus:ring-portal focus:ring-offset-2" 
                                            id="user-menu-button" 
                                            aria-expanded="false" 
                                            aria-haspopup="true">
                                        <span class="sr-only">Open user menu</span>
                                        
                                        @if(auth()->user()->profile_photo_url)
                                            <img class="h-8 w-8 rounded-full bg-gray-100 object-cover border border-gray-200 shadow-sm" src="{{ auth()->user()->profile_photo_url }}" alt="{{ auth()->user()->name }}">
                                        @else
                                            <div class="h-8 w-8 rounded-full bg-portal-tint flex items-center justify-center text-portal font-bold text-sm border border-portal/20 shadow-sm shadow-portal/10">
                                                {{ substr(auth()->user()->name, 0, 1) }}
                                            </div>
                                        @endif
                                        
                                        <span class="hidden md:flex md:items-center">
                                            <span class="text-sm font-semibold leading-6 text-gray-700" aria-hidden="true">{{ auth()->user()->name }}</span>
                                            <svg class="ml-1.5 h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                            </svg>
                                        </span>
                                    </button>

                                    <!-- Profile dropdown -->
                                    <div x-show="profileMenuOpen" 
                                         x-transition:enter="transition ease-out duration-100"
                                         x-transition:enter-start="transform opacity-0 scale-95"
                                         x-transition:enter-end="transform opacity-100 scale-100"
                                         x-transition:leave="transition ease-in duration-75"
                                         x-transition:leave-start="transform opacity-100 scale-100"
                                         x-transition:leave-end="transform opacity-0 scale-95"
                                         style="display: none;"
                                         class="absolute right-0 z-50 mt-2 w-52 origin-top-right rounded-2xl bg-white shadow-xl shadow-gray-200/50 ring-1 ring-black ring-opacity-5 focus:outline-none overflow-hidden py-1" 
                                         role="menu">
                                        
                                        <div class="px-4 py-3 border-b border-gray-100">
                                            <p class="text-xs font-medium text-gray-400">Workspace</p>
                                            <p class="text-sm font-semibold text-gray-900 truncate">{{ auth()->user()->company->name ?? 'Company' }}</p>
                                        </div>

                                        <a href="{{ route('employee.profile') }}" wire:navigate class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 hover:text-portal transition-colors font-medium" role="menuitem">
                                            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
                                            My Profile
                                        </a>
                                        
                                        <form method="POST" action="{{ route('logout') }}" id="logout-form">
                                            @csrf
                                            <button type="submit" class="flex items-center gap-2.5 w-full text-left px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 hover:text-red-600 transition-colors font-medium" role="menuitem">
                                                <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" /></svg>
                                                Sign out
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                <!-- Mobile Menu Toggle -->
                                <button type="button" class="lg:hidden -m-1.5 p-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-xl transition-colors" @click="mobileNavOpen = !mobileNavOpen">
                                    <span class="sr-only">Toggle navigation</span>
                                    <svg x-show="!mobileNavOpen" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                                    </svg>
                                    <svg x-show="mobileNavOpen" style="display:none;" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mobile Navigation Dropdown -->
                <div x-show="mobileNavOpen" 
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 -translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 -translate-y-2"
                     style="display: none;"
                     class="lg:hidden bg-white/95 backdrop-blur-xl border-b border-gray-100 shadow-lg"
                     @click.outside="mobileNavOpen = false">
                    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 py-4 space-y-1">
                        @foreach($navItems as $item)
                            <a href="{{ route($item['route']) }}" wire:navigate
                               class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition-all
                                      {{ request()->routeIs($item['pattern']) 
                                          ? 'text-portal bg-portal-tint/60' 
                                          : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}"
                               @click="mobileNavOpen = false">
                                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}" />
                                </svg>
                                {{ $item['label'] }}
                            </a>
                        @endforeach

                        <div class="border-t border-gray-100 my-3 pt-3">
                            <a href="{{ route('employee.profile') }}" wire:navigate class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl text-gray-600 hover:text-gray-900 hover:bg-gray-50 transition-all {{ request()->routeIs('employee.profile*') ? 'text-portal bg-portal-tint/60' : '' }}"
                               @click="mobileNavOpen = false">
                                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                </svg>
                                My Profile
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex items-center gap-3 w-full px-4 py-3 text-sm font-medium rounded-xl text-gray-600 hover:text-red-600 hover:bg-red-50 transition-all">
                                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                                    </svg>
                                    Sign out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- ═══════════════════════════════════════════════════════════════ -->
            <!-- MAIN CONTENT AREA (full width now, no sidebar eating space)   -->
            <!-- ═══════════════════════════════════════════════════════════════ -->
            <main class="flex-1 overflow-y-auto custom-scrollbar">
                <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-6 lg:py-8">
                    {{ $slot }}
                </div>
            </main>
        </div>

        <style>
        .custom-scrollbar::-webkit-scrollbar {
          width: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
          background: transparent;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
          background: #cbd5e1;
          border-radius: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
          background: #94a3b8;
        }
        </style>
    </body>
</html>
