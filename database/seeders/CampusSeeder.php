<?php

namespace Database\Seeders;

use App\Models\Campus;
use Illuminate\Database\Seeder;

class CampusSeeder extends Seeder
{
    public function run(): void
    {
        $campi = [
            ['sigla' => 'AQ', 'nome' => 'Campus Aquidauana', 'cidade' => 'Aquidauana'],
            ['sigla' => 'CG', 'nome' => 'Campus Campo Grande', 'cidade' => 'Campo Grande'],
            ['sigla' => 'CB', 'nome' => 'Campus Corumbá', 'cidade' => 'Corumbá'],
            ['sigla' => 'CX', 'nome' => 'Campus Coxim', 'cidade' => 'Coxim'],
            ['sigla' => 'DR', 'nome' => 'Campus Dourados', 'cidade' => 'Dourados'],
            ['sigla' => 'JD', 'nome' => 'Campus Jardim', 'cidade' => 'Jardim'],
            ['sigla' => 'NV', 'nome' => 'Campus Naviraí', 'cidade' => 'Naviraí'],
            ['sigla' => 'NA', 'nome' => 'Campus Nova Andradina', 'cidade' => 'Nova Andradina'],
            ['sigla' => 'PP', 'nome' => 'Campus Ponta Porã', 'cidade' => 'Ponta Porã'],
            ['sigla' => 'TL', 'nome' => 'Campus Três Lagoas', 'cidade' => 'Três Lagoas'],
        ];

        foreach ($campi as $campus) {
            Campus::query()->updateOrCreate(
                ['sigla' => $campus['sigla']],
                [
                    'nome' => $campus['nome'],
                    'cidade' => $campus['cidade'],
                    'instituicao' => 'IFMS',
                    'ativo' => true,
                ]
            );
        }
    }
}
