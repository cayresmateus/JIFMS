@props([
    'usuario',
    'resumoContexto',
])

<div {{ $attributes->merge(['class' => 'rounded-xl border border-border bg-canvas p-3']) }}>
    <p class="truncate text-sm font-semibold text-ink">{{ $usuario->name }}</p>
    <p class="text-xs font-medium text-ifms-700">{{ $usuario->perfil->label() }}</p>
    <p class="mt-0.5 text-xs leading-snug text-ink-muted">{{ $resumoContexto }}</p>

    <form method="POST" action="{{ route('logout') }}" class="mt-3 border-t border-border pt-2.5">
        @csrf
        <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-border-strong bg-surface px-3 py-1.5 text-xs font-semibold text-ink hover:bg-canvas">
            <x-ui.icon name="sair" />
            <span>Sair</span>
        </button>
    </form>
</div>
