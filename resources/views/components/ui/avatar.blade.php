@props(['name', 'src' => null])

@php
    $words = explode(' ', $name);
    $initials = '';
    
    if (count($words) > 0) {
        $initials .= strtoupper(substr($words[0], 0, 1));
    }
    if (count($words) > 1) {
        $initials .= strtoupper(substr($words[count($words) - 1], 0, 1));
    }

    // Deterministic color based on name
    $colors = [
        'bg-blue-100 text-blue-700',
        'bg-indigo-100 text-indigo-700',
        'bg-purple-100 text-purple-700',
        'bg-pink-100 text-pink-700',
        'bg-rose-100 text-rose-700',
        'bg-orange-100 text-orange-700',
        'bg-emerald-100 text-emerald-700',
        'bg-cyan-100 text-cyan-700',
    ];
    
    $hash = crc32($name);
    $colorClass = $colors[$hash % count($colors)];
@endphp

<div {{ $attributes->merge(['class' => 'relative inline-flex rounded-full']) }}>
    @if($src)
        <img
            src="{{ $src }}"
            alt="{{ $name }}"
            class="rounded-full object-cover"
            style="width: 2.25rem; height: 2.25rem;"
            onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"
        />
    @endif

    <div class="{{ $src ? 'hidden ' : '' }}flex items-center justify-center rounded-full font-semibold text-sm {{ $colorClass }}" style="width: 2.25rem; height: 2.25rem;">
        {{ $initials }}
    </div>
</div>
