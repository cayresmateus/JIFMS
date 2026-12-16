<?php

namespace App\Policies;

use App\Models\Categoria;
use App\Models\User;
use App\Policies\Concerns\AutorizaPorContexto;

/**
 * Catálogo esportivo: consulta para quem possui vínculo em ao menos uma edição.
 */
class CategoriaPolicy
{
    use AutorizaPorContexto;

    public function viewAny(User $user): bool
    {
        return $this->temAlgumVinculo($user);
    }

    public function view(User $user, Categoria $categoria): bool
    {
        return $this->temAlgumVinculo($user);
    }
}
