<?php

namespace Database\Factories;

use App\Models\Competidor;
use App\Models\DelegacaoCategoria;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Competidor>
 */
class CompetidorFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'delegacao_categoria_id' => DelegacaoCategoria::factory(),
            'delegacao_id' => fn (array $attributes): int => DelegacaoCategoria::query()->findOrFail($attributes['delegacao_categoria_id'])->delegacao_id,
            'evento_categoria_id' => fn (array $attributes): int => DelegacaoCategoria::query()->findOrFail($attributes['delegacao_categoria_id'])->evento_categoria_id,
            'nome_exibicao' => 'Campus '.fake()->city(),
            'colocacao_final' => null,
            'desclassificado' => false,
        ];
    }
}
