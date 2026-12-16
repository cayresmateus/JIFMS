<?php

use App\Enums\FuncaoCompetidor;
use App\Enums\GeneroNaipe;
use App\Models\Categoria;
use App\Models\Competidor;
use App\Models\Delegacao;
use App\Models\DelegacaoCategoria;
use App\Models\Evento;
use App\Models\EventoCategoria;
use App\Models\Modalidade;
use App\Models\PessoaCompetidor;
use App\Models\PessoaDelegacao;
use Illuminate\Database\QueryException;

it('suporta modalidade individual com categoria por equipe, dois times da sede e multiplos atletas individuais', function () {
    $evento = Evento::factory()->create();
    $delegacaoSede = Delegacao::factory()->sedeIlimitada()->create(['evento_id' => $evento->id]);

    $tenisMesa = Modalidade::factory()->individual()->create(['nome' => 'Tênis de Mesa']);
    $catEquipe = Categoria::factory()->create([
        'modalidade_id' => $tenisMesa->id,
        'nome' => 'Equipe',
        'por_equipe' => true,
    ]);
    $ecTenisEquipe = EventoCategoria::factory()->create([
        'evento_id' => $evento->id,
        'categoria_id' => $catEquipe->id,
        'genero' => GeneroNaipe::Masculino,
        'max_inscritos_delegacao' => 3,
    ]);

    $inscricao = DelegacaoCategoria::factory()->create([
        'evento_id' => $evento->id,
        'delegacao_id' => $delegacaoSede->id,
        'evento_categoria_id' => $ecTenisEquipe->id,
    ]);

    $timeA = Competidor::factory()->create([
        'delegacao_categoria_id' => $inscricao->id,
        'delegacao_id' => $delegacaoSede->id,
        'evento_categoria_id' => $ecTenisEquipe->id,
        'nome_exibicao' => 'Campus Campo Grande A',
    ]);

    $timeB = Competidor::factory()->create([
        'delegacao_categoria_id' => $inscricao->id,
        'delegacao_id' => $delegacaoSede->id,
        'evento_categoria_id' => $ecTenisEquipe->id,
        'nome_exibicao' => 'Campus Campo Grande B',
    ]);

    $atleta1 = PessoaDelegacao::factory()->estudanteAtleta()->create(['delegacao_id' => $delegacaoSede->id]);
    $atleta2 = PessoaDelegacao::factory()->estudanteAtleta()->create(['delegacao_id' => $delegacaoSede->id]);

    $escalaA = PessoaCompetidor::factory()->create([
        'competidor_id' => $timeA->id,
        'delegacao_id' => $delegacaoSede->id,
        'pessoa_delegacao_id' => $atleta1->id,
        'funcao' => FuncaoCompetidor::Titular,
        'numero_camisa' => 10,
    ]);

    $escalaB = PessoaCompetidor::factory()->create([
        'competidor_id' => $timeB->id,
        'delegacao_id' => $delegacaoSede->id,
        'pessoa_delegacao_id' => $atleta2->id,
        'funcao' => FuncaoCompetidor::Titular,
        'numero_camisa' => 7,
    ]);

    expect($tenisMesa->is_individual)->toBeTrue()
        ->and($catEquipe->por_equipe)->toBeTrue()
        ->and($inscricao->competidores)->toHaveCount(2)
        ->and($escalaA->numero_camisa)->toBe(10)
        ->and($escalaB->funcao)->toBe(FuncaoCompetidor::Titular);
});

it('rejeita inscricao delegacao-categoria cruzando eventos diferentes via FK composta', function () {
    $eventoA = Evento::factory()->create();
    $eventoB = Evento::factory()->create();

    $delegacaoA = Delegacao::factory()->create(['evento_id' => $eventoA->id]);
    $eventoCatB = EventoCategoria::factory()->create(['evento_id' => $eventoB->id]);

    expect(fn () => DelegacaoCategoria::factory()->create([
        'evento_id' => $eventoA->id,
        'delegacao_id' => $delegacaoA->id,
        'evento_categoria_id' => $eventoCatB->id,
    ]))->toThrow(QueryException::class);
});

it('rejeita vincular pessoa de outra delegacao a um competidor via FK composta', function () {
    $evento = Evento::factory()->create();
    $delegacaoA = Delegacao::factory()->create(['evento_id' => $evento->id]);
    $delegacaoB = Delegacao::factory()->create(['evento_id' => $evento->id]);
    $eventoCat = EventoCategoria::factory()->create(['evento_id' => $evento->id]);

    $inscricaoA = DelegacaoCategoria::factory()->create([
        'evento_id' => $evento->id,
        'delegacao_id' => $delegacaoA->id,
        'evento_categoria_id' => $eventoCat->id,
    ]);

    $competidorA = Competidor::factory()->create([
        'delegacao_categoria_id' => $inscricaoA->id,
        'delegacao_id' => $delegacaoA->id,
        'evento_categoria_id' => $eventoCat->id,
    ]);

    $atletaB = PessoaDelegacao::factory()->estudanteAtleta()->create([
        'delegacao_id' => $delegacaoB->id,
    ]);

    expect(fn () => PessoaCompetidor::factory()->create([
        'competidor_id' => $competidorA->id,
        'delegacao_id' => $delegacaoA->id,
        'pessoa_delegacao_id' => $atletaB->id,
    ]))->toThrow(QueryException::class);
});

it('rejeita numero de camisa zero ou negativo em pessoas_competidores', function () {
    expect(fn () => PessoaCompetidor::factory()->create(['numero_camisa' => 0]))
        ->toThrow(QueryException::class);
});
