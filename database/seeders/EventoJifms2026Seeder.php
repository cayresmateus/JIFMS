<?php

namespace Database\Seeders;

use App\Enums\EtapaEvento;
use App\Enums\GeneroNaipe;
use App\Models\Campus;
use App\Models\Categoria;
use App\Models\Evento;
use App\Models\EventoCategoria;
use App\Models\Modalidade;
use Illuminate\Database\Seeder;

class EventoJifms2026Seeder extends Seeder
{
    public function run(): void
    {
        $campusSede = Campus::query()->where('sigla', 'CG')->firstOrFail();

        $evento = Evento::query()->updateOrCreate(
            [
                'nome' => 'JIFMS Campo Grande 2026',
                'ano' => 2026,
            ],
            [
                'etapa' => EtapaEvento::Estadual,
                'campus_sede_id' => $campusSede->id,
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
            ]
        );

        $configuracoes = [
            ['modalidade' => 'Atletismo', 'categoria' => 'Geral', 'max' => 20, 'min_jogo' => 1, 'min_deleg' => 1, 'wo_v' => 1, 'wo_p' => 0],
            ['modalidade' => 'Vôlei de Praia', 'categoria' => 'Dupla', 'max' => 2, 'min_jogo' => 2, 'min_deleg' => 3, 'wo_v' => 2, 'wo_p' => 0],
            ['modalidade' => 'Tênis de Mesa', 'categoria' => 'Individual', 'max' => 2, 'min_jogo' => 1, 'min_deleg' => 1, 'wo_v' => 1, 'wo_p' => 0],
            ['modalidade' => 'Tênis de Mesa', 'categoria' => 'Equipe', 'max' => 3, 'min_jogo' => 2, 'min_deleg' => 3, 'wo_v' => 1, 'wo_p' => 0],
            ['modalidade' => 'Judô', 'categoria' => 'Geral', 'max' => 9, 'min_jogo' => 1, 'min_deleg' => 1, 'wo_v' => 1, 'wo_p' => 0],
            ['modalidade' => 'Xadrez', 'categoria' => 'Geral', 'max' => 4, 'min_jogo' => 1, 'min_deleg' => 1, 'wo_v' => 1, 'wo_p' => 0],
            ['modalidade' => 'Natação', 'categoria' => 'Geral', 'max' => 10, 'min_jogo' => 1, 'min_deleg' => 1, 'wo_v' => 1, 'wo_p' => 0],
            ['modalidade' => 'Basquetebol', 'categoria' => 'Principal', 'max' => 10, 'min_jogo' => 5, 'min_deleg' => 3, 'wo_v' => 20, 'wo_p' => 0],
            ['modalidade' => 'Futsal', 'categoria' => 'Principal', 'max' => 10, 'min_jogo' => 5, 'min_deleg' => 3, 'wo_v' => 1, 'wo_p' => 0],
            ['modalidade' => 'Handebol', 'categoria' => 'Principal', 'max' => 12, 'min_jogo' => 7, 'min_deleg' => 3, 'wo_v' => 1, 'wo_p' => 0],
            ['modalidade' => 'Voleibol', 'categoria' => 'Principal', 'max' => 11, 'min_jogo' => 6, 'min_deleg' => 3, 'wo_v' => 2, 'wo_p' => 0],
        ];

        $naipes = [GeneroNaipe::Masculino, GeneroNaipe::Feminino];

        foreach ($configuracoes as $config) {
            $modalidade = Modalidade::query()->where('nome', $config['modalidade'])->firstOrFail();
            $categoria = Categoria::query()
                ->where('modalidade_id', $modalidade->id)
                ->where('nome', $config['categoria'])
                ->firstOrFail();

            foreach ($naipes as $naipe) {
                EventoCategoria::query()->updateOrCreate(
                    [
                        'evento_id' => $evento->id,
                        'categoria_id' => $categoria->id,
                        'genero' => $naipe->value,
                    ],
                    [
                        'max_inscritos_delegacao' => $config['max'],
                        'min_atletas_jogo' => $config['min_jogo'],
                        'num_suplentes' => 0,
                        'min_delegacoes' => $config['min_deleg'],
                        'placar_wo_vencedor' => $config['wo_v'],
                        'placar_wo_perdedor' => $config['wo_p'],
                    ]
                );
            }
        }
    }
}
