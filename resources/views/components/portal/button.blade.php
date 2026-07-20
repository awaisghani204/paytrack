@props(['variant' => 'primary', 'type' => 'button'])

@php
$classes = match($variant) {
    'primary' => 'bg-gray-900 text-white hover:bg-black shadow-sm focus-visible:outline-gray-900',
    'secondary' => 'bg-white text-portal border border-gray-200 hover:bg-portal-tint shadow-sm',
    default => 'bg-gray-900 text-white hover:bg-black shadow-sm focus-visible:outline-gray-900',
};
@endphp

@if($attributes->has('href'))
    <a {{ $attributes->merge(['class' => 'inline-flex items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 ' . $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => 'inline-flex items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 ' . $classes]) }}>
        {{ $slot }}
    </button>
@endif
