@props([
    'label',
    'value',
    'meta' => null,
    'tone' => 'default',
    'active' => false,
    'interactive' => false,
])

@php
    $corMeta = match ($tone) {
        'live' => 'text-ifms-700',
        'warning' => 'text-warning-ink',
        'danger' => 'text-danger-ink',
        default => 'text-ink-muted',
    };

    $classesBase = 'jifms-stat-btn rounded-xl border bg-surface p-4 text-left shadow-card '
        .($active ? 'border-ifms-600 ring-1 ring-ifms-600' : 'border-border');
@endphp

@if ($interactive)
    <button
        type="button"
        aria-pressed="{{ $active ? 'true' : 'false' }}"
        {{ $attributes->merge(['class' => $classesBase.' w-full cursor-pointer']) }}
    >
        <span @class(['jifms-stat-label block text-xs font-semibold', 'text-ifms-700' => $active, 'text-ink-muted' => ! $active])>{{ $label }}</span>
        <span class="tabular-nums mt-1.5 block text-2xl leading-tight font-bold tracking-tight text-ink">{{ $value }}</span>
        @if ($meta)
            <span class="mt-1 block text-xs {{ $corMeta }}">{{ $meta }}</span>
        @endif
    </button>
@else
    <div
        @if ($active) data-active="true" @endif
        {{ $attributes->merge(['class' => $classesBase]) }}
    >
        <p @class(['jifms-stat-label text-xs font-semibold', 'text-ifms-700' => $active, 'text-ink-muted' => ! $active])>{{ $label }}</p>
        <p class="tabular-nums mt-1.5 text-2xl leading-tight font-bold tracking-tight text-ink">{{ $value }}</p>
        @if ($meta)
            <p class="mt-1 text-xs {{ $corMeta }}">{{ $meta }}</p>
        @endif
    </div>
@endif
