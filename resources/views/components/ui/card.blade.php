@props([
    'title' => null,
    'subtitle' => null,
    'padding' => true,
])

<section {{ $attributes->merge(['class' => 'rounded-xl border border-border bg-surface shadow-card']) }}>
    @if ($title || isset($header))
        <header class="flex flex-wrap items-center justify-between gap-3 border-b border-surface-subtle px-5 py-4">
            <div>
                @if ($title)
                    <h2 class="text-[0.9375rem] leading-snug font-semibold tracking-tight text-ink">{{ $title }}</h2>
                @endif
                @if ($subtitle)
                    <p class="mt-0.5 text-xs text-ink-muted">{{ $subtitle }}</p>
                @endif
            </div>

            @isset($header)
                <div class="flex items-center gap-2">{{ $header }}</div>
            @endisset
        </header>
    @endif

    <div @class(['px-5 py-4' => $padding])>
        {{ $slot }}
    </div>
</section>
