<?php

namespace Database\Factories;

use App\Enums\TipoFase;
use App\Models\EventoCategoria;
use App\Models\FaseCompeticao;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FaseCompeticao>
 */
class FaseCompeticaoFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'evento_categoria_id' => EventoCategoria::factory(),
            'nome' => 'Fase de Grupos',
            'tipo' => TipoFase::FaseGrupos,
            'ordem' => 1,
        ];
    }
}
