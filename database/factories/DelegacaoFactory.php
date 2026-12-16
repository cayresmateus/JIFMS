<?php

namespace Database\Factories;

use App\Models\Campus;
use App\Models\Delegacao;
use App\Models\Evento;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Delegacao>
 */
class DelegacaoFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'evento_id' => Evento::factory(),
            'campus_id' => Campus::factory(),
            'limite_atletas' => 30,
            'ratificada_em' => null,
        ];
    }

    public function sedeIlimitada(): static
    {
        return $this->state(fn (array $attributes): array => [
            'limite_atletas' => null,
        ]);
    }
}
