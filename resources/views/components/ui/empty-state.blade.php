@props([
    'title',
    'description' => null,
    'icon' => 'calendario',
])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center rounded-xl border border-dashed border-border-strong bg-canvas/60 px-6 py-10 text-center']) }}>
    <span class="flex size-10 items-center justify-center rounded-lg border border-border bg-surface text-ink-muted">
        <x-ui.icon :name="$icon" class="size-5" />
    </span>
    <h3 class="mt-3 text-sm font-semibold text-ink">{{ $title }}</h3>
    @if ($description)
        <p class="mt-1 max-w-md text-xs leading-relaxed text-ink-secondary">{{ $description }}</p>
    @endif
    @isset($actions)
        <div class="mt-4 flex flex-wrap items-center justify-center gap-2">{{ $actions }}</div>
    @endisset
</div>
