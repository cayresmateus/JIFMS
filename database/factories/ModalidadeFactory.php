<?php

namespace Database\Factories;

use App\Models\Modalidade;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Modalidade>
 */
class ModalidadeFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nome' => 'Modalidade '.fake()->unique()->words(2, true),
            'is_individual' => false,
        ];
    }

    public function individual(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_individual' => true,
        ]);
    }
}
