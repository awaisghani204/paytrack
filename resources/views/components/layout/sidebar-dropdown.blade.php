@props(['activePattern', 'label'])

<div x-data="{ open: {{ request()->routeIs($activePattern) ? 'true' : 'false' }} }">
    <button type="button" @click="open = !open"
       class="w-full flex items-center gap-3 rounded-md px-3 py-2.5 text-sm font-medium transition-colors relative {{ request()->routeIs($activePattern) ? 'bg-navy-light/40 text-white' : 'text-gray-300 hover:bg-navy-light/20 hover:text-white' }}">
        @if(request()->routeIs($activePattern))
            <div class="absolute left-0 top-0 bottom-0 w-1 bg-green-400 rounded-r-md"></div>
        @endif
        {{ $icon }}
        <span class="flex-1 text-left">{{ $label }}</span>
        <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
        </svg>
    </button>

    <div x-show="open" 
         x-transition:enter="transition ease-out duration-150" 
         x-transition:enter-start="opacity-0 -translate-y-1" 
         x-transition:enter-end="opacity-100 translate-y-0" 
         x-transition:leave="transition ease-in duration-100" 
         x-transition:leave-start="opacity-100 translate-y-0" 
         x-transition:leave-end="opacity-0 -translate-y-1" 
         class="mt-1 space-y-0.5" 
         style="display: none;">
        {{ $slot }}
    </div>
</div>
