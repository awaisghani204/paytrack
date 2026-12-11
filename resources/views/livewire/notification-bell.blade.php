<div class="relative" wire:poll.visible.30s x-data="{ open: @entangle('open') }" @click.outside="open = false">
    <button wire:click="toggle" class="relative p-2 text-gray-400 hover:text-gray-500 rounded-full hover:bg-gray-100 transition-colors focus:outline-none focus:ring-2 focus:ring-navy focus:ring-offset-2">
        <span class="sr-only">View notifications</span>
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
        </svg>
        @if($unreadCount > 0)
            <span class="absolute top-1 right-1 flex h-4 w-4 items-center justify-center rounded-full bg-red-600 text-[10px] font-bold text-white ring-2 ring-white">
                {{ $unreadCount > 99 ? '99+' : $unreadCount }}
            </span>
        @endif
    </button>

    <div x-show="open" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="transform opacity-0 scale-95"
         x-transition:enter-end="transform opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-75"
         x-transition:leave-start="transform opacity-100 scale-100"
         x-transition:leave-end="transform opacity-0 scale-95"
         style="display: none;"
         class="absolute right-0 z-50 mt-2 w-80 sm:w-96 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none overflow-hidden flex flex-col max-h-[85vh]">
        
        <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between bg-gray-50 shrink-0">
            <h3 class="text-sm font-semibold text-gray-900">Notifications</h3>
            @if($unreadCount > 0)
                <button wire:click="markAllAsRead" class="text-xs text-navy hover:text-navy-dark font-medium">
                    Mark all as read
                </button>
            @endif
        </div>

        <div class="overflow-y-auto divide-y divide-gray-100">
            @forelse($notifications as $notification)
                <div wire:click="markAsRead({{ $notification->id }})" class="px-4 py-3 hover:bg-gray-50 cursor-pointer transition-colors {{ is_null($notification->read_at) ? 'bg-blue-50/50' : '' }}">
                    <div class="flex items-start gap-3">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm {{ is_null($notification->read_at) ? 'font-semibold text-gray-900' : 'font-medium text-gray-700' }}">
                                {{ $notification->title }}
                            </p>
                            <p class="text-sm text-gray-500 mt-0.5 break-words">
                                {{ $notification->message }}
                            </p>
                            <p class="text-xs text-gray-400 mt-1.5">
                                {{ $notification->created_at->diffForHumans() }}
                            </p>
                        </div>
                        @if(is_null($notification->read_at))
                            <div class="shrink-0 mt-1.5">
                                <span class="block h-2 w-2 rounded-full bg-blue-600"></span>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="px-4 py-8 text-center flex flex-col items-center justify-center">
                    <div class="rounded-full bg-gray-100 p-3 mb-2 text-gray-400">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                        </svg>
                    </div>
                    <p class="text-sm font-medium text-gray-900">No notifications yet</p>
                    <p class="text-sm text-gray-500 mt-1">When you get notifications, they'll show up here.</p>
                </div>
            @endforelse
        </div>
        
    </div>
</div>
