<?php

use App\Enums\ModalidadeEnsino;
use App\Enums\StatusDocumento;
use App\Enums\StatusInscricao;
use App\Enums\TipoDocumento;
use App\Enums\TipoParticipacaoDelegacao;
use App\Models\Delegacao;
use App\Models\Documento;
use App\Models\PessoaDelegacao;
use Illuminate\Database\QueryException;

it('permite delegacao do campus sede sem limite de atletas e visitante com limite positivo', function () {
    $sede = Delegacao::factory()->sedeIlimitada()->create();
    $visitante = Delegacao::factory()->create(['limite_atletas' => 30]);

    expect($sede->limite_atletas)->toBeNull()
        ->and($visitante->limite_atletas)->toBe(30);
});

it('rejeita delegacao com limite de atletas zero ou negativo', function () {
    expect(fn () => Delegacao::factory()->create(['limite_atletas' => 0]))
        ->toThrow(QueryException::class);
});

it('aceita estudante-atleta elegivel com frequencia exatamente 75 por cento e servidores sem dados academicos', function () {
    $estudante = PessoaDelegacao::factory()->estudanteAtleta()->create([
        'percentual_frequencia' => 75.00,
    ]);

    $servidor = PessoaDelegacao::factory()->servidorEdFisica()->create();
    $docente = PessoaDelegacao::factory()->docenteExterno()->create();

    expect($estudante->tipo_participacao)->toBe(TipoParticipacaoDelegacao::EstudanteAtleta)
        ->and($estudante->status_inscricao)->toBe(StatusInscricao::Pendente)
        ->and($estudante->cracha_liberado)->toBeFalse()
        ->and($estudante->percentual_frequencia)->toBe('75.00')
        ->and($servidor->tipo_participacao)->toBe(TipoParticipacaoDelegacao::ServidorEdFisica)
        ->and($docente->tipo_participacao)->toBe(TipoParticipacaoDelegacao::DocenteExterno);
});

it('rejeita estudante-atleta inelegivel diretamente no PostgreSQL', function (array $atributosInvalidos) {
    expect(fn () => PessoaDelegacao::factory()->estudanteAtleta()->create($atributosInvalidos))
        ->toThrow(QueryException::class);
})->with([
    'ensino EAD vedado' => [['modalidade_ensino' => ModalidadeEnsino::Ead]],
    'curso FIC vedado' => [['modalidade_ensino' => ModalidadeEnsino::Fic]],
    'matricula inativa' => [['matricula_ativa' => false]],
    'frequencia 74.99%' => [['percentual_frequencia' => 74.99]],
    'frequencia acima de 100%' => [['percentual_frequencia' => 100.01]],
    'sem matricula' => [['matricula' => null]],
    'sem curso' => [['curso' => null]],
    'sem nivel do curso' => [['nivel_curso' => null]],
]);

it('aceita documentos nos tres contextos e rejeita documento sem nenhum contexto', function () {
    $docPessoa = Documento::factory()->paraPessoa()->create();
    $docInscricao = Documento::factory()->paraPessoaDelegacao()->create();
    $docDelegacao = Documento::factory()->paraDelegacao()->create();

    expect($docPessoa->status_validacao)->toBe(StatusDocumento::Enviado)
        ->and($docInscricao->tipo)->toBe(TipoDocumento::BoletimFrequencia)
        ->and($docDelegacao->tipo)->toBe(TipoDocumento::TermoUnicoResponsaveis);
});

it('rejeita documento sem contexto vinculado', function () {
    expect(fn () => Documento::factory()->create([
        'pessoa_id' => null,
        'pessoa_delegacao_id' => null,
        'delegacao_id' => null,
    ]))->toThrow(QueryException::class);
});
