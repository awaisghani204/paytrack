<aside class="flex flex-col w-72 h-[calc(100vh-2rem)] my-4 ml-4 bg-white/80 backdrop-blur-xl border border-white/40 shadow-[0_8px_30px_rgb(0,0,0,0.04)] text-slate-700 rounded-3xl shrink-0 overflow-hidden transition-all duration-300 z-40"
       :class="{'hidden md:flex': !sidebarOpen, 'flex absolute': sidebarOpen}"
       @click.outside="if(window.innerWidth < 768) sidebarOpen = false">
    
    <!-- Branding -->
    <div class="h-24 flex flex-col justify-center px-8 shrink-0 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-indigo-50/50 to-purple-50/50 z-0"></div>
        <div class="relative z-10 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-600 to-purple-600 shadow-lg shadow-indigo-200 flex items-center justify-center text-white font-bold text-xl">
                P
            </div>
            <div>
                <h1 class="text-xl font-bold tracking-tight text-slate-800">Pay<span class="text-indigo-600">Track</span></h1>
                <p class="text-[10px] font-semibold text-slate-500 uppercase tracking-widest mt-0.5">Employee Portal</p>
            </div>
        </div>
    </div>
    
    <!-- User/Tenant Context -->
    <div class="px-8 py-5 border-b border-slate-100/50 shrink-0">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-600">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-400">Workspace</p>
                <p class="text-sm font-semibold text-slate-700 truncate">{{ auth()->user()->company->name ?? 'Company Name' }}</p>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto custom-scrollbar">
        <!-- Dashboard -->
        <a href="{{ route('employee.dashboard') }}" 
           class="group flex items-center px-4 py-3 text-sm font-medium rounded-2xl transition-all duration-200 {{ request()->routeIs('employee.dashboard') ? 'bg-indigo-50/80 text-indigo-700 shadow-sm shadow-indigo-100/50 border border-indigo-100/50' : 'text-slate-500 hover:bg-slate-50/80 hover:text-slate-800' }}">
            <div class="w-8 h-8 rounded-xl flex items-center justify-center mr-3 transition-colors {{ request()->routeIs('employee.dashboard') ? 'bg-white text-indigo-600 shadow-sm' : 'bg-slate-100 text-slate-400 group-hover:bg-white group-hover:text-indigo-500 group-hover:shadow-sm' }}">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                </svg>
            </div>
            Dashboard
        </a>

        <!-- My Attendance -->
        <a href="{{ route('employee.attendance') }}" 
           class="group flex items-center px-4 py-3 text-sm font-medium rounded-2xl transition-all duration-200 {{ request()->routeIs('employee.attendance*') ? 'bg-indigo-50/80 text-indigo-700 shadow-sm shadow-indigo-100/50 border border-indigo-100/50' : 'text-slate-500 hover:bg-slate-50/80 hover:text-slate-800' }}">
            <div class="w-8 h-8 rounded-xl flex items-center justify-center mr-3 transition-colors {{ request()->routeIs('employee.attendance*') ? 'bg-white text-indigo-600 shadow-sm' : 'bg-slate-100 text-slate-400 group-hover:bg-white group-hover:text-indigo-500 group-hover:shadow-sm' }}">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5m-9-6h.008v.008H12v-.008z" />
                </svg>
            </div>
            My Attendance
        </a>

        <!-- My Leave Requests -->
        <a href="{{ route('employee.leave-requests') }}" 
           class="group flex items-center px-4 py-3 text-sm font-medium rounded-2xl transition-all duration-200 {{ request()->routeIs('employee.leave-requests*') ? 'bg-indigo-50/80 text-indigo-700 shadow-sm shadow-indigo-100/50 border border-indigo-100/50' : 'text-slate-500 hover:bg-slate-50/80 hover:text-slate-800' }}">
            <div class="w-8 h-8 rounded-xl flex items-center justify-center mr-3 transition-colors {{ request()->routeIs('employee.leave-requests*') ? 'bg-white text-indigo-600 shadow-sm' : 'bg-slate-100 text-slate-400 group-hover:bg-white group-hover:text-indigo-500 group-hover:shadow-sm' }}">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2.m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            Leave Requests
        </a>

        <!-- My Payslips -->
        <a href="{{ route('employee.payslips') }}" 
           class="group flex items-center px-4 py-3 text-sm font-medium rounded-2xl transition-all duration-200 {{ request()->routeIs('employee.payslips*') ? 'bg-indigo-50/80 text-indigo-700 shadow-sm shadow-indigo-100/50 border border-indigo-100/50' : 'text-slate-500 hover:bg-slate-50/80 hover:text-slate-800' }}">
            <div class="w-8 h-8 rounded-xl flex items-center justify-center mr-3 transition-colors {{ request()->routeIs('employee.payslips*') ? 'bg-white text-indigo-600 shadow-sm' : 'bg-slate-100 text-slate-400 group-hover:bg-white group-hover:text-indigo-500 group-hover:shadow-sm' }}">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" />
                </svg>
            </div>
            Payslips
        </a>
    </nav>
    
    <div class="px-4 py-6 border-t border-slate-100/50">
        <a href="{{ route('employee.profile') }}" 
           class="group flex items-center px-4 py-3 text-sm font-medium rounded-2xl transition-all duration-200 {{ request()->routeIs('employee.profile*') ? 'bg-indigo-50/80 text-indigo-700 shadow-sm shadow-indigo-100/50 border border-indigo-100/50' : 'text-slate-500 hover:bg-slate-50/80 hover:text-slate-800' }}">
            <div class="w-8 h-8 rounded-xl flex items-center justify-center mr-3 transition-colors {{ request()->routeIs('employee.profile*') ? 'bg-white text-indigo-600 shadow-sm' : 'bg-slate-100 text-slate-400 group-hover:bg-white group-hover:text-indigo-500 group-hover:shadow-sm' }}">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                </svg>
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
