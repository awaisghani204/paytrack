@props([
    'name',
    'type' => 'text',
    'placeholder' => '',
    'value' => '',
])

@php
    $hasError = $errors->has($name);
    $baseClasses = 'w-full rounded-full border bg-white px-4 py-2.5 text-sm text-gray-900 placeholder:text-gray-400 transition-colors focus:outline-none focus:ring-2';
    $normalClasses = 'border-gray-300 focus:border-navy focus:ring-navy/20';
    $errorClasses = 'border-red-400 focus:border-red-500 focus:ring-red-500/20';
@endphp

<input
    type="{{ $type }}"
    name="{{ $name }}"
    value="{{ $value }}"
    placeholder="{{ $placeholder }}"
    {{ $attributes->merge(['class' => $baseClasses . ' ' . ($hasError ? $errorClasses : $normalClasses)]) }}
/>
