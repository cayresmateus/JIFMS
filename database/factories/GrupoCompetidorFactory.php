<?php

namespace Database\Factories;

use App\Models\Competidor;
use App\Models\Delegacao;
use App\Models\DelegacaoCategoria;
use App\Models\EventoCategoria;
use App\Models\Grupo;
use App\Models\GrupoCompetidor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GrupoCompetidor>
 */
class GrupoCompetidorFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'grupo_id' => Grupo::factory(),
            'evento_categoria_id' => fn (array $attributes): int => Grupo::query()->findOrFail($attributes['grupo_id'])->evento_categoria_id,
            'competidor_id' => function (array $attributes): int {
                $eventoCategoria = EventoCategoria::query()->findOrFail($attributes['evento_categoria_id']);
                $delegacao = Delegacao::factory()->create(['evento_id' => $eventoCategoria->evento_id]);
                $dc = DelegacaoCategoria::factory()->create([
                    'evento_id' => $eventoCategoria->evento_id,
                    'delegacao_id' => $delegacao->id,
                    'evento_categoria_id' => $eventoCategoria->id,
                ]);

                return Competidor::factory()->create([
                    'delegacao_categoria_id' => $dc->id,
                    'delegacao_id' => $delegacao->id,
                    'evento_categoria_id' => $eventoCategoria->id,
                ])->id;
            },
            'pontos' => 0,
            'indice_tecnico' => null,
            'classificacao' => null,
        ];
    }
}
