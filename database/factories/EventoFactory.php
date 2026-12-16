<?php

namespace Database\Factories;

use App\Enums\EtapaEvento;
use App\Models\Campus;
use App\Models\Evento;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Evento>
 */
class EventoFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nome' => 'JIFMS '.fake()->city().' 2026',
            'ano' => 2026,
            'etapa' => EtapaEvento::Estadual,
            'campus_sede_id' => Campus::factory(),
            'data_inicio_evento' => '2026-05-26',
            'data_fim_evento' => '2026-05-30',
            'data_inicio_inscricao' => '2026-05-01 00:00:00-04:00',
            'data_fim_inscricao' => '2026-05-08 23:59:59-04:00',
            'data_limite_realocacao' => '2026-05-22 23:59:59-04:00',
            'ano_nascimento_minimo' => 2007,
            'limite_cat_individual' => 2,
            'limite_cat_coletiva' => 2,
            'limite_atletas_delegacao' => 30,
            'min_servidores_delegacao' => 2,
            'prazo_max_boletim_dias' => 30,
        ];
    }
}
