<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? 'PayTrack — HR & Payroll Management' }}</title>
        <meta name="description" content="PayTrack — Professional HR & Payroll Management System. Manage employees, payroll, and compliance in one place.">

        <!-- Favicon / Title Icon -->
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        <link rel="alternate icon" href="{{ asset('favicon.ico') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
        
        <!-- Classic Lottie Player -->
        <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    </head>
    <body class="font-sans text-gray-900 antialiased overflow-x-hidden">
        <div class="flex min-h-screen">
            <!-- Left Pane: Form Content -->
            <div class="flex flex-1 flex-col items-center justify-center {{ isset($isEmployee) && $isEmployee ? 'bg-gradient-to-br from-indigo-50 via-white to-purple-50' : 'bg-gray-50' }} py-12 px-4 sm:px-6 lg:px-8 relative lg:shadow-[10px_0_25px_-5px_rgba(0,0,0,0.1)]">
                <div class="w-full max-w-[420px]">
                    {{ $slot }}
                </div>
            </div>

            <!-- Right Pane: Lottie Animation (Hidden on mobile) -->
            <div class="hidden lg:flex lg:flex-1 relative bg-navy overflow-hidden items-center justify-center">
                <!-- Soft background glow/accents -->
                <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-[#2a4a7f] via-navy to-[#0a192f] opacity-90"></div>
                
                <!-- Decorative background shapes -->
                <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 rounded-full bg-blue-500/10 blur-3xl"></div>
                <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 rounded-full bg-indigo-500/10 blur-3xl"></div>

                <div class="relative w-full max-w-xl flex flex-col items-center justify-center text-center px-12">
                    <!-- Professional Dashboard/Analytics Lottie -->
                    <lottie-player 
                        src="https://assets3.lottiefiles.com/packages/lf20_qp1q7mct.json" 
                        background="transparent" 
                        speed="1" 
                        style="width: 100%; height: 400px;" 
                        loop 
                        autoplay>
                    </lottie-player>
                    
                    <div class="mt-8 space-y-3">
                        <h2 class="text-3xl font-bold text-white tracking-tight">Streamline Your HR & Portal</h2>
                        <p class="text-blue-200/80 text-lg font-medium leading-relaxed max-w-md mx-auto">
                            Manage payroll, attendance, time-off, and portal access all in one beautifully crafted platform.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        @livewireScripts
    </body>
</html>
