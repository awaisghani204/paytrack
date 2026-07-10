@props(['title', 'showSearch' => true])

<header class="sticky top-0 z-10 bg-white border-b border-gray-200 h-16 flex items-center justify-between px-6 shrink-0">
    <!-- Left side -->
    <div class="flex items-center gap-4">
        <!-- Mobile menu button -->
        <button type="button" 
                class="md:hidden text-gray-500 hover:text-gray-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-navy" 
                @click="sidebarOpen = true" 
                aria-label="Open sidebar">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>
        </button>
        
        <h2 class="text-lg font-bold text-navy">
            {{ $title }}
        </h2>
    </div>

    <div class="flex items-center flex-1 justify-end md:justify-between ml-4">
        <!-- Center-left Search -->
        <div class="hidden md:flex flex-1 max-w-xs px-6">
            @if($showSearch)
                <div class="relative w-full">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                    </div>
                    <input type="text" 
                           class="block w-full rounded-md border-0 py-1.5 pl-10 pr-3 text-gray-900 bg-gray-100 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-navy sm:text-sm sm:leading-6" 
                           placeholder="Search data...">
                </div>
            @endif
        </div>

        <!-- Right side icons & user profile -->
        <div class="flex items-center gap-4">
            <!-- Notifications -->
            <button type="button" class="p-2 text-gray-400 hover:text-gray-500 hover:bg-gray-100 rounded-full focus-visible:outline focus-visible:outline-2 focus-visible:outline-navy transition-colors" aria-label="Notifications">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                </svg>
            </button>

            <!-- Help -->
            <button type="button" class="p-2 text-gray-400 hover:text-gray-500 hover:bg-gray-100 rounded-full focus-visible:outline focus-visible:outline-2 focus-visible:outline-navy transition-colors" aria-label="Help">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z" />
                </svg>
            </button>

            <!-- Divider -->
            <div class="h-8 border-l border-gray-200"></div>

            <!-- User Block -->
            <div class="flex items-center gap-3">
                <div class="hidden sm:block text-right">
                    <p class="text-sm font-semibold text-gray-900 leading-none mb-1">{{ auth()->user()->name ?? 'Guest User' }}</p>
                    @php
                        $role = 'User';
                        if (auth()->check() && method_exists(auth()->user(), 'getRoleNames')) {
                            $role = auth()->user()->getRoleNames()->first() ?? 'User';
                        }
                    @endphp
                    <p class="text-xs text-gray-500 leading-none">{{ $role }}</p>
                </div>
                <x-ui.avatar :name="auth()->user()->name ?? 'Guest'" />
            </div>

            <!-- Optional right-side slot -->
            {{ $slot }}
        </div>
    </div>
</header>
