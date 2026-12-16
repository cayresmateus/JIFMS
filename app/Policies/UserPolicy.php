<?php

namespace App\Policies;

use App\Models\User;

/**
 * Contas de acesso: gestão exclusiva do Administrador (liberada por Gate::before).
 * Nenhum outro perfil consulta ou altera contas.
 */
class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return false;
    }

    public function view(User $user, User $conta): bool
    {
        return false;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, User $conta): bool
    {
        return false;
    }

    public function delete(User $user, User $conta): bool
    {
        return false;
    }
}
