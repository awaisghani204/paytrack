@props([
    'variant' => 'primary',
    'width' => 'w-full',
])

@php
    $sharedClasses = "inline-flex {$width} items-center justify-center gap-2 rounded-full px-5 py-2.5 text-sm font-medium transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-navy disabled:cursor-not-allowed disabled:opacity-70";

    $variantClasses = match ($variant) {
        'secondary' => 'bg-white text-navy border border-navy hover:bg-gray-50',
        default     => 'bg-navy text-white hover:bg-navy-dark',
    };
@endphp

<button {{ $attributes->merge(['class' => $sharedClasses . ' ' . $variantClasses]) }}>
    {{ $slot }}
</button>
