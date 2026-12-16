<?php

namespace Database\Seeders;

use App\Enums\PerfilUsuario;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuarioAdminSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->firstOrCreate(
            ['email' => 'admin@jifms.ifms.edu.br'],
            [
                'pessoa_id' => null,
                'name' => 'Administrador JIFMS',
                'password' => Hash::make('password'),
                'perfil' => PerfilUsuario::Administrador,
                'ativo' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
