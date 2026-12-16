<?php

use App\Enums\EtapaEvento;
use App\Enums\PapelComissao;
use App\Enums\TipoComissao;
use App\Models\Campus;
use App\Models\ComissaoOrganizadora;
use App\Models\Evento;
use App\Models\Pessoa;
use Illuminate\Database\QueryException;

it('persiste campus, evento configurado, pessoas e comissoes organizadoras', function () {
    $sede = Campus::factory()->create([
        'sigla' => 'CG',
        'nome' => 'Campus Campo Grande',
        'cidade' => 'Campo Grande',
    ]);

    $evento = Evento::factory()->create([
        'nome' => 'JIFMS Campo Grande 2026',
        'campus_sede_id' => $sede->id,
        'etapa' => EtapaEvento::Estadual,
    ]);

    $pessoa = Pessoa::factory()->create();

    $membro1 = ComissaoOrganizadora::factory()->create([
        'evento_id' => $evento->id,
        'pessoa_id' => $pessoa->id,
        'comissao' => TipoComissao::CoordenacaoGeral,
        'papel' => PapelComissao::Presidente,
        'numero_portaria' => 'Portaria 101/2026',
    ]);

    $membro2 = ComissaoOrganizadora::factory()->create([
        'evento_id' => $evento->id,
        'pessoa_id' => $pessoa->id,
        'comissao' => TipoComissao::Desportos,
        'papel' => PapelComissao::Membro,
    ]);

    expect($evento->campusSede->is($sede))->toBeTrue()
        ->and($evento->etapa)->toBe(EtapaEvento::Estadual)
        ->and($evento->membrosComissao)->toHaveCount(2)
        ->and($membro1->papel)->toBe(PapelComissao::Presidente)
        ->and($membro2->comissao)->toBe(TipoComissao::Desportos);
});

it('rejeita datas incoerentes na configuracao de evento no PostgreSQL', function (array $atributosInvalidos) {
    expect(fn () => Evento::factory()->create($atributosInvalidos))
        ->toThrow(QueryException::class);
})->with([
    'fim do evento anterior ao inicio' => [[
        'data_inicio_evento' => '2026-05-30',
        'data_fim_evento' => '2026-05-26',
    ]],
    'fim da inscricao anterior ao inicio' => [[
        'data_inicio_inscricao' => '2026-05-08 00:00:00-04:00',
        'data_fim_inscricao' => '2026-05-01 00:00:00-04:00',
    ]],
    'realocacao anterior ao fim da inscricao' => [[
        'data_fim_inscricao' => '2026-05-25 23:59:59-04:00',
        'data_limite_realocacao' => '2026-05-22 23:59:59-04:00',
    ]],
]);

it('rejeita cpf nao numerico em pessoas', function () {
    expect(fn () => Pessoa::factory()->create(['cpf' => '1234567890A']))
        ->toThrow(QueryException::class);
});

it('rejeita cpf duplicado em pessoas', function () {
    Pessoa::factory()->create(['cpf' => '12345678901']);

    expect(fn () => Pessoa::factory()->create(['cpf' => '12345678901']))
        ->toThrow(QueryException::class);
});

it('rejeita duplicidade da mesma pessoa na mesma comissao do evento', function () {
    $evento = Evento::factory()->create();
    $pessoa = Pessoa::factory()->create();

    ComissaoOrganizadora::factory()->create([
        'evento_id' => $evento->id,
        'pessoa_id' => $pessoa->id,
        'comissao' => TipoComissao::Disciplinar,
    ]);

    expect(fn () => ComissaoOrganizadora::factory()->create([
        'evento_id' => $evento->id,
        'pessoa_id' => $pessoa->id,
        'comissao' => TipoComissao::Disciplinar,
    ]))->toThrow(QueryException::class);
});
