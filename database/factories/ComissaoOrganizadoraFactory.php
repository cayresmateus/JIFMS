<?php

namespace Database\Factories;

use App\Enums\PapelComissao;
use App\Enums\TipoComissao;
use App\Models\ComissaoOrganizadora;
use App\Models\Evento;
use App\Models\Pessoa;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ComissaoOrganizadora>
 */
class ComissaoOrganizadoraFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'evento_id' => Evento::factory(),
            'pessoa_id' => Pessoa::factory(),
            'comissao' => TipoComissao::Desportos,
            'papel' => PapelComissao::Membro,
            'numero_portaria' => 'Portaria nº '.fake()->numberBetween(1, 500).'/2026',
        ];
    }
}
