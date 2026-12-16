<?php

use App\Enums\PerfilUsuario;
use App\Enums\StatusDocumento;
use App\Enums\StatusInscricao;
use App\Enums\TipoComissao;
use App\Models\ComissaoOrganizadora;
use App\Models\Delegacao;
use App\Models\Documento;
use App\Models\Evento;
use App\Models\Pessoa;
use App\Models\PessoaDelegacao;
use App\Models\User;
use App\Support\EdicaoAtivaService;
use App\Support\NavegacaoAdministrativa;
use App\Support\PainelResumoService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Blade;

it('exibe a Central de Operacoes com os 4 KPIs reais da edicao JIFMS 2026 e casca do DESIGN.md', function () {
    $this->seed(DatabaseSeeder::class);

    $admin = User::query()->where('perfil', PerfilUsuario::Administrador)->firstOrFail();

    $this->actingAs($admin)
        ->get(route('admin.painel'))
        ->assertOk()
        ->assertSee('Central de Operações')
        ->assertSee('JIFMS Admin')
        ->assertSee('JIFMS Campo Grande 2026')
        ->assertSee('Delegações inscritas')
        ->assertSee('Categorias habilitadas')
        ->assertSee('22')
        ->assertSee('Documentos pendentes')
        ->assertSee('Confrontos registrados')
        ->assertSee('Pular para o conteúdo principal')
        ->assertSee('jifms-mobile-drawer', false)
        ->assertSee('Sair');
});

it('filtra o seletor de edicoes por vinculo ativo, persiste troca na sessao e bloqueia edicao sem vinculo', function () {
    $evento2025 = Evento::factory()->create(['nome' => 'JIFMS 2025', 'ano' => 2025]);
    $evento2026 = Evento::factory()->create(['nome' => 'JIFMS 2026', 'ano' => 2026]);

    $admin = User::factory()->administrador()->create();

    $this->actingAs($admin)
        ->get(route('admin.painel'))
        ->assertOk()
        ->assertSee('JIFMS 2026')
        ->assertSee('JIFMS 2025');

    $this->actingAs($admin)
        ->post(route('admin.edicao-ativa.update'), ['evento_id' => $evento2025->id])
        ->assertRedirect(route('admin.painel'))
        ->assertSessionHas(EdicaoAtivaService::CHAVE_SESSAO, $evento2025->id);

    $this->flushSession();

    // Operador não-administrador vinculado apenas a 2026 não vê 2025 no seletor e leva 403 se tentar forçar
    $pessoa = Pessoa::factory()->create();
    ComissaoOrganizadora::factory()->create([
        'evento_id' => $evento2026->id,
        'pessoa_id' => $pessoa->id,
        'comissao' => TipoComissao::Desportos,
    ]);
    $mesario = User::factory()->mesario()->comPessoa($pessoa)->create();

    $this->actingAs($mesario)
        ->get(route('admin.painel'))
        ->assertOk()
        ->assertSee('JIFMS 2026')
        ->assertDontSee('JIFMS 2025')
        ->assertSee('Partidas em andamento');

    $this->actingAs($mesario)
        ->post(route('admin.edicao-ativa.update'), ['evento_id' => $evento2025->id])
        ->assertForbidden()
        ->assertSee('Acesso restrito');
});

it('faz fallback automatico quando a edicao salva na sessao nao existe mais ou perde vinculo', function () {
    $evento2026 = Evento::factory()->create(['nome' => 'JIFMS 2026', 'ano' => 2026]);
    $admin = User::factory()->administrador()->create();

    $this->actingAs($admin)
        ->withSession([EdicaoAtivaService::CHAVE_SESSAO => 999999])
        ->get(route('admin.painel'))
        ->assertOk()
        ->assertSee('JIFMS 2026')
        ->assertSessionHas(EdicaoAtivaService::CHAVE_SESSAO, $evento2026->id);
});

it('exibe estado Sem edicao vinculada para conta sem pessoa ou sem designacao e nao falha sem edicoes no banco', function () {
    $secretariaSemPessoa = User::factory()->secretaria()->create(['pessoa_id' => null]);

    $this->actingAs($secretariaSemPessoa)
        ->get(route('admin.painel'))
        ->assertOk()
        ->assertSee('Sem edição vinculada')
        ->assertSee('Conta sem vinculação a uma pessoa cadastrada');

    $admin = User::factory()->administrador()->create();

    $this->actingAs($admin)
        ->get(route('admin.painel'))
        ->assertOk()
        ->assertSee('Nenhuma edição cadastrada');
});

it('exibe KPIs isolados da propria delegacao para o Chefe de Delegacao sem vazar dados de outros campi', function () {
    $evento = Evento::factory()->create(['nome' => 'JIFMS 2026']);
    $delegacaoDourados = Delegacao::factory()->create(['evento_id' => $evento->id, 'limite_atletas' => 30]);
    $delegacaoCG = Delegacao::factory()->sedeIlimitada()->create(['evento_id' => $evento->id]);

    $pessoaChefe = Pessoa::factory()->create();
    PessoaDelegacao::factory()->chefeDelegacao()->create([
        'delegacao_id' => $delegacaoDourados->id,
        'pessoa_id' => $pessoaChefe->id,
    ]);
    PessoaDelegacao::factory()->estudanteAtleta()->count(2)->create(['delegacao_id' => $delegacaoDourados->id]);
    $atletaExcluido = PessoaDelegacao::factory()->estudanteAtleta()->create([
        'delegacao_id' => $delegacaoDourados->id,
        'status_inscricao' => StatusInscricao::Excluida,
    ]);
    Documento::factory()->paraPessoa($pessoaChefe)->create(['status_validacao' => StatusDocumento::Enviado]);
    Documento::factory()->paraPessoa($atletaExcluido->pessoa)->create(['status_validacao' => StatusDocumento::Enviado]);
    PessoaDelegacao::factory()->estudanteAtleta()->count(5)->create(['delegacao_id' => $delegacaoCG->id]);

    $chefe = User::factory()->chefeDelegacao()->comPessoa($pessoaChefe)->create();
    $resumo = app(PainelResumoService::class)->indicadores($chefe, $evento);

    // 1 chefe + 2 atletas ativos (ignora o excluído) = 3; 1 documento pessoal pendente (ignora o do excluído)
    expect($resumo[0]['value'])->toBe('3')
        ->and($resumo[1]['value'])->toBe('1');

    $this->actingAs($chefe)
        ->get(route('admin.painel'))
        ->assertOk()
        ->assertSee('Participantes da delegação')
        ->assertSee($delegacaoDourados->campus->nome)
        ->assertDontSee($delegacaoCG->campus->nome)
        ->assertSee('Em preparação');
});

it('filtra corretamente o registro central de navegacao para a Fase 2 e para modulos futuros por perfil', function () {
    $evento = Evento::factory()->create();
    $pessoa = Pessoa::factory()->create();
    ComissaoOrganizadora::factory()->create([
        'evento_id' => $evento->id,
        'pessoa_id' => $pessoa->id,
        'comissao' => TipoComissao::Desportos,
    ]);

    $admin = User::factory()->administrador()->create();
    $mesario = User::factory()->mesario()->comPessoa($pessoa)->create();

    $pessoaSecretaria = Pessoa::factory()->create();
    ComissaoOrganizadora::factory()->create(['evento_id' => $evento->id, 'pessoa_id' => $pessoaSecretaria->id]);
    $secretaria = User::factory()->secretaria()->comPessoa($pessoaSecretaria)->create();

    $delegacao = Delegacao::factory()->create(['evento_id' => $evento->id]);
    $pessoaChefeDelegacao = Pessoa::factory()->create();
    PessoaDelegacao::factory()->chefeDelegacao()->create([
        'delegacao_id' => $delegacao->id,
        'pessoa_id' => $pessoaChefeDelegacao->id,
    ]);
    $chefeDelegacao = User::factory()->chefeDelegacao()->comPessoa($pessoaChefeDelegacao)->create();

    $navegacao = app(NavegacaoAdministrativa::class);

    // Fase 2 (somenteDisponiveis = true): apenas Central de Operações clicável
    $disponiveisAdmin = collect($navegacao->gruposPara($admin, $evento, somenteDisponiveis: true))->flatten(1)->pluck('id')->all();
    $disponiveisMesario = collect($navegacao->gruposPara($mesario, $evento, somenteDisponiveis: true))->flatten(1)->pluck('id')->all();

    expect($disponiveisAdmin)->toBe(['painel'])
        ->and($disponiveisMesario)->toBe(['painel']);

    // Catálogo completo (somenteDisponiveis = false): respeita permissões reais por perfil
    $todosAdmin = collect($navegacao->gruposPara($admin, $evento, somenteDisponiveis: false))->flatten(1)->pluck('id')->all();
    $todosMesario = collect($navegacao->gruposPara($mesario, $evento, somenteDisponiveis: false))->flatten(1)->pluck('id')->all();
    $todosSecretaria = collect($navegacao->gruposPara($secretaria, $evento, somenteDisponiveis: false))->flatten(1)->pluck('id')->all();
    $todosChefeDelegacao = collect($navegacao->gruposPara($chefeDelegacao, $evento, somenteDisponiveis: false))->flatten(1)->pluck('id')->all();

    expect($todosAdmin)->toContain('campi', 'eventos', 'modalidades', 'usuarios', 'documentos', 'confrontos')
        ->and($todosMesario)->toContain('painel', 'confrontos', 'ocorrencias')
        ->and($todosMesario)->not->toContain('campi', 'eventos', 'documentos', 'usuarios')
        ->and($todosSecretaria)->toContain('painel', 'delegacoes', 'documentos', 'comissoes')
        ->and($todosSecretaria)->not->toContain('campi', 'eventos', 'modalidades', 'usuarios')
        ->and($todosChefeDelegacao)->toContain('painel', 'delegacoes', 'documentos', 'confrontos')
        ->and($todosChefeDelegacao)->not->toContain('comissoes', 'campi', 'eventos', 'modalidades', 'usuarios');
});

it('renderiza todos os componentes UI reutilizaveis com as classes semanticas do DESIGN.md', function () {
    $html = Blade::render(<<<'BLADE'
        <x-ui.badge variant="live">Em andamento</x-ui.badge>
        <x-ui.badge variant="wo">W.O.</x-ui.badge>
        <x-ui.input name="contato" label="E-mail" type="email" />
        <x-ui.select name="naipe" label="Naipe" :options="['M' => 'Masculino']" selected="M" />
        <x-ui.kpi-card label="Ativos" value="4" :active="true" />
        <x-ui.kpi-card label="Filtro" value="2" :active="true" :interactive="true" />
        <x-ui.toast tipo="erro" mensagem="Falha ao salvar" />
        <x-ui.table caption="Partidas do dia">
            <x-slot:head>
                <tr><th>Confronto</th></tr>
            </x-slot:head>
            <tr><td class="jifms-cell-primary">CG × DR</td></tr>
        </x-ui.table>
        <x-ui.dialog id="teste-dialog" title="Confirmar ação">
            <p>Conteúdo do diálogo.</p>
        </x-ui.dialog>
    BLADE);

    expect($html)
        ->toContain('jifms-badge-live')
        ->toContain('jifms-live-dot')
        ->toContain('jifms-badge-wo')
        ->toContain('spellcheck="false"')
        ->toContain('data-active="true"')
        ->toContain('aria-pressed="true"')
        ->toContain('role="alert"')
        ->toContain('Falha ao salvar')
        ->toContain('jifms-table-wrapper')
        ->toContain('jifms-responsive-table')
        ->toContain('class="jifms-dialog"')
        ->toContain('closedby="any"');
});
