<?php

namespace App\Policies;

use App\Models\Campus;
use App\Models\User;
use App\Policies\Concerns\AutorizaPorContexto;

/**
 * Catálogo institucional: consulta para quem possui vínculo em ao menos uma edição.
 * Criar, alterar e excluir campi é exclusivo do Administrador (Gate::before).
 */
class CampusPolicy
{
    use AutorizaPorContexto;

    public function viewAny(User $user): bool
    {
        return $this->temAlgumVinculo($user);
    }

    public function view(User $user, Campus $campus): bool
    {
        return $this->temAlgumVinculo($user);
    }
}
