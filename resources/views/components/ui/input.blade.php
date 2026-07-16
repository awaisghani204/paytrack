@props([
    'name' => null,
    'type' => 'text',
    'placeholder' => '',
    'value' => '',
])

@php
    $hasError = $name ? $errors->has($name) : false;
    // Allow manual error override via attributes
    if ($attributes->has('error') && $attributes->get('error')) {
        $hasError = true;
    }
    
    $baseClasses = 'w-full rounded-full border bg-white px-4 py-2.5 text-sm text-gray-900 placeholder:text-gray-400 transition-colors focus:outline-none focus:ring-2';
    $normalClasses = 'border-gray-300 focus:border-navy focus:ring-navy/20';
    $errorClasses = 'border-red-400 focus:border-red-500 focus:ring-red-500/20';
@endphp

<input
    type="{{ $type }}"
    @if($name) name="{{ $name }}" @endif
    value="{{ $value }}"
    placeholder="{{ $placeholder }}"
    {{ $attributes->merge(['class' => $baseClasses . ' ' . ($hasError ? $errorClasses : $normalClasses)])->except('error') }}
/>
