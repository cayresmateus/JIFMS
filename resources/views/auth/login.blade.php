<x-layouts.guest title="Entrar">
    <div class="mb-6 flex items-center gap-3">
        <img
            src="{{ asset('images/ifms-logo.png') }}"
            alt="Logotipo do Instituto Federal de Mato Grosso do Sul"
            width="36"
            height="36"
            class="size-9 shrink-0 object-contain"
        >
        <div>
            <p class="text-[0.9375rem] leading-tight font-semibold tracking-tight">JIFMS Admin</p>
            <p class="text-xs text-ink-muted">Jogos do Instituto Federal de Mato Grosso do Sul</p>
        </div>
    </div>

    <div class="rounded-xl border border-border bg-surface p-5 shadow-card sm:p-6">
        <h1 class="text-[1.375rem] leading-tight font-bold tracking-tight">Acessar a Central de Operações</h1>
        <p class="mt-1 text-sm text-ink-secondary">Entre com seu e-mail institucional e sua senha.</p>

        <form method="POST" action="{{ route('login.store') }}" class="mt-5 space-y-4">
            @csrf

            <x-ui.input
                name="email"
                label="E-mail institucional"
                type="email"
                autocomplete="username"
                spellcheck="false"
                enterkeyhint="next"
                autofocus
                required
            />

            <x-ui.input
                name="password"
                label="Senha"
                type="password"
                autocomplete="current-password"
                enterkeyhint="done"
                toggle
                required
            />

            <label class="flex items-center gap-2 text-sm text-ink-secondary">
                <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="size-4 rounded border-border-strong">
                Manter conectado neste dispositivo
            </label>

            <x-ui.button type="submit" class="w-full">Entrar</x-ui.button>
        </form>

        <p class="mt-4 border-t border-surface-subtle pt-3.5 text-xs leading-relaxed text-ink-muted">
            Esqueceu sua senha ou precisa de acesso? Procure a Coordenação Geral dos Jogos ou a equipe de TI do IFMS.
        </p>
    </div>

</x-layouts.guest>
