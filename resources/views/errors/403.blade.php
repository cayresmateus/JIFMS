<x-layouts.guest title="Acesso restrito">
    <div class="mb-6 flex items-center gap-3">
        <img
            src="{{ asset('images/ifms-logo.png') }}"
            alt="Logotipo do IFMS"
            width="36"
            height="36"
            class="size-9 shrink-0 object-contain"
        >
        <div>
            <p class="text-[0.9375rem] leading-tight font-semibold tracking-tight">JIFMS Admin</p>
            <p class="text-xs text-ink-muted">Jogos do Instituto Federal de Mato Grosso do Sul</p>
        </div>
    </div>

    <div class="rounded-xl border border-border bg-surface p-6 shadow-card">
        <div class="flex items-start gap-3">
            <span class="mt-0.5 flex size-9 shrink-0 items-center justify-center rounded-lg border border-danger-border bg-danger-bg text-danger-ink">
                <x-ui.icon name="cadeado" />
            </span>
            <div>
                <h1 class="text-[1.25rem] leading-tight font-bold tracking-tight text-ink">Acesso restrito</h1>
                <p class="mt-1.5 text-sm text-ink-secondary">
                    Seu perfil operacional não possui permissão para realizar esta ação ou acessar os dados desta edição ou delegação.
                </p>
            </div>
        </div>

        <div class="mt-6 flex flex-wrap items-center gap-3 border-t border-border pt-4">
            @auth
                <x-ui.button :href="route('admin.painel')" variant="primary">
                    Voltar à Central de Operações
                </x-ui.button>
            @else
                <x-ui.button :href="route('login')" variant="primary">
                    Ir para a tela de acesso
                </x-ui.button>
            @endauth
        </div>
    </div>
</x-layouts.guest>
