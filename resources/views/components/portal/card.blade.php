@props(['variant' => 'standard'])

@php
$baseClasses = 'rounded-2xl relative overflow-hidden transition-all ';

$variantClasses = match($variant) {
    'feature' => 'bg-portal-gradient text-white shadow-lg shadow-indigo-200 group hover:shadow-xl hover:shadow-indigo-300',
    'standard' => 'bg-white/80 backdrop-blur-xl border border-gray-100 shadow-[0_8px_30px_rgb(0,0,0,0.04)] group hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)]',
    default => 'bg-white/80 backdrop-blur-xl border border-gray-100 shadow-[0_8px_30px_rgb(0,0,0,0.04)] group hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)]',
};
@endphp

<div {{ $attributes->merge(['class' => $baseClasses . $variantClasses]) }}>
    @if($variant === 'feature')
        <!-- Decorative subtle circular blur shapes -->
        <div class="absolute top-0 right-0 w-48 h-48 bg-white opacity-5 rounded-full -mr-10 -mt-10 group-hover:scale-110 transition-transform duration-500 pointer-events-none aria-hidden='true'"></div>
        <div class="absolute bottom-0 left-0 w-32 h-32 bg-portal-dark opacity-20 rounded-full -ml-10 -mb-10 pointer-events-none aria-hidden='true'"></div>
    @endif
    
    <div class="relative z-10 w-full h-full flex flex-col p-6">
        {{ $slot }}
    </div>
</div>
