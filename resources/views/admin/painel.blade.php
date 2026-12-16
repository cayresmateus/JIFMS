<x-layouts.admin title="Central de Operações" :edicaoAtiva="$edicaoAtiva" :edicoesAcessiveis="$edicoesAcessiveis">
    @if ($semPessoaVinculada)
        <div role="status" class="flex items-start gap-3 rounded-xl border border-warning-border bg-warning-bg px-4 py-3 text-sm text-warning-ink">
            <x-ui.icon name="alerta" class="mt-0.5 shrink-0" />
            <div>
                <p class="font-semibold">Conta sem vinculação a uma pessoa cadastrada</p>
                <p class="mt-0.5 text-xs">
                    Sua conta está ativa, mas ainda não está vinculada a um cadastro civil ou portaria de edição. Solicite o vínculo à Coordenação Geral para operar nos módulos da edição.
                </p>
            </div>
        </div>
    @elseif ($edicaoAtiva === null)
        <x-ui.empty-state
            :title="auth()->user()->perfil === \App\Enums\PerfilUsuario::Administrador ? 'Nenhuma edição cadastrada' : 'Sem edição vinculada'"
            :description="auth()->user()->perfil === \App\Enums\PerfilUsuario::Administrador
                ? 'Cadastre ou carregue a edição oficial do JIFMS para visualizar os indicadores operacionais.'
                : 'Sua conta ainda não possui designação ativa em nenhuma comissão organizadora ou delegação de edição.'"
            icon="calendario"
        />
    @else
        {{-- Faixa dos 4 indicadores reais --}}
        <section aria-label="Indicadores da edição" class="grid grid-cols-2 gap-3.5 sm:gap-4 lg:grid-cols-4">
            @foreach ($indicadores as $kpi)
                <x-ui.kpi-card
                    :label="$kpi['label']"
                    :value="$kpi['value']"
                    :meta="$kpi['meta']"
                    :tone="$kpi['tone']"
                />
            @endforeach
        </section>

        {{-- Grade operacional em duas colunas --}}
        <div class="grid grid-cols-1 items-start gap-5 xl:grid-cols-[1.65fr_1fr]">
            <x-ui.card title="Panorama da edição ativa" subtitle="Parâmetros oficiais registrados para esta edição dos Jogos">
                <x-slot:header>
                    <x-ui.badge variant="approved">{{ $edicaoAtiva->etapa->label() }}</x-ui.badge>
                </x-slot:header>

                <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                    <div class="rounded-lg border border-surface-subtle bg-canvas px-3.5 py-2.5">
                        <dt class="text-xs font-semibold text-ink-muted">Campus sede</dt>
                        <dd class="mt-1 font-semibold text-ink">{{ $edicaoAtiva->campusSede->nome }} ({{ $edicaoAtiva->campusSede->sigla }})</dd>
                    </div>

                    <div class="rounded-lg border border-surface-subtle bg-canvas px-3.5 py-2.5">
                        <dt class="text-xs font-semibold text-ink-muted">Período do evento</dt>
                        <dd class="tabular-nums mt-1 font-semibold text-ink">
                            {{ $edicaoAtiva->data_inicio_evento->format('d/m/Y') }} a {{ $edicaoAtiva->data_fim_evento->format('d/m/Y') }}
                        </dd>
                    </div>

                    <div class="rounded-lg border border-surface-subtle bg-canvas px-3.5 py-2.5">
                        <dt class="text-xs font-semibold text-ink-muted">Janela de inscrições</dt>
                        <dd class="tabular-nums mt-1 font-semibold text-ink">
                            {{ $edicaoAtiva->data_inicio_inscricao->format('d/m/Y') }} a {{ $edicaoAtiva->data_fim_inscricao->format('d/m/Y') }}
                        </dd>
                    </div>

                    <div class="rounded-lg border border-surface-subtle bg-canvas px-3.5 py-2.5">
                        <dt class="text-xs font-semibold text-ink-muted">Limite de realocação</dt>
                        <dd class="tabular-nums mt-1 font-semibold text-ink">
                            {{ $edicaoAtiva->data_limite_realocacao->format('d/m/Y H:i') }}
                        </dd>
                    </div>

                    <div class="rounded-lg border border-surface-subtle bg-canvas px-3.5 py-2.5">
                        <dt class="text-xs font-semibold text-ink-muted">Elegibilidade etária</dt>
                        <dd class="tabular-nums mt-1 font-semibold text-ink">Nascidos a partir de {{ $edicaoAtiva->ano_nascimento_minimo }}</dd>
                    </div>

                    <div class="rounded-lg border border-surface-subtle bg-canvas px-3.5 py-2.5">
                        <dt class="text-xs font-semibold text-ink-muted">Limites por delegação</dt>
                        <dd class="tabular-nums mt-1 font-semibold text-ink">
                            Até {{ $edicaoAtiva->limite_atletas_delegacao }} atletas (sede ilimitada) · mín. {{ $edicaoAtiva->min_servidores_delegacao }} servidores
                        </dd>
                    </div>
                </dl>
            </x-ui.card>

            <x-ui.card title="Seu escopo operacional" subtitle="Permissões ativas para o perfil autenticado">
                <div class="space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2 rounded-lg border border-ifms-200 bg-ifms-50 px-3.5 py-2.5">
                        <div>
                            <p class="text-xs font-semibold text-ifms-800">Perfil operacional</p>
                            <p class="text-sm font-semibold text-ifms-700">{{ auth()->user()->perfil->label() }}</p>
                        </div>
                        <x-ui.badge variant="approved">Ativo</x-ui.badge>
                    </div>

                    @if ($delegacaoDoChefe)
                        <div class="space-y-1.5 rounded-lg border border-border bg-canvas px-3.5 py-3 text-xs text-ink-secondary">
                            <p class="font-semibold text-ink">{{ $delegacaoDoChefe->campus->nome }}</p>
                            @if ($delegacaoDoChefe->ratificada_em)
                                <p>Delegação ratificada em <span class="tabular-nums font-semibold">{{ $delegacaoDoChefe->ratificada_em->format('d/m/Y H:i') }}</span> (modo somente leitura).</p>
                            @else
                                <p>Delegação aberta para gestão de participantes, categorias e envio de documentos até a ratificação.</p>
                            @endif
                        </div>
                    @endif

                    <p class="text-xs leading-relaxed text-ink-secondary">
                        Os módulos operacionais desta edição (cadastros institucionais, inscrições, homologação documental, chaves e súmulas) serão habilitados progressivamente na barra lateral conforme seu perfil.
                    </p>
                </div>
            </x-ui.card>
        </div>
    @endif
</x-layouts.admin>
