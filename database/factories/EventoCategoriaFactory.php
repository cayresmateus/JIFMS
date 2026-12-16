<?php

namespace Database\Factories;

use App\Enums\GeneroNaipe;
use App\Models\Categoria;
use App\Models\Evento;
use App\Models\EventoCategoria;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EventoCategoria>
 */
class EventoCategoriaFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'evento_id' => Evento::factory(),
            'categoria_id' => Categoria::factory(),
            'genero' => GeneroNaipe::Masculino,
            'max_inscritos_delegacao' => 10,
            'min_atletas_jogo' => 5,
            'num_suplentes' => 0,
            'min_delegacoes' => 3,
            'placar_wo_vencedor' => 1,
            'placar_wo_perdedor' => 0,
        ];
    }
}
