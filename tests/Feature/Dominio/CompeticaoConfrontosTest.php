<?php

use App\Enums\StatusConfronto;
use App\Enums\TipoFase;
use App\Models\Competidor;
use App\Models\Confronto;
use App\Models\ConfrontoCompetidor;
use App\Models\Delegacao;
use App\Models\DelegacaoCategoria;
use App\Models\EventoCategoria;
use App\Models\FaseCompeticao;
use App\Models\Grupo;
use App\Models\GrupoCompetidor;
use Illuminate\Database\QueryException;

it('suporta fases ordenadas, grupos, confrontos com e sem grupo e parciais em jsonb', function () {
    $ec = EventoCategoria::factory()->create();

    $faseGrupos = FaseCompeticao::factory()->create([
        'evento_categoria_id' => $ec->id,
        'nome' => 'Fase de Grupos',
        'tipo' => TipoFase::FaseGrupos,
        'ordem' => 1,
    ]);

    $semifinal = FaseCompeticao::factory()->create([
        'evento_categoria_id' => $ec->id,
        'nome' => 'Semifinal',
        'tipo' => TipoFase::Semifinal,
        'ordem' => 2,
    ]);

    $chaveA = Grupo::factory()->create([
        'fase_id' => $faseGrupos->id,
        'evento_categoria_id' => $ec->id,
        'nome' => 'Chave A',
    ]);

    $delegacao = Delegacao::factory()->create(['evento_id' => $ec->evento_id]);
    $dc = DelegacaoCategoria::factory()->create([
        'evento_id' => $ec->evento_id,
        'delegacao_id' => $delegacao->id,
        'evento_categoria_id' => $ec->id,
    ]);
    $competidor = Competidor::factory()->create([
        'delegacao_categoria_id' => $dc->id,
        'delegacao_id' => $delegacao->id,
        'evento_categoria_id' => $ec->id,
    ]);

    $gc = GrupoCompetidor::factory()->create([
        'grupo_id' => $chaveA->id,
        'evento_categoria_id' => $ec->id,
        'competidor_id' => $competidor->id,
        'pontos' => 3.00,
        'indice_tecnico' => 1.5000,
        'classificacao' => 1,
    ]);

    $confrontoGrupo = Confronto::factory()->create([
        'fase_id' => $faseGrupos->id,
        'evento_categoria_id' => $ec->id,
        'grupo_id' => $chaveA->id,
        'status' => StatusConfronto::Encerrado,
    ]);

    $confrontoSemi = Confronto::factory()->create([
        'fase_id' => $semifinal->id,
        'evento_categoria_id' => $ec->id,
        'grupo_id' => null,
    ]);

    $parciais = [
        ['set' => 1, 'pontos' => 25],
        ['set' => 2, 'pontos' => 25],
    ];

    $resultado = ConfrontoCompetidor::factory()->create([
        'confronto_id' => $confrontoGrupo->id,
        'evento_categoria_id' => $ec->id,
        'competidor_id' => $competidor->id,
        'placar' => 2,
        'parciais_json' => $parciais,
        'wo' => true,
        'vencedor' => true,
    ]);

    expect($gc->pontos)->toBe('3.00')
        ->and($gc->indice_tecnico)->toBe('1.5000')
        ->and($confrontoSemi->grupo_id)->toBeNull()
        ->and($resultado->fresh()->parciais_json)->toBe($parciais)
        ->and($resultado->wo)->toBeTrue();
});

it('preserva fase_id ao remover um grupo vinculado a um confronto via ON DELETE SET NULL (grupo_id)', function () {
    $ec = EventoCategoria::factory()->create();
    $fase = FaseCompeticao::factory()->create(['evento_categoria_id' => $ec->id]);
    $grupo = Grupo::factory()->create([
        'fase_id' => $fase->id,
        'evento_categoria_id' => $ec->id,
    ]);

    $confronto = Confronto::factory()->create([
        'fase_id' => $fase->id,
        'evento_categoria_id' => $ec->id,
        'grupo_id' => $grupo->id,
    ]);

    $grupo->delete();

    $confronto->refresh();

    expect($confronto->grupo_id)->toBeNull()
        ->and($confronto->fase_id)->toBe($fase->id);
});

it('rejeita confronto vinculado a um grupo de outra fase via FK composta', function () {
    $ec = EventoCategoria::factory()->create();

    $faseGrupos = FaseCompeticao::factory()->create([
        'evento_categoria_id' => $ec->id,
        'ordem' => 1,
    ]);
    $semifinal = FaseCompeticao::factory()->create([
        'evento_categoria_id' => $ec->id,
        'tipo' => TipoFase::Semifinal,
        'ordem' => 2,
    ]);

    $chaveA = Grupo::factory()->create([
        'fase_id' => $faseGrupos->id,
        'evento_categoria_id' => $ec->id,
    ]);

    expect(fn () => Confronto::factory()->create([
        'fase_id' => $semifinal->id,
        'evento_categoria_id' => $ec->id,
        'grupo_id' => $chaveA->id,
    ]))->toThrow(QueryException::class);
});

it('rejeita vincular competidor de outra evento_categoria a um confronto via FK composta', function () {
    $confronto = Confronto::factory()->create();
    $outroCompetidor = Competidor::factory()->create();

    expect(fn () => ConfrontoCompetidor::factory()->create([
        'confronto_id' => $confronto->id,
        'evento_categoria_id' => $confronto->evento_categoria_id,
        'competidor_id' => $outroCompetidor->id,
    ]))->toThrow(QueryException::class);
});
