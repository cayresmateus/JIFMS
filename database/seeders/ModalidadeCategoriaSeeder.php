<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Modalidade;
use Illuminate\Database\Seeder;

class ModalidadeCategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $catalogo = [
            [
                'nome' => 'Atletismo',
                'is_individual' => true,
                'categorias' => [
                    ['nome' => 'Geral', 'por_equipe' => false],
                ],
            ],
            [
                'nome' => 'Vôlei de Praia',
                'is_individual' => true,
                'categorias' => [
                    ['nome' => 'Dupla', 'por_equipe' => true],
                ],
            ],
            [
                'nome' => 'Tênis de Mesa',
                'is_individual' => true,
                'categorias' => [
                    ['nome' => 'Individual', 'por_equipe' => false],
                    ['nome' => 'Equipe', 'por_equipe' => true],
                ],
            ],
            [
                'nome' => 'Judô',
                'is_individual' => true,
                'categorias' => [
                    ['nome' => 'Geral', 'por_equipe' => false],
                ],
            ],
            [
                'nome' => 'Xadrez',
                'is_individual' => true,
                'categorias' => [
                    ['nome' => 'Geral', 'por_equipe' => false],
                ],
            ],
            [
                'nome' => 'Natação',
                'is_individual' => true,
                'categorias' => [
                    ['nome' => 'Geral', 'por_equipe' => false],
                ],
            ],
            [
                'nome' => 'Basquetebol',
                'is_individual' => false,
                'categorias' => [
                    ['nome' => 'Principal', 'por_equipe' => true],
                ],
            ],
            [
                'nome' => 'Futsal',
                'is_individual' => false,
                'categorias' => [
                    ['nome' => 'Principal', 'por_equipe' => true],
                ],
            ],
            [
                'nome' => 'Handebol',
                'is_individual' => false,
                'categorias' => [
                    ['nome' => 'Principal', 'por_equipe' => true],
                ],
            ],
            [
                'nome' => 'Voleibol',
                'is_individual' => false,
                'categorias' => [
                    ['nome' => 'Principal', 'por_equipe' => true],
                ],
            ],
        ];

        foreach ($catalogo as $item) {
            $modalidade = Modalidade::query()->updateOrCreate(
                ['nome' => $item['nome']],
                ['is_individual' => $item['is_individual']]
            );

            foreach ($item['categorias'] as $categoria) {
                Categoria::query()->updateOrCreate(
                    [
                        'modalidade_id' => $modalidade->id,
                        'nome' => $categoria['nome'],
                    ],
                    ['por_equipe' => $categoria['por_equipe']]
                );
            }
        }
    }
}
