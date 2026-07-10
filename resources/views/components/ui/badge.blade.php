@props(['color' => 'gray'])

@php
    $baseClasses = 'inline-flex items-center rounded-full px-3 py-1 text-xs font-medium transition-colors';
    
    $colorClasses = match ($color) {
        'green' => 'bg-green-100 text-green-800',
        'amber' => 'bg-amber-100 text-amber-800',
        'red' => 'bg-red-100 text-red-800',
        'blue' => 'bg-blue-100 text-blue-800',
        'purple' => 'bg-purple-100 text-purple-800',
        'pink' => 'bg-pink-100 text-pink-800',
        'gray-outline' => 'bg-transparent text-gray-600 ring-1 ring-inset ring-gray-300',
        default => 'bg-gray-100 text-gray-700',
    };
@endphp

<span {{ $attributes->merge(['class' => "$baseClasses $colorClasses"]) }}>
    {{ $slot }}
</span>
