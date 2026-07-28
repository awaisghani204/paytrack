<!-- Mobile Sidebar Backdrop -->
<div x-show="sidebarOpen" 
     x-transition:enter="transition-opacity ease-linear duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition-opacity ease-linear duration-300"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 bg-gray-900/80 z-40 md:hidden"
     @click="sidebarOpen = false"
     style="display: none;"></div>

<!-- Sidebar Component -->
<div :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" 
     class="fixed inset-y-0 left-0 z-50 w-60 bg-navy text-white flex flex-col transition-transform duration-300 ease-in-out md:translate-x-0 md:static md:h-screen">
    
    <!-- Top Section -->
    <div class="p-6">
        <h1 class="text-lg font-bold text-white tracking-wide">PayTrack</h1>
        <p class="text-xs text-gray-300 tracking-wide mt-0.5">Payroll Solutions</p>
    </div>

    <!-- Nav Section -->
    <nav class="flex-1 px-3 space-y-1 overflow-y-auto">
        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}" wire:navigate
           class="flex items-center gap-3 rounded-md px-3 py-2.5 text-sm font-medium transition-colors relative {{ request()->routeIs('dashboard') ? 'bg-navy-light/40 text-white' : 'text-gray-300 hover:bg-navy-light/20 hover:text-white' }}">
            @if(request()->routeIs('dashboard'))
                <div class="absolute left-0 top-0 bottom-0 w-1 bg-green-400 rounded-r-md"></div>
            @endif
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
            </svg>
            Dashboard
        </a>

        <!-- Employees -->
        <a href="{{ route('employees.index') }}" wire:navigate
           class="flex items-center gap-3 rounded-md px-3 py-2.5 text-sm font-medium transition-colors relative {{ request()->routeIs('employees.*') ? 'bg-navy-light/40 text-white' : 'text-gray-300 hover:bg-navy-light/20 hover:text-white' }}">
            @if(request()->routeIs('employees.*'))
                <div class="absolute left-0 top-0 bottom-0 w-1 bg-green-400 rounded-r-md"></div>
            @endif
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
            </svg>
            Employees
        </a>

        <!-- Attendance (expandable) -->
        <x-layout.sidebar-dropdown :activePattern="['attendance.*', 'attendance-requests.*', 'leave-requests.*']" label="Attendance">
            <x-slot:icon>
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                </svg>
            </x-slot:icon>

            <a href="{{ route('attendance.index') }}" wire:navigate
               class="flex items-center gap-2 rounded-md pl-11 pr-3 py-2 text-sm transition-colors {{ request()->routeIs('attendance.index') ? 'text-white font-medium' : 'text-gray-400 hover:text-white' }}">
                @if(request()->routeIs('attendance.index'))
                    <span class="w-1.5 h-1.5 rounded-full bg-green-400"></span>
                @endif
                Daily Attendance
            </a>
            <a href="{{ route('attendance.summary') }}" wire:navigate
               class="flex items-center gap-2 rounded-md pl-11 pr-3 py-2 text-sm transition-colors {{ request()->routeIs('attendance.summary') ? 'text-white font-medium' : 'text-gray-400 hover:text-white' }}">
                @if(request()->routeIs('attendance.summary'))
                    <span class="w-1.5 h-1.5 rounded-full bg-green-400"></span>
                @endif
                Attendance Summary
            </a>
            <a href="{{ route('attendance-requests.index') }}" wire:navigate
               class="flex items-center gap-2 rounded-md pl-11 pr-3 py-2 text-sm transition-colors {{ request()->routeIs('attendance-requests.index') ? 'text-white font-medium' : 'text-gray-400 hover:text-white' }}">
                @if(request()->routeIs('attendance-requests.index'))
                    <span class="w-1.5 h-1.5 rounded-full bg-green-400"></span>
                @endif
                Attendance Requests
            </a>
            <a href="{{ route('leave-requests.index') }}" wire:navigate
               class="flex items-center gap-2 rounded-md pl-11 pr-3 py-2 text-sm transition-colors {{ request()->routeIs('leave-requests.index') ? 'text-white font-medium' : 'text-gray-400 hover:text-white' }}">
                @if(request()->routeIs('leave-requests.index'))
                    <span class="w-1.5 h-1.5 rounded-full bg-green-400"></span>
                @endif
                Leave Requests
            </a>
        </x-layout.sidebar-dropdown>

        <!-- Projects -->
        <a href="{{ route('tasks.index') }}" wire:navigate
           class="flex items-center gap-3 rounded-md px-3 py-2.5 text-sm font-medium transition-colors relative {{ request()->routeIs('tasks.*') ? 'bg-navy-light/40 text-white' : 'text-gray-300 hover:bg-navy-light/20 hover:text-white' }}">
            @if(request()->routeIs('tasks.*'))
                <div class="absolute left-0 top-0 bottom-0 w-1 bg-green-400 rounded-r-md"></div>
            @endif
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
            </svg>
            Projects
        </a>

        <!-- Performance Leaderboard -->
        <a href="{{ route('performance.index') }}" wire:navigate
           class="flex items-center gap-3 rounded-md px-3 py-2.5 text-sm font-medium transition-colors relative {{ request()->routeIs('performance.*') ? 'bg-navy-light/40 text-white' : 'text-gray-300 hover:bg-navy-light/20 hover:text-white' }}">
            @if(request()->routeIs('performance.*'))
                <div class="absolute left-0 top-0 bottom-0 w-1 bg-green-400 rounded-r-md"></div>
            @endif
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.504-1.125-1.125-1.125h-6.75c-.621 0-1.125.504-1.125 1.125v3.375m9 0h3m-12 0h-3m15-1.5a1.875 1.875 0 00-1.875-1.875H18a1.875 1.875 0 00-1.875 1.875M6 17.25a1.875 1.875 0 01-1.875-1.875V15a1.875 1.875 0 011.875-1.875H6m12 0a1.875 1.875 0 011.875 1.875v.375a1.875 1.875 0 01-1.875 1.875M12 3.75l2.25 4.563 5.034.732-3.642 3.55.86 5.012L12 15.247l-4.502 2.368.86-5.012-3.642-3.55 5.034-.732L12 3.75z" />
            </svg>
            Performance
        </a>

        <!-- Payroll -->
        <a href="{{ route('payroll.index') }}" wire:navigate
           class="flex items-center gap-3 rounded-md px-3 py-2.5 text-sm font-medium transition-colors relative {{ request()->routeIs('payroll.*') ? 'bg-navy-light/40 text-white' : 'text-gray-300 hover:bg-navy-light/20 hover:text-white' }}">
            @if(request()->routeIs('payroll.*'))
                <div class="absolute left-0 top-0 bottom-0 w-1 bg-green-400 rounded-r-md"></div>
            @endif
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" />
            </svg>
            Payroll
        </a>

        <!-- Settings (Admin Only) -->
        @role('admin')
        <x-layout.sidebar-dropdown activePattern="settings.*" label="Settings">
            <x-slot:icon>
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 011.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.56.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.893.149c-.425.07-.765.383-.93.78-.165.398-.143.854.107 1.204l.527.738c.32.447.269 1.06-.12 1.45l-.774.773a1.125 1.125 0 01-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.397.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527c-.447.32-1.06.269-1.45-.12l-.773-.774a1.125 1.125 0 01-.12-1.45l.527-.737c.25-.35.273-.806.108-1.204-.165-.397-.505-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.109v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.107-1.204l-.527-.738a1.125 1.125 0 01.12-1.45l.773-.773a1.125 1.125 0 011.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.929l.15-.894z" />
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </x-slot:icon>

            <a href="{{ route('settings.company') }}" wire:navigate
               class="flex items-center gap-2 rounded-md pl-11 pr-3 py-2 text-sm transition-colors {{ request()->routeIs('settings.company') ? 'text-white font-medium' : 'text-gray-400 hover:text-white' }}">
                @if(request()->routeIs('settings.company'))
                    <span class="w-1.5 h-1.5 rounded-full bg-green-400"></span>
                @endif
                Company Profile
            </a>
            <a href="{{ route('settings.departments') }}" wire:navigate
               class="flex items-center gap-2 rounded-md pl-11 pr-3 py-2 text-sm transition-colors {{ request()->routeIs('settings.departments') ? 'text-white font-medium' : 'text-gray-400 hover:text-white' }}">
                @if(request()->routeIs('settings.departments'))
                    <span class="w-1.5 h-1.5 rounded-full bg-green-400"></span>
                @endif
                Departments
            </a>
            <a href="{{ route('settings.designations') }}" wire:navigate
               class="flex items-center gap-2 rounded-md pl-11 pr-3 py-2 text-sm transition-colors {{ request()->routeIs('settings.designations') ? 'text-white font-medium' : 'text-gray-400 hover:text-white' }}">
                @if(request()->routeIs('settings.designations'))
                    <span class="w-1.5 h-1.5 rounded-full bg-green-400"></span>
                @endif
                Designations
            </a>
            <a href="{{ route('settings.shifts') }}" wire:navigate
               class="flex items-center gap-2 rounded-md pl-11 pr-3 py-2 text-sm transition-colors {{ request()->routeIs('settings.shifts') ? 'text-white font-medium' : 'text-gray-400 hover:text-white' }}">
                @if(request()->routeIs('settings.shifts'))
                    <span class="w-1.5 h-1.5 rounded-full bg-green-400"></span>
                @endif
                Shifts
            </a>
            <a href="{{ route('settings.salary-components') }}" wire:navigate
               class="flex items-center gap-2 rounded-md pl-11 pr-3 py-2 text-sm transition-colors {{ request()->routeIs('settings.salary-components') ? 'text-white font-medium' : 'text-gray-400 hover:text-white' }}">
                @if(request()->routeIs('settings.salary-components'))
                    <span class="w-1.5 h-1.5 rounded-full bg-green-400"></span>
                @endif
                Salary Components
            </a>
        </x-layout.sidebar-dropdown>
        @endrole
    </nav>

    <!-- Bottom Section -->
    <div class="p-4 mt-auto border-t border-navy-light/30">
        <form method="POST" action="{{ route('payroll.run') }}" onsubmit="return confirm('Run payroll for {{ now()->format('F Y') }}? This will generate payslips for all active employees and cannot be undone for this period.')">
            @csrf
            <button type="submit" class="w-full flex items-center justify-center gap-2 bg-green-500 hover:bg-green-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-600 text-white rounded-md py-2.5 font-medium text-sm transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                </svg>
                Run Payroll
            </button>
        </form>
    </div>
</div>
