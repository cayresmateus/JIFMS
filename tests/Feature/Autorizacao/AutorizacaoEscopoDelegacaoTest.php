<?php

use App\Enums\PerfilUsuario;
use App\Enums\StatusInscricao;
use App\Enums\TipoOcorrencia;
use App\Models\ComissaoOrganizadora;
use App\Models\Competidor;
use App\Models\Confronto;
use App\Models\Delegacao;
use App\Models\DelegacaoCategoria;
use App\Models\Documento;
use App\Models\Evento;
use App\Models\EventoCategoria;
use App\Models\FaseCompeticao;
use App\Models\Ocorrencia;
use App\Models\Pessoa;
use App\Models\PessoaCompetidor;
use App\Models\PessoaDelegacao;
use App\Models\User;
use App\Support\ContextoAutorizacao;

function criarChefeDeDelegacao(Delegacao $delegacao): User
{
    $pessoa = Pessoa::factory()->create();

    PessoaDelegacao::factory()->chefeDelegacao()->create([
        'delegacao_id' => $delegacao->id,
        'pessoa_id' => $pessoa->id,
    ]);

    return User::factory()->chefeDelegacao()->comPessoa($pessoa)->create();
}

it('isola o Chefe de Delegacao a propria delegacao e bloqueia acesso a outros campi ou edicoes', function () {
    $evento2026 = Evento::factory()->create(['ano' => 2026]);
    $evento2025 = Evento::factory()->create(['ano' => 2025]);

    $delegDourados2026 = Delegacao::factory()->create(['evento_id' => $evento2026->id]);
    $delegCampoGrande2026 = Delegacao::factory()->create(['evento_id' => $evento2026->id]);
    $delegDourados2025 = Delegacao::factory()->create([
        'evento_id' => $evento2025->id,
        'campus_id' => $delegDourados2026->campus_id,
    ]);

    $chefeDourados = criarChefeDeDelegacao($delegDourados2026);

    $atletaDourados = PessoaDelegacao::factory()->estudanteAtleta()->create(['delegacao_id' => $delegDourados2026->id]);
    $atletaCG = PessoaDelegacao::factory()->estudanteAtleta()->create(['delegacao_id' => $delegCampoGrande2026->id]);
    $atleta2025 = PessoaDelegacao::factory()->estudanteAtleta()->create(['delegacao_id' => $delegDourados2025->id]);

    $docDourados = Documento::factory()->paraPessoaDelegacao($atletaDourados)->create();
    $docPessoalDourados = Documento::factory()->paraPessoa($atletaDourados->pessoa)->create();
    $docCG = Documento::factory()->paraDelegacao($delegCampoGrande2026)->create();

    $ec = EventoCategoria::factory()->create(['evento_id' => $evento2026->id]);
    $dcDourados = DelegacaoCategoria::factory()->create([
        'evento_id' => $evento2026->id,
        'delegacao_id' => $delegDourados2026->id,
        'evento_categoria_id' => $ec->id,
    ]);
    $compDourados = Competidor::factory()->create([
        'delegacao_categoria_id' => $dcDourados->id,
        'delegacao_id' => $delegDourados2026->id,
        'evento_categoria_id' => $ec->id,
    ]);
    $integranteDourados = PessoaCompetidor::factory()->create([
        'competidor_id' => $compDourados->id,
        'delegacao_id' => $delegDourados2026->id,
        'pessoa_delegacao_id' => $atletaDourados->id,
    ]);

    $fase = FaseCompeticao::factory()->create(['evento_categoria_id' => $ec->id]);
    $confronto = Confronto::factory()->create(['fase_id' => $fase->id, 'evento_categoria_id' => $ec->id]);

    $ocorrenciaDourados = Ocorrencia::factory()->create([
        'evento_id' => $evento2026->id,
        'pessoa_delegacao_id' => $atletaDourados->id,
        'tipo' => TipoOcorrencia::Protesto,
    ]);
    $ocorrenciaExpulsao = Ocorrencia::factory()->make([
        'evento_id' => $evento2026->id,
        'pessoa_delegacao_id' => $atletaDourados->id,
        'tipo' => TipoOcorrencia::Expulsao,
    ]);
    $ocorrenciaCG = Ocorrencia::factory()->create([
        'evento_id' => $evento2026->id,
        'pessoa_delegacao_id' => $atletaCG->id,
    ]);

    app(ContextoAutorizacao::class)->limpar();

    // Acesso permitido na própria delegação não ratificada
    expect($chefeDourados->can('view', $evento2026))->toBeTrue()
        ->and($chefeDourados->can('view', $delegDourados2026))->toBeTrue()
        ->and($chefeDourados->can('update', $atletaDourados))->toBeTrue()
        ->and($chefeDourados->can('delete', $atletaDourados))->toBeTrue()
        ->and($chefeDourados->can('view', $docDourados))->toBeTrue()
        ->and($chefeDourados->can('view', $docPessoalDourados))->toBeTrue()
        ->and($chefeDourados->can('delete', $docDourados))->toBeTrue()
        ->and($chefeDourados->can('update', $compDourados))->toBeTrue()
        ->and($chefeDourados->can('update', $integranteDourados))->toBeTrue()
        ->and($chefeDourados->can('view', $ocorrenciaDourados))->toBeTrue()
        ->and($chefeDourados->can('create', [$ocorrenciaDourados]))->toBeTrue();

    // Isolamento rigoroso contra outro campus, outra edição e ações fora do escopo
    expect($chefeDourados->can('view', $evento2025))->toBeFalse()
        ->and($chefeDourados->can('view', $delegCampoGrande2026))->toBeFalse()
        ->and($chefeDourados->can('view', $delegDourados2025))->toBeFalse()
        ->and($chefeDourados->can('view', $atletaCG))->toBeFalse()
        ->and($chefeDourados->can('view', $atleta2025))->toBeFalse()
        ->and($chefeDourados->can('view', $docCG))->toBeFalse()
        ->and($chefeDourados->can('aprovar', $docDourados))->toBeFalse()
        ->and($chefeDourados->can('rejeitar', $docDourados))->toBeFalse()
        ->and($chefeDourados->can('ratificar', $delegDourados2026))->toBeFalse()
        ->and($chefeDourados->can('lancarPlacar', $confronto))->toBeFalse()
        ->and($chefeDourados->can('view', $ocorrenciaCG))->toBeFalse()
        ->and($chefeDourados->can('create', [$ocorrenciaExpulsao]))->toBeFalse()
        ->and($chefeDourados->can('julgar', $ocorrenciaDourados))->toBeFalse();
});

it('coloca o Chefe de Delegacao em modo somente leitura apos a ratificacao da delegacao', function () {
    $evento = Evento::factory()->create();
    $delegacao = Delegacao::factory()->create([
        'evento_id' => $evento->id,
        'ratificada_em' => now(),
    ]);

    $chefe = criarChefeDeDelegacao($delegacao);
    $atleta = PessoaDelegacao::factory()->estudanteAtleta()->create(['delegacao_id' => $delegacao->id]);
    $documento = Documento::factory()->paraPessoaDelegacao($atleta)->create();
    $ec = EventoCategoria::factory()->create(['evento_id' => $evento->id]);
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
        'pessoa_delegacao_id' => $atleta->id,
    ]);

    app(ContextoAutorizacao::class)->limpar();

    // Consulta preservada
    expect($chefe->can('view', $delegacao))->toBeTrue()
        ->and($chefe->can('view', $atleta))->toBeTrue()
        ->and($chefe->can('view', $documento))->toBeTrue()
        ->and($chefe->can('view', $dc))->toBeTrue()
        ->and($chefe->can('view', $competidor))->toBeTrue()
        ->and($chefe->can('view', $integrante))->toBeTrue();

    // Qualquer escrita bloqueada após ratificação (Art. 13)
    expect($chefe->can('create', PessoaDelegacao::class))->toBeFalse()
        ->and($chefe->can('update', $atleta))->toBeFalse()
        ->and($chefe->can('delete', $atleta))->toBeFalse()
        ->and($chefe->can('create', [$documento]))->toBeFalse()
        ->and($chefe->can('delete', $documento))->toBeFalse()
        ->and($chefe->can('create', [$dc]))->toBeFalse()
        ->and($chefe->can('delete', $dc))->toBeFalse()
        ->and($chefe->can('update', $competidor))->toBeFalse()
        ->and($chefe->can('delete', $competidor))->toBeFalse()
        ->and($chefe->can('update', $integrante))->toBeFalse()
        ->and($chefe->can('update', $atleta->pessoa))->toBeFalse();

    // Secretaria vinculada à edição mantém permissão de ajuste excepcional pós-ratificação
    $pessoaSecretaria = Pessoa::factory()->create();
    ComissaoOrganizadora::factory()->create([
        'evento_id' => $evento->id,
        'pessoa_id' => $pessoaSecretaria->id,
    ]);
    $secretaria = User::factory()->comPessoa($pessoaSecretaria)->create(['perfil' => PerfilUsuario::Secretaria]);

    expect($secretaria->can('update', $atleta))->toBeTrue();
});

it('impede vazamento de documento com pessoa_id e pessoa_delegacao_id entre edicoes ou campi distintos', function () {
    $evento2025 = Evento::factory()->create(['ano' => 2025]);
    $evento2026 = Evento::factory()->create(['ano' => 2026]);

    $delegacao2025 = Delegacao::factory()->create(['evento_id' => $evento2025->id, 'ratificada_em' => null]);
    $delegacao2026 = Delegacao::factory()->create(['evento_id' => $evento2026->id, 'ratificada_em' => now()]);

    $chefe2025 = criarChefeDeDelegacao($delegacao2025);
    $chefe2026 = criarChefeDeDelegacao($delegacao2026);

    $pessoaSecretaria2025 = Pessoa::factory()->create();
    ComissaoOrganizadora::factory()->create([
        'evento_id' => $evento2025->id,
        'pessoa_id' => $pessoaSecretaria2025->id,
    ]);
    $secretaria2025 = User::factory()->comPessoa($pessoaSecretaria2025)->create(['perfil' => PerfilUsuario::Secretaria]);

    // Mesmo estudante participou em 2025 (não ratificada) e em 2026 (ratificada)
    $estudante = Pessoa::factory()->create();
    PessoaDelegacao::factory()->estudanteAtleta()->create([
        'delegacao_id' => $delegacao2025->id,
        'pessoa_id' => $estudante->id,
    ]);
    $inscricao2026 = PessoaDelegacao::factory()->estudanteAtleta()->create([
        'delegacao_id' => $delegacao2026->id,
        'pessoa_id' => $estudante->id,
    ]);

    // Documento específico da inscrição de 2026 também referenciando pessoa_id
    $doc2026 = Documento::factory()->paraPessoaDelegacao($inscricao2026)->create([
        'pessoa_id' => $estudante->id,
    ]);

    app(ContextoAutorizacao::class)->limpar();

    expect($chefe2025->can('view', $doc2026))->toBeFalse()
        ->and($chefe2025->can('delete', $doc2026))->toBeFalse()
        ->and($secretaria2025->can('view', $doc2026))->toBeFalse()
        ->and($secretaria2025->can('aprovar', $doc2026))->toBeFalse()
        ->and($chefe2026->can('view', $doc2026))->toBeTrue()
        ->and($chefe2026->can('delete', $doc2026))->toBeFalse();
});

it('revoga acesso de Chefe de Delegacao sobre participantes excluidos ou substituidos e seus documentos pessoais', function () {
    $evento = Evento::factory()->create();
    $delegacao = Delegacao::factory()->create(['evento_id' => $evento->id]);
    $chefe = criarChefeDeDelegacao($delegacao);

    $atletaExcluido = PessoaDelegacao::factory()->estudanteAtleta()->create([
        'delegacao_id' => $delegacao->id,
        'status_inscricao' => StatusInscricao::Excluida,
    ]);
    $atletaSubstituido = PessoaDelegacao::factory()->estudanteAtleta()->create([
        'delegacao_id' => $delegacao->id,
        'status_inscricao' => StatusInscricao::Substituida,
    ]);

    $docPessoalExcluido = Documento::factory()->paraPessoa($atletaExcluido->pessoa)->create();
    $docPessoalSubstituido = Documento::factory()->paraPessoa($atletaSubstituido->pessoa)->create();

    app(ContextoAutorizacao::class)->limpar();

    expect($chefe->can('view', $atletaExcluido->pessoa))->toBeFalse()
        ->and($chefe->can('update', $atletaExcluido->pessoa))->toBeFalse()
        ->and($chefe->can('view', $docPessoalExcluido))->toBeFalse()
        ->and($chefe->can('delete', $docPessoalExcluido))->toBeFalse()
        ->and($chefe->can('view', $atletaSubstituido->pessoa))->toBeFalse()
        ->and($chefe->can('view', $docPessoalSubstituido))->toBeFalse();
});
