@props([
    'id',
    'title',
    'description' => null,
])

<dialog
    id="{{ $id }}"
    closedby="any"
    aria-labelledby="{{ $id }}-titulo"
    {{ $attributes->merge(['class' => 'jifms-dialog']) }}
>
    <header class="flex items-start justify-between gap-4 border-b border-border px-5 py-4">
        <div>
            <h2 id="{{ $id }}-titulo" class="text-base leading-snug font-bold tracking-tight text-ink">{{ $title }}</h2>
            @if ($description)
                <p class="mt-0.5 text-xs text-ink-secondary">{{ $description }}</p>
            @endif
        </div>

        <button
            type="button"
            data-fechar-dialogo
            autofocus
            aria-label="Fechar diálogo"
            class="inline-flex size-8 items-center justify-center rounded-lg text-ink-secondary hover:bg-canvas hover:text-ink"
        >
            <x-ui.icon name="fechar" />
        </button>
    </header>

    <div class="space-y-4 p-5 text-sm text-ink">
        {{ $slot }}
    </div>

    @isset($footer)
        <footer class="flex flex-wrap items-center justify-end gap-2 border-t border-border bg-canvas px-5 py-3.5">
            {{ $footer }}
        </footer>
    @endisset
</dialog>
