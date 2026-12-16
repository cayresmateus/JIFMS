<?php

namespace Database\Factories;

use App\Enums\TipoOcorrencia;
use App\Models\Evento;
use App\Models\Ocorrencia;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ocorrencia>
 */
class OcorrenciaFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'evento_id' => Evento::factory(),
            'confronto_id' => null,
            'competidor_id' => null,
            'pessoa_delegacao_id' => null,
            'autor_registro_id' => null,
            'tipo' => TipoOcorrencia::Expulsao,
            'descricao' => fake()->sentence(),
            'registrada_em' => now(),
            'jogos_suspensao' => 1,
            'decisao_comissao' => null,
            'julgada_em' => null,
        ];
    }
}
