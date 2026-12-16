<?php

namespace Database\Factories;

use App\Models\Pessoa;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pessoa>
 */
class PessoaFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nome_completo' => fake()->name(),
            'cpf' => fake()->unique()->numerify('###########'),
            'rg' => fake()->numerify('########'),
            'data_nascimento' => fake()->dateTimeBetween('2007-01-01', '2010-12-31')->format('Y-m-d'),
            'email' => fake()->unique()->safeEmail(),
            'telefone' => fake()->numerify('679########'),
        ];
    }
}
