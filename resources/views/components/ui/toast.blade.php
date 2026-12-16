@props([
    'tipo' => null,
    'mensagem' => null,
])

@php
    $sessao = session('toast');
    $texto = $mensagem ?? (is_array($sessao) ? ($sessao['mensagem'] ?? null) : null);
    $tipoResolvido = $tipo ?? (is_array($sessao) ? ($sessao['tipo'] ?? 'sucesso') : 'sucesso');

    $estilo = match ($tipoResolvido) {
        'erro' => 'border border-danger-border bg-danger-bg text-danger-ink',
        'aviso' => 'border border-warning-border bg-warning-bg text-warning-ink',
        default => 'bg-ink text-white',
    };

    $icone = match ($tipoResolvido) {
        'erro', 'aviso' => 'alerta',
        default => 'check',
    };
@endphp

<div
    role="region"
    aria-label="Notificações"
    aria-live="{{ $tipoResolvido === 'erro' ? 'assertive' : 'polite' }}"
    class="pointer-events-none fixed right-4 bottom-4 z-40 flex max-w-sm flex-col gap-2"
>
    @if (filled($texto))
        <div
            data-toast
            role="{{ $tipoResolvido === 'erro' ? 'alert' : 'status' }}"
            class="pointer-events-auto flex items-center gap-2.5 rounded-lg px-4 py-2.5 text-sm shadow-lg {{ $estilo }}"
        >
            <x-ui.icon :name="$icone" class="shrink-0" />
            <span class="flex-1">{{ $texto }}</span>
            <button
                type="button"
                data-fechar-toast
                aria-label="Fechar notificação"
                class="inline-flex size-6 shrink-0 items-center justify-center rounded-md opacity-80 hover:opacity-100"
            >
                <x-ui.icon name="fechar" class="size-3.5" />
            </button>
        </div>
    @endif
</div>
