@props([
    'title' => 'Central de Operações',
    'edicaoAtiva' => null,
    'edicoesAcessiveis' => null,
])

@php
    $usuario = auth()->user();
    $contexto = app(\App\Support\ContextoAutorizacao::class);
    $servicoEdicoes = app(\App\Support\EdicaoAtivaService::class);
    $navegacao = app(\App\Support\NavegacaoAdministrativa::class);

    $edicoesLista = $edicoesAcessiveis ?? $servicoEdicoes->eventosAcessiveis($usuario);
    $edicaoAtual = $edicaoAtiva ?? $servicoEdicoes->resolverEdicaoAtiva($usuario, $edicoesLista);
    $gruposMenu = $navegacao->gruposPara($usuario, $edicaoAtual, somenteDisponiveis: true);
    $resumoContexto = $contexto->resumoContexto($usuario, $edicaoAtual);
    $ehAdmin = $contexto->ehAdministrador($usuario);
@endphp

<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $title }} · {{ config('app.name') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-dvh bg-canvas font-sans text-ink antialiased">
        <a
            href="#conteudo-principal"
            class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:rounded-lg focus:border focus:border-border-strong focus:bg-surface focus:px-3 focus:py-2 focus:text-sm focus:font-semibold focus:text-ink"
        >
            Pular para o conteúdo principal
        </a>

        {{-- Topbar móvel (< 1024px) --}}
        <header class="sticky top-0 z-30 flex h-14 items-center justify-between border-b border-border bg-surface px-4 lg:hidden">
            <div class="flex items-center gap-2.5">
                <button
                    type="button"
                    data-abrir-dialogo="jifms-mobile-drawer"
                    aria-controls="jifms-mobile-drawer"
                    aria-expanded="false"
                    aria-label="Abrir menu de navegação"
                    class="inline-flex size-9 items-center justify-center rounded-lg border border-border-strong bg-surface text-ink hover:bg-canvas"
                >
                    <x-ui.icon name="menu" />
                </button>

                <img
                    src="{{ asset('images/ifms-logo.png') }}"
                    alt="Logotipo do IFMS"
                    width="28"
                    height="28"
                    class="size-7 shrink-0 object-contain"
                >
                <span class="text-sm font-semibold tracking-tight text-ink">JIFMS Admin</span>
            </div>

            <x-ui.badge variant="neutral">{{ $usuario->perfil->label() }}</x-ui.badge>
        </header>

        {{-- Gaveta móvel (< 1024px) --}}
        <dialog id="jifms-mobile-drawer" class="jifms-drawer" closedby="any" aria-label="Menu de navegação">
            <div class="flex h-full flex-col justify-between p-4">
                <div>
                    <div class="flex items-center justify-between border-b border-surface-subtle pb-3.5">
                        <div class="flex items-center gap-2.5">
                            <img
                                src="{{ asset('images/ifms-logo.png') }}"
                                alt="Logotipo do IFMS"
                                width="32"
                                height="32"
                                class="size-8 shrink-0 object-contain"
                            >
                            <div>
                                <p class="text-[0.9375rem] leading-tight font-semibold tracking-tight">JIFMS Admin</p>
                                <p class="text-[0.7rem] text-ink-muted">Mesa de Arbitragem</p>
                            </div>
                        </div>

                        <button
                            type="button"
                            data-fechar-dialogo
                            autofocus
                            aria-label="Fechar menu de navegação"
                            class="inline-flex size-8 items-center justify-center rounded-lg text-ink-secondary hover:bg-canvas hover:text-ink"
                        >
                            <x-ui.icon name="fechar" />
                        </button>
                    </div>

                    <div class="mt-4">
                        <x-layouts.admin-nav
                            :gruposMenu="$gruposMenu"
                            :usuario="$usuario"
                            :resumoContexto="$resumoContexto"
                            navLabel="Navegação principal móvel"
                        />
                    </div>
                </div>

                <x-layouts.admin-operador :usuario="$usuario" :resumoContexto="$resumoContexto" class="mt-6" />
            </div>
        </dialog>

        {{-- Casca principal desktop + área fluida --}}
        <div class="lg:grid lg:min-h-dvh lg:grid-cols-[248px_minmax(0,1fr)]">
            {{-- Sidebar fixa desktop (>= 1024px) --}}
            <aside class="hidden border-r border-border bg-surface lg:sticky lg:top-0 lg:flex lg:h-dvh lg:flex-col lg:justify-between lg:px-3.5 lg:py-5">
                <div class="overflow-y-auto">
                    <div class="flex items-center gap-2.5 px-2 pb-5">
                        <img
                            src="{{ asset('images/ifms-logo.png') }}"
                            alt="Logotipo do IFMS"
                            width="32"
                            height="32"
                            class="size-8 shrink-0 object-contain"
                        >
                        <div class="min-w-0">
                            <p class="truncate text-[0.9375rem] leading-tight font-semibold tracking-tight text-ink">JIFMS Admin</p>
                            <p class="truncate text-xs text-ink-muted">Mesa de Arbitragem</p>
                        </div>
                    </div>

                    <x-layouts.admin-nav
                        :gruposMenu="$gruposMenu"
                        :usuario="$usuario"
                        :resumoContexto="$resumoContexto"
                    />
                </div>

                <x-layouts.admin-operador :usuario="$usuario" :resumoContexto="$resumoContexto" class="mt-4" />
            </aside>

            {{-- Conteúdo principal --}}
            <main id="conteudo-principal" tabindex="-1" class="min-w-0 focus:outline-none">
                <div class="mx-auto max-w-[1360px] space-y-6 px-4 py-6 sm:px-6 lg:px-8">
                    {{-- Cabeçalho operacional --}}
                    <header class="flex flex-col gap-4 border-b border-border pb-5 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0 space-y-1.5">
                            <h1 class="text-[1.375rem] leading-tight font-bold tracking-tight text-ink">{{ $title }}</h1>

                            <div class="flex flex-wrap items-center gap-2.5 text-xs text-ink-secondary">
                                @if ($edicoesLista->isNotEmpty())
                                    <form method="POST" action="{{ route('admin.edicao-ativa.update') }}" class="inline-flex items-center gap-2">
                                        @csrf
                                        <label for="seletor-edicao-ativa" class="sr-only">Edição ativa</label>
                                        <select
                                            id="seletor-edicao-ativa"
                                            name="evento_id"
                                            data-auto-submit
                                            class="rounded-md border border-border-strong bg-surface px-2.5 py-1 text-xs font-semibold text-ink focus:border-ifms-600"
                                        >
                                            @foreach ($edicoesLista as $opcaoEvento)
                                                <option value="{{ $opcaoEvento->id }}" @selected($edicaoAtual?->id === $opcaoEvento->id)>
                                                    {{ $opcaoEvento->nome }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <noscript>
                                            <button type="submit" class="rounded-md border border-border-strong bg-surface px-2 py-1 text-xs font-semibold text-ink">Aplicar</button>
                                        </noscript>
                                    </form>

                                    @if ($edicaoAtual)
                                        <span class="tabular-nums text-ink-muted">
                                            {{ $edicaoAtual->data_inicio_evento->format('d/m/Y') }} a {{ $edicaoAtual->data_fim_evento->format('d/m/Y') }}
                                            @if ($edicaoAtual->campusSede)
                                                · Sede {{ $edicaoAtual->campusSede->cidade }}
                                            @endif
                                        </span>
                                    @endif
                                @else
                                    <x-ui.badge variant="wait">
                                        {{ $ehAdmin ? 'Nenhuma edição cadastrada' : 'Sem edição vinculada' }}
                                    </x-ui.badge>
                                @endif
                            </div>
                        </div>

                        @isset($actions)
                            <div class="flex shrink-0 flex-wrap items-center gap-2">{{ $actions }}</div>
                        @endisset
                    </header>

                    {{ $slot }}
                </div>
            </main>
        </div>

        <x-ui.toast />
    </body>
</html>
