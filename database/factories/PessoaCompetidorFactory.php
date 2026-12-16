<?php

namespace Database\Factories;

use App\Enums\FuncaoCompetidor;
use App\Models\Competidor;
use App\Models\PessoaCompetidor;
use App\Models\PessoaDelegacao;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PessoaCompetidor>
 */
class PessoaCompetidorFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'competidor_id' => Competidor::factory(),
            'delegacao_id' => fn (array $attributes): int => Competidor::query()->findOrFail($attributes['competidor_id'])->delegacao_id,
            'pessoa_delegacao_id' => fn (array $attributes): int => PessoaDelegacao::factory()->create([
                'delegacao_id' => $attributes['delegacao_id'],
            ])->id,
            'funcao' => FuncaoCompetidor::Titular,
            'numero_camisa' => fake()->numberBetween(1, 99),
        ];
    }
}
