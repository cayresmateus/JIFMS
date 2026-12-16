<?php

namespace Database\Factories;

use App\Models\Categoria;
use App\Models\Modalidade;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Categoria>
 */
class CategoriaFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'modalidade_id' => Modalidade::factory(),
            'nome' => 'Principal '.fake()->unique()->numerify('###'),
            'por_equipe' => true,
        ];
    }
}
