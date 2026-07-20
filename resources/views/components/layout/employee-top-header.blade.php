@props(['title' => '', 'headerActions' => null])

<header class="sticky top-0 z-30 flex h-20 shrink-0 items-center gap-x-6 px-4 sm:px-6 lg:px-8 bg-white/80 backdrop-blur-xl border-b border-gray-100/50 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] mx-4 mt-4 rounded-3xl transition-all">
    <button type="button" class="-m-2.5 p-2.5 text-gray-700 md:hidden" @click.stop="sidebarOpen = true">
        <span class="sr-only">Open sidebar</span>
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
        </svg>
    </button>

    <div class="flex flex-1 gap-x-4 self-stretch lg:gap-x-6 items-center">
        <!-- Title & Search (Left side) -->
        <div class="flex flex-1 items-center gap-4">
            @if($title)
                <h2 class="text-xl font-bold tracking-tight text-gray-900 hidden sm:block">{{ $title }}</h2>
            @endif
        </div>

        <!-- Right side icons & user profile -->
        <div class="flex items-center gap-5">
            <!-- Notifications (Pass portal theme overrides if needed, assuming bell is gray, badge red) -->
            <livewire:notification-bell />

            <!-- Divider -->
            <div class="h-8 border-l border-gray-200/60 hidden sm:block"></div>

            <!-- User Block -->
            <div class="relative" x-data="{ profileMenuOpen: false }" @click.outside="profileMenuOpen = false">
                <button type="button" 
                        @click="profileMenuOpen = !profileMenuOpen"
                        class="-m-1.5 flex items-center p-1.5 hover:bg-gray-50 rounded-full transition-colors focus:outline-none focus:ring-2 focus:ring-portal focus:ring-offset-2" 
                        id="user-menu-button" 
                        aria-expanded="false" 
                        aria-haspopup="true">
                    <span class="sr-only">Open user menu</span>
                    
                    @if(auth()->user()->profile_photo_url)
                        <img class="h-9 w-9 rounded-full bg-gray-100 object-cover border border-gray-200" src="{{ auth()->user()->profile_photo_url }}" alt="{{ auth()->user()->name }}">
                    @else
                        <div class="h-9 w-9 rounded-full bg-portal-tint flex items-center justify-center text-portal font-bold border border-portal/20 shadow-sm shadow-portal/10">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                    @endif
                    
                    <span class="hidden lg:flex lg:items-center">
                        <span class="ml-3 text-sm font-semibold leading-6 text-gray-700" aria-hidden="true">{{ auth()->user()->name }}</span>
                        <svg class="ml-2 h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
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
                     class="absolute right-0 z-50 mt-2.5 w-48 origin-top-right rounded-2xl bg-white shadow-xl shadow-gray-200/50 ring-1 ring-black ring-opacity-5 focus:outline-none overflow-hidden py-1" 
                     role="menu" 
                     aria-orientation="vertical" 
                     aria-labelledby="user-menu-button" 
                     tabindex="-1">
                    
                    <a href="{{ route('employee.profile') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-portal transition-colors font-medium" role="menuitem" tabindex="-1">
                        My Profile
                    </a>
                    
                    <!-- Form for logout -->
                    <form method="POST" action="{{ route('logout') }}" id="logout-form">
                        @csrf
                        <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-portal transition-colors font-medium" role="menuitem" tabindex="-1">
                            Sign out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
