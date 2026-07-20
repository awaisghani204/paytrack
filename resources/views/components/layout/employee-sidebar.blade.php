<aside class="flex flex-col w-72 h-[calc(100vh-2rem)] my-4 ml-4 bg-white/80 backdrop-blur-xl border border-white/40 shadow-[0_8px_30px_rgb(0,0,0,0.04)] text-gray-700 rounded-3xl shrink-0 overflow-hidden transition-all duration-300 z-40"
       :class="{'hidden md:flex': !sidebarOpen, 'flex absolute': sidebarOpen}"
       @click.outside="if(window.innerWidth < 768) sidebarOpen = false">
    
    <!-- Branding -->
    <div class="h-24 flex flex-col justify-center px-8 shrink-0 relative overflow-hidden">
        <div class="absolute inset-0 bg-portal-tint/50 z-0"></div>
        <div class="relative z-10">
            <x-portal.logo />
        </div>
    </div>
    
    <!-- User/Tenant Context -->
    <div class="px-8 py-5 border-b border-gray-100/50 shrink-0">
        <div class="flex items-center gap-3">
            <x-portal.icon-box size="sm">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                </svg>
            </x-portal.icon-box>
            <div>
                <p class="text-xs font-medium text-gray-400 leading-none mb-1">Workspace</p>
                <p class="text-sm font-semibold text-gray-900 truncate leading-none">{{ auth()->user()->company->name ?? 'Company Name' }}</p>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto custom-scrollbar">
        <!-- Dashboard -->
        <a href="{{ route('employee.dashboard') }}" 
           class="group flex items-center px-4 py-3 text-sm font-medium rounded-2xl transition-all duration-200 {{ request()->routeIs('employee.dashboard') ? 'bg-portal-tint text-portal shadow-sm border border-portal-tint/50' : 'text-gray-500 hover:bg-gray-50/80 hover:text-gray-900' }}">
            <div class="mr-3 shrink-0">
                <x-portal.icon-box size="sm" class="{{ request()->routeIs('employee.dashboard') ? 'bg-white shadow-sm' : 'bg-transparent text-gray-400 group-hover:bg-portal-tint group-hover:text-portal' }}">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                    </svg>
                </x-portal.icon-box>
            </div>
            Dashboard
        </a>

        <!-- My Attendance -->
        <a href="{{ route('employee.attendance') }}" 
           class="group flex items-center px-4 py-3 text-sm font-medium rounded-2xl transition-all duration-200 {{ request()->routeIs('employee.attendance*') ? 'bg-portal-tint text-portal shadow-sm border border-portal-tint/50' : 'text-gray-500 hover:bg-gray-50/80 hover:text-gray-900' }}">
            <div class="mr-3 shrink-0">
                <x-portal.icon-box size="sm" class="{{ request()->routeIs('employee.attendance*') ? 'bg-white shadow-sm' : 'bg-transparent text-gray-400 group-hover:bg-portal-tint group-hover:text-portal' }}">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5m-9-6h.008v.008H12v-.008z" />
                    </svg>
                </x-portal.icon-box>
            </div>
            My Attendance
        </a>

        <!-- My Leave Requests -->
        <a href="{{ route('employee.leave-requests') }}" 
           class="group flex items-center px-4 py-3 text-sm font-medium rounded-2xl transition-all duration-200 {{ request()->routeIs('employee.leave-requests*') ? 'bg-portal-tint text-portal shadow-sm border border-portal-tint/50' : 'text-gray-500 hover:bg-gray-50/80 hover:text-gray-900' }}">
            <div class="mr-3 shrink-0">
                <x-portal.icon-box size="sm" class="{{ request()->routeIs('employee.leave-requests*') ? 'bg-white shadow-sm' : 'bg-transparent text-gray-400 group-hover:bg-portal-tint group-hover:text-portal' }}">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" />
                    </svg>
                </x-portal.icon-box>
            </div>
            Leave Requests
        </a>

        <!-- My Projects -->
        <a href="{{ route('employee.tasks') }}" 
           class="group flex items-center px-4 py-3 text-sm font-medium rounded-2xl transition-all duration-200 {{ request()->routeIs('employee.tasks*') ? 'bg-portal-tint text-portal shadow-sm border border-portal-tint/50' : 'text-gray-500 hover:bg-gray-50/80 hover:text-gray-900' }}">
            <div class="mr-3 shrink-0">
                <x-portal.icon-box size="sm" class="{{ request()->routeIs('employee.tasks*') ? 'bg-white shadow-sm' : 'bg-transparent text-gray-400 group-hover:bg-portal-tint group-hover:text-portal' }}">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                    </svg>
                </x-portal.icon-box>
            </div>
            My Projects
        </a>

        <!-- My Payslips -->
        <a href="{{ route('employee.payslips') }}" 
           class="group flex items-center px-4 py-3 text-sm font-medium rounded-2xl transition-all duration-200 {{ request()->routeIs('employee.payslips*') ? 'bg-portal-tint text-portal shadow-sm border border-portal-tint/50' : 'text-gray-500 hover:bg-gray-50/80 hover:text-gray-900' }}">
            <div class="mr-3 shrink-0">
                <x-portal.icon-box size="sm" class="{{ request()->routeIs('employee.payslips*') ? 'bg-white shadow-sm' : 'bg-transparent text-gray-400 group-hover:bg-portal-tint group-hover:text-portal' }}">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" />
                    </svg>
                </x-portal.icon-box>
            </div>
            Payslips
        </a>
    </nav>
    
    <div class="px-4 py-6 border-t border-gray-100/50">
        <a href="{{ route('employee.profile') }}" 
           class="group flex items-center px-4 py-3 text-sm font-medium rounded-2xl transition-all duration-200 {{ request()->routeIs('employee.profile*') ? 'bg-portal-tint text-portal shadow-sm border border-portal-tint/50' : 'text-gray-500 hover:bg-gray-50/80 hover:text-gray-900' }}">
            <div class="mr-3 shrink-0">
                <x-portal.icon-box size="sm" class="{{ request()->routeIs('employee.profile*') ? 'bg-white shadow-sm' : 'bg-transparent text-gray-400 group-hover:bg-portal-tint group-hover:text-portal' }}">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                    </svg>
                </x-portal.icon-box>
            </div>
            My Profile
        </a>
    </div>
</aside>

<style>
.custom-scrollbar::-webkit-scrollbar {
  width: 4px;
}
.custom-scrollbar::-webkit-scrollbar-track {
  background: transparent;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 4px;
}
</style>
