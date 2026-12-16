<?php

namespace Database\Factories;

use App\Enums\PerfilUsuario;
use App\Models\Pessoa;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'pessoa_id' => null,
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'perfil' => PerfilUsuario::Mesario,
            'ativo' => true,
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes): array => [
            'email_verified_at' => null,
        ]);
    }

    public function administrador(): static
    {
        return $this->state(fn (array $attributes): array => [
            'perfil' => PerfilUsuario::Administrador,
        ]);
    }

    public function secretaria(): static
    {
        return $this->state(fn (array $attributes): array => [
            'perfil' => PerfilUsuario::Secretaria,
        ]);
    }

    public function chefeComissao(): static
    {
        return $this->state(fn (array $attributes): array => [
            'perfil' => PerfilUsuario::ChefeComissao,
        ]);
    }

    public function auxiliarComissao(): static
    {
        return $this->state(fn (array $attributes): array => [
            'perfil' => PerfilUsuario::AuxiliarComissao,
        ]);
    }

    public function mesario(): static
    {
        return $this->state(fn (array $attributes): array => [
            'perfil' => PerfilUsuario::Mesario,
        ]);
    }

    public function chefeDelegacao(): static
    {
        return $this->state(fn (array $attributes): array => [
            'perfil' => PerfilUsuario::ChefeDelegacao,
        ]);
    }

    public function comPessoa(?Pessoa $pessoa = null): static
    {
        return $this->state(fn (array $attributes): array => [
            'pessoa_id' => $pessoa?->id ?? Pessoa::factory(),
        ]);
    }
}
