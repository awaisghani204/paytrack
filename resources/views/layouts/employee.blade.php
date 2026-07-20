<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-gray-50">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ isset($title) ? $title . ' - ' : '' }}{{ config('app.name', 'PayTrack') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-slate-800 h-full overflow-hidden bg-slate-50" x-data="{ sidebarOpen: false }">
        <!-- Abstract Background Shapes -->
        <div class="fixed inset-0 z-0 pointer-events-none overflow-hidden">
            <div class="absolute -top-40 -right-40 w-96 h-96 rounded-full bg-indigo-100/50 blur-3xl opacity-50"></div>
            <div class="absolute top-40 -left-40 w-96 h-96 rounded-full bg-purple-100/50 blur-3xl opacity-50"></div>
        </div>

        <div class="flex h-full w-full relative z-10">
            
            <x-layout.employee-sidebar />

            <div class="flex-1 flex flex-col min-w-0 overflow-hidden relative">
                <!-- Mobile overlay -->
                <div x-show="sidebarOpen" 
                     x-transition.opacity 
                     class="fixed inset-0 z-30 bg-slate-900/40 backdrop-blur-sm md:hidden"
                     @click="sidebarOpen = false"
                     style="display: none;"></div>

                <x-layout.employee-top-header :title="$title ?? 'Employee Portal'" />

                <main class="flex-1 overflow-y-auto p-4 md:p-6 lg:p-8 relative custom-scrollbar">
                    <div class="max-w-7xl mx-auto">
                        {{ $slot }}
                    </div>
                </main>
            </div>
        </div>
    </body>
</html>
