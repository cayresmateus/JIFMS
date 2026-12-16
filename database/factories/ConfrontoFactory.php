<?php

namespace Database\Factories;

use App\Enums\StatusConfronto;
use App\Models\Confronto;
use App\Models\FaseCompeticao;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Confronto>
 */
class ConfrontoFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'fase_id' => FaseCompeticao::factory(),
            'evento_categoria_id' => fn (array $attributes): int => FaseCompeticao::query()->findOrFail($attributes['fase_id'])->evento_categoria_id,
            'grupo_id' => null,
            'numero_rodada' => 1,
            'data_hora_prevista' => '2026-05-27 09:00:00-04:00',
            'data_hora_inicio' => null,
            'data_hora_fim' => null,
            'local_disputa' => 'Ginásio Poliesportivo IFMS',
            'status' => StatusConfronto::Agendado,
            'observacoes_sumula' => null,
        ];
    }
}
