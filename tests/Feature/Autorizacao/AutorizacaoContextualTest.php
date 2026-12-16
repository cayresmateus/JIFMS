<?php

use App\Enums\PerfilUsuario;
use App\Enums\TipoComissao;
use App\Models\Campus;
use App\Models\Categoria;
use App\Models\ComissaoOrganizadora;
use App\Models\Competidor;
use App\Models\Confronto;
use App\Models\ConfrontoCompetidor;
use App\Models\Delegacao;
use App\Models\DelegacaoCategoria;
use App\Models\Documento;
use App\Models\Evento;
use App\Models\EventoCategoria;
use App\Models\FaseCompeticao;
use App\Models\Grupo;
use App\Models\GrupoCompetidor;
use App\Models\Modalidade;
use App\Models\Ocorrencia;
use App\Models\Pessoa;
use App\Models\PessoaCompetidor;
use App\Models\PessoaDelegacao;
use App\Models\User;
use App\Support\ContextoAutorizacao;

function criarUsuarioNaComissao(PerfilUsuario $perfil, Evento $evento, TipoComissao $comissao = TipoComissao::Desportos): User
{
    $pessoa = Pessoa::factory()->create();

    ComissaoOrganizadora::factory()->create([
        'evento_id' => $evento->id,
        'pessoa_id' => $pessoa->id,
        'comissao' => $comissao,
    ]);

    return User::factory()->comPessoa($pessoa)->create(['perfil' => $perfil]);
}

it('concede acesso total ao administrador ativo e bloqueia administrador inativo', function () {
    $admin = User::factory()->administrador()->create();
    $adminInativo = User::factory()->administrador()->create(['ativo' => false]);

    $campus = Campus::factory()->create();
    $evento = Evento::factory()->create();
    $ocorrencia = Ocorrencia::factory()->create(['evento_id' => $evento->id]);
    $outraConta = User::factory()->mesario()->create();

    expect($admin->can('create', Campus::class))->toBeTrue()
        ->and($admin->can('delete', $campus))->toBeTrue()
        ->and($admin->can('delete', $evento))->toBeTrue()
        ->and($admin->can('julgar', $ocorrencia))->toBeTrue()
        ->and($admin->can('update', $outraConta))->toBeTrue()
        ->and($adminInativo->can('view', $evento))->toBeFalse()
        ->and($adminInativo->can('create', Campus::class))->toBeFalse()
        ->and($adminInativo->can('julgar', $ocorrencia))->toBeFalse();
});

it('exige vinculo explicito na edicao para todos os perfis nao-administradores', function (PerfilUsuario $perfil) {
    $eventoA = Evento::factory()->create();
    $eventoB = Evento::factory()->create();

    $ecA = EventoCategoria::factory()->create(['evento_id' => $eventoA->id]);
    $ecB = EventoCategoria::factory()->create(['evento_id' => $eventoB->id]);

    $faseA = FaseCompeticao::factory()->create(['evento_categoria_id' => $ecA->id]);
    $faseB = FaseCompeticao::factory()->create(['evento_categoria_id' => $ecB->id]);

    $confrontoA = Confronto::factory()->create(['fase_id' => $faseA->id, 'evento_categoria_id' => $ecA->id]);
    $confrontoB = Confronto::factory()->create(['fase_id' => $faseB->id, 'evento_categoria_id' => $ecB->id]);

    $usuario = criarUsuarioNaComissao($perfil, $eventoA);
    $semPessoa = User::factory()->create(['perfil' => $perfil, 'pessoa_id' => null]);

    expect($usuario->can('view', $eventoA))->toBeTrue()
        ->and($usuario->can('view', $eventoB))->toBeFalse()
        ->and($usuario->can('view', $confrontoA))->toBeTrue()
        ->and($usuario->can('view', $confrontoB))->toBeFalse()
        ->and($semPessoa->can('view', $eventoA))->toBeFalse()
        ->and($semPessoa->can('viewAny', Campus::class))->toBeFalse();
})->with([
    'Secretaria' => [PerfilUsuario::Secretaria],
    'Chefe de Comissao' => [PerfilUsuario::ChefeComissao],
    'Auxiliar de Comissao' => [PerfilUsuario::AuxiliarComissao],
    'Mesario' => [PerfilUsuario::Mesario],
]);

it('aplica a matriz de permissoes de Secretaria, Chefe de Comissao, Auxiliar e Mesario na edicao vinculada', function () {
    $evento = Evento::factory()->create();
    $campus = Campus::factory()->create();
    $modalidade = Modalidade::factory()->create();
    $categoria = Categoria::factory()->create(['modalidade_id' => $modalidade->id]);
    $ec = EventoCategoria::factory()->create(['evento_id' => $evento->id, 'categoria_id' => $categoria->id]);
    $delegacao = Delegacao::factory()->create(['evento_id' => $evento->id, 'campus_id' => $campus->id]);
    $participante = PessoaDelegacao::factory()->estudanteAtleta()->create(['delegacao_id' => $delegacao->id]);
    $documento = Documento::factory()->paraPessoaDelegacao($participante)->create();
    $dc = DelegacaoCategoria::factory()->create([
        'evento_id' => $evento->id,
        'delegacao_id' => $delegacao->id,
        'evento_categoria_id' => $ec->id,
    ]);
    $competidor = Competidor::factory()->create([
        'delegacao_categoria_id' => $dc->id,
        'delegacao_id' => $delegacao->id,
        'evento_categoria_id' => $ec->id,
    ]);
    $integrante = PessoaCompetidor::factory()->create([
        'competidor_id' => $competidor->id,
        'delegacao_id' => $delegacao->id,
        'pessoa_delegacao_id' => $participante->id,
    ]);
    $fase = FaseCompeticao::factory()->create(['evento_categoria_id' => $ec->id]);
    $grupo = Grupo::factory()->create(['fase_id' => $fase->id, 'evento_categoria_id' => $ec->id]);
    $gc = GrupoCompetidor::factory()->create([
        'grupo_id' => $grupo->id,
        'evento_categoria_id' => $ec->id,
        'competidor_id' => $competidor->id,
    ]);
    $confronto = Confronto::factory()->create([
        'fase_id' => $fase->id,
        'evento_categoria_id' => $ec->id,
        'grupo_id' => $grupo->id,
    ]);
    $resultado = ConfrontoCompetidor::factory()->create([
        'confronto_id' => $confronto->id,
        'evento_categoria_id' => $ec->id,
        'competidor_id' => $competidor->id,
    ]);
    $membroComissao = ComissaoOrganizadora::factory()->create(['evento_id' => $evento->id]);

    $secretaria = criarUsuarioNaComissao(PerfilUsuario::Secretaria, $evento);
    $chefeComissao = criarUsuarioNaComissao(PerfilUsuario::ChefeComissao, $evento, TipoComissao::Desportos);
    $auxiliar = criarUsuarioNaComissao(PerfilUsuario::AuxiliarComissao, $evento, TipoComissao::Desportos);
    $mesario = criarUsuarioNaComissao(PerfilUsuario::Mesario, $evento, TipoComissao::Desportos);
    $outraConta = User::factory()->mesario()->create();

    app(ContextoAutorizacao::class)->limpar();

    // Secretaria: homologa documentos/inscrições e libera crachás; não altera campi/eventos/chaves/contas
    expect($secretaria->can('view', $documento))->toBeTrue()
        ->and($secretaria->can('aprovar', $documento))->toBeTrue()
        ->and($secretaria->can('rejeitar', $documento))->toBeTrue()
        ->and($secretaria->can('ratificar', $delegacao))->toBeTrue()
        ->and($secretaria->can('ratificar', $participante))->toBeTrue()
        ->and($secretaria->can('liberarCracha', $participante))->toBeTrue()
        ->and($secretaria->can('ratificar', $dc))->toBeTrue()
        ->and($secretaria->can('update', $participante->pessoa))->toBeTrue()
        ->and($secretaria->can('create', Campus::class))->toBeFalse()
        ->and($secretaria->can('update', $evento))->toBeFalse()
        ->and($secretaria->can('create', FaseCompeticao::class))->toBeFalse()
        ->and($secretaria->can('view', $outraConta))->toBeFalse();

    // Chefe de Comissão: gerencia fases, grupos, confrontos, homologa placares; não vê documentos
    expect($chefeComissao->can('update', $ec))->toBeTrue()
        ->and($chefeComissao->can('update', $competidor))->toBeTrue()
        ->and($chefeComissao->can('delete', $fase))->toBeTrue()
        ->and($chefeComissao->can('delete', $grupo))->toBeTrue()
        ->and($chefeComissao->can('delete', $gc))->toBeTrue()
        ->and($chefeComissao->can('lancarPlacar', $confronto))->toBeTrue()
        ->and($chefeComissao->can('homologar', $confronto))->toBeTrue()
        ->and($chefeComissao->can('delete', $resultado))->toBeTrue()
        ->and($chefeComissao->can('view', $integrante))->toBeTrue()
        ->and($chefeComissao->can('view', $membroComissao))->toBeTrue()
        ->and($chefeComissao->can('view', $documento))->toBeFalse()
        ->and($chefeComissao->can('create', Modalidade::class))->toBeFalse()
        ->and($chefeComissao->can('viewAny', User::class))->toBeFalse();

    // Auxiliar de Comissão: cria/edita fases, grupos e agenda de confrontos; não exclui nem homologa nem vê documentos
    expect($auxiliar->can('create', [$fase]))->toBeTrue()
        ->and($auxiliar->can('update', $grupo))->toBeTrue()
        ->and($auxiliar->can('update', $confronto))->toBeTrue()
        ->and($auxiliar->can('update', $resultado))->toBeTrue()
        ->and($auxiliar->can('delete', $fase))->toBeFalse()
        ->and($auxiliar->can('homologar', $confronto))->toBeFalse()
        ->and($auxiliar->can('view', $documento))->toBeFalse();

    // Mesário: consulta confrontos e lança placar; sem acesso a documentos, pessoas civis ou delegações
    expect($mesario->can('view', $confronto))->toBeTrue()
        ->and($mesario->can('lancarPlacar', $confronto))->toBeTrue()
        ->and($mesario->can('update', $resultado))->toBeTrue()
        ->and($mesario->can('homologar', $confronto))->toBeFalse()
        ->and($mesario->can('view', $documento))->toBeFalse()
        ->and($mesario->can('view', $participante))->toBeFalse()
        ->and($mesario->can('view', $participante->pessoa))->toBeFalse()
        ->and($mesario->can('create', Categoria::class))->toBeFalse();
});

it('restringe julgamento de ocorrencias a Administrador, Comissao Disciplinar e Coordenacao Geral', function () {
    $evento = Evento::factory()->create();
    $ocorrencia = Ocorrencia::factory()->create(['evento_id' => $evento->id]);

    $chefeDisciplinar = criarUsuarioNaComissao(PerfilUsuario::ChefeComissao, $evento, TipoComissao::Disciplinar);
    $chefeCoordenacao = criarUsuarioNaComissao(PerfilUsuario::ChefeComissao, $evento, TipoComissao::CoordenacaoGeral);
    $chefeSaude = criarUsuarioNaComissao(PerfilUsuario::ChefeComissao, $evento, TipoComissao::Saude);
    $auxiliarDisciplinar = criarUsuarioNaComissao(PerfilUsuario::AuxiliarComissao, $evento, TipoComissao::Disciplinar);
    $secretaria = criarUsuarioNaComissao(PerfilUsuario::Secretaria, $evento, TipoComissao::CoordenacaoGeral);
    $mesario = criarUsuarioNaComissao(PerfilUsuario::Mesario, $evento, TipoComissao::Desportos);

    expect($chefeDisciplinar->can('julgar', $ocorrencia))->toBeTrue()
        ->and($chefeCoordenacao->can('julgar', $ocorrencia))->toBeTrue()
        ->and($chefeSaude->can('julgar', $ocorrencia))->toBeFalse()
        ->and($auxiliarDisciplinar->can('julgar', $ocorrencia))->toBeFalse()
        ->and($secretaria->can('julgar', $ocorrencia))->toBeFalse()
        ->and($mesario->can('julgar', $ocorrencia))->toBeFalse()
        ->and($mesario->can('create', [$ocorrencia]))->toBeTrue();
});

it('exibe pagina institucional 403 em pt-BR quando acesso e negado em rota protegida', function () {
    $eventoA = Evento::factory()->create();
    $eventoB = Evento::factory()->create();
    $mesario = criarUsuarioNaComissao(PerfilUsuario::Mesario, $eventoA);

    $this->actingAs($mesario)
        ->post(route('admin.edicao-ativa.update'), ['evento_id' => $eventoB->id])
        ->assertForbidden()
        ->assertSee('Acesso restrito')
        ->assertSee('Voltar à Central de Operações');
});
