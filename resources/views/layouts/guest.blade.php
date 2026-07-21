<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? 'PayTrack — HR & Payroll Management' }}</title>
        <meta name="description" content="PayTrack — Professional HR & Payroll Management System. Manage employees, payroll, and compliance in one place.">

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
        
        <!-- Classic Lottie Player -->
        <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    </head>
    <body class="font-sans text-gray-900 antialiased overflow-x-hidden">
        <div class="flex min-h-screen">
            <!-- Left Pane: Form Content -->
            <div class="flex flex-1 flex-col items-center justify-center {{ isset($isEmployee) && $isEmployee ? 'bg-gradient-to-br from-indigo-50 via-white to-purple-50' : 'bg-gray-50' }} py-12 px-4 sm:px-6 lg:px-8 z-10 lg:shadow-[10px_0_25px_-5px_rgba(0,0,0,0.1)]">
                <div class="w-full max-w-[420px]">
                    {{ $slot }}
                </div>
            </div>

            <!-- Right Pane: Lottie Animation (Hidden on mobile) -->
            @if(isset($isEmployee) && $isEmployee)
                <!-- Employee Portal Branding -->
                <div class="hidden lg:flex lg:flex-1 relative bg-portal overflow-hidden items-center justify-center">
                    <!-- Soft background glow/accents -->
                    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-indigo-500/20 via-portal to-[#0f172a] opacity-90"></div>
                    
                    <!-- Decorative background shapes -->
                    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 rounded-full bg-purple-500/20 blur-3xl"></div>
                    <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 rounded-full bg-blue-400/20 blur-3xl"></div>

                    <div class="relative w-full max-w-xl z-10 flex flex-col items-center justify-center text-center px-12">
                        <!-- Employee Welcome Illustration -->
                        <style>
                            @keyframes float-illustration {
                                0% { transform: translateY(0px); }
                                50% { transform: translateY(-15px); }
                                100% { transform: translateY(0px); }
                            }
                            .animate-float {
                                animation: float-illustration 6s ease-in-out infinite;
                            }
                        </style>
                        <div class="animate-float">
                            <img src="{{ asset('images/employee_welcome.png') }}" alt="Welcome to the team" class="w-full max-w-sm mx-auto h-auto object-contain rounded-2xl shadow-2xl border-4 border-indigo-400/30" />
                        </div>
                        
                        <div class="mt-8 space-y-3">
                            <h2 class="text-3xl font-bold text-white tracking-tight">Welcome to the Team!</h2>
                            <p class="text-indigo-100 text-lg font-medium leading-relaxed max-w-md mx-auto">
                                Access your payslips, request time off, and manage your daily attendance easily and securely.
                            </p>
                        </div>
                    </div>
                </div>
            @else
                <!-- Original HR / Admin Branding -->
                <div class="hidden lg:flex lg:flex-1 relative bg-navy overflow-hidden items-center justify-center">
                    <!-- Soft background glow/accents -->
                    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-[#2a4a7f] via-navy to-[#0a192f] opacity-90"></div>
                    
                    <!-- Decorative background shapes -->
                    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 rounded-full bg-blue-500/10 blur-3xl"></div>
                    <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 rounded-full bg-indigo-500/10 blur-3xl"></div>

                    <div class="relative w-full max-w-xl z-10 flex flex-col items-center justify-center text-center px-12">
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
                            <h2 class="text-3xl font-bold text-white tracking-tight">Streamline Your HR</h2>
                            <p class="text-blue-200/80 text-lg font-medium leading-relaxed max-w-md mx-auto">
                                Manage payroll, attendance, and compliance all in one beautifully crafted platform.
                            </p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
        @livewireScripts
    </body>
</html>
