<?php

namespace Database\Factories;

use App\Enums\StatusInscricao;
use App\Models\Delegacao;
use App\Models\DelegacaoCategoria;
use App\Models\Evento;
use App\Models\EventoCategoria;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DelegacaoCategoria>
 */
class DelegacaoCategoriaFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'evento_id' => Evento::factory(),
            'delegacao_id' => fn (array $attributes): int => Delegacao::factory()->create([
                'evento_id' => $attributes['evento_id'],
            ])->id,
            'evento_categoria_id' => fn (array $attributes): int => EventoCategoria::factory()->create([
                'evento_id' => $attributes['evento_id'],
            ])->id,
            'status' => StatusInscricao::Pendente,
            'inscrita_em' => now(),
        ];
    }
}
