<?php

namespace Database\Factories;

use App\Models\FaseCompeticao;
use App\Models\Grupo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Grupo>
 */
class GrupoFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'fase_id' => FaseCompeticao::factory(),
            'evento_categoria_id' => fn (array $attributes): int => FaseCompeticao::query()->findOrFail($attributes['fase_id'])->evento_categoria_id,
            'nome' => 'Chave '.strtoupper(fake()->unique()->lexify('?##')),
        ];
    }
}
