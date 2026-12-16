@props([
    'variant' => 'primary',
    'type' => 'button',
    'href' => null,
    'icon' => null,
])

@php
    $base = 'inline-flex items-center justify-center gap-2 rounded-lg font-medium transition-colors cursor-pointer disabled:cursor-not-allowed disabled:opacity-60';

    $variantes = [
        'primary' => 'bg-ifms-600 px-4 py-2 text-sm text-white shadow-xs hover:bg-ifms-700',
        'secondary' => 'border border-border-strong bg-surface px-3.5 py-2 text-sm text-ink hover:bg-canvas',
        'compact' => 'bg-ifms-600 px-2.5 py-1 text-xs font-semibold text-white hover:bg-ifms-700',
        'ghost' => 'px-1 py-0.5 text-xs font-semibold text-ifms-600 underline-offset-3 hover:text-ifms-700 hover:underline',
    ];

    $classes = $base.' '.($variantes[$variant] ?? $variantes['primary']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)
            <x-ui.icon :name="$icon" strokeWidth="2" />
        @endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)
            <x-ui.icon :name="$icon" strokeWidth="2" />
        @endif
        {{ $slot }}
    </button>
@endif
