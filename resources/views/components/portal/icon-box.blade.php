@props(['size' => 'md'])

@php
$sizeClasses = match($size) {
    'sm' => 'w-8 h-8 p-1.5',
    'md' => 'w-10 h-10 p-2',
    'lg' => 'w-12 h-12 p-2.5',
    default => 'w-10 h-10 p-2',
};
@endphp

<div {{ $attributes->merge(['class' => 'rounded-xl flex items-center justify-center bg-portal-tint text-portal shrink-0 transition-transform group-hover:scale-105 duration-300 ' . $sizeClasses]) }}>
    {{ $slot }}
</div>
