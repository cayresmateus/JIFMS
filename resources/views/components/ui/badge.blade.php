@props([
    'variant' => 'neutral',
])

@php
    $classes = match ($variant) {
        'live' => 'jifms-badge jifms-badge-live',
        'wait' => 'jifms-badge jifms-badge-wait',
        'wo' => 'jifms-badge jifms-badge-wo',
        'approved' => 'jifms-badge jifms-badge-approved',
        'scheduled' => 'jifms-badge jifms-badge-scheduled',
        default => 'jifms-badge jifms-badge-neutral',
    };
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    @if ($variant === 'live')
        <span class="jifms-live-dot" aria-hidden="true"></span>
    @endif
    {{ $slot }}
</span>
