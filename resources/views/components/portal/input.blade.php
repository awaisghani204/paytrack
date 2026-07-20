@props(['label' => '', 'id' => '', 'type' => 'text', 'error' => null])

<div>
    @if($label)
        <label for="{{ $id }}" class="block text-sm font-semibold leading-6 text-gray-900">{{ $label }}</label>
    @endif
    <div class="{{ $label ? 'mt-2' : '' }}">
        <input type="{{ $type }}" id="{{ $id }}" {{ $attributes->merge(['class' => 'block w-full rounded-xl border-0 py-2.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-200 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-portal sm:text-sm sm:leading-6 transition-all duration-200 hover:ring-gray-300']) }}>
    </div>
    @if($error)
        @error($error)
            <p class="mt-2 text-sm text-red-600 font-medium" id="{{ $id }}-error">{{ $message }}</p>
        @enderror
    @endif
</div>
