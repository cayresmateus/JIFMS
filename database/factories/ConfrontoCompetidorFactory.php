<?php

namespace Database\Factories;

use App\Models\Competidor;
use App\Models\Confronto;
use App\Models\ConfrontoCompetidor;
use App\Models\Delegacao;
use App\Models\DelegacaoCategoria;
use App\Models\EventoCategoria;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ConfrontoCompetidor>
 */
class ConfrontoCompetidorFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'confronto_id' => Confronto::factory(),
            'evento_categoria_id' => fn (array $attributes): int => Confronto::query()->findOrFail($attributes['confronto_id'])->evento_categoria_id,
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
            'placar' => null,
            'parciais_json' => null,
            'wo' => false,
            'vencedor' => null,
            'ordem_posicao' => null,
        ];
    }
}
