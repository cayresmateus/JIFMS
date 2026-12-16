<?php

namespace Database\Factories;

use App\Models\Campus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Campus>
 */
class CampusFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'sigla' => strtoupper(fake()->unique()->lexify('??##')),
            'nome' => 'Campus '.fake()->city(),
            'cidade' => fake()->city(),
            'instituicao' => 'IFMS',
            'ativo' => true,
        ];
    }
}
