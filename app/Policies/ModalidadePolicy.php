<?php

namespace App\Policies;

use App\Models\Modalidade;
use App\Models\User;
use App\Policies\Concerns\AutorizaPorContexto;

/**
 * Catálogo esportivo: consulta para quem possui vínculo em ao menos uma edição.
 */
class ModalidadePolicy
{
    use AutorizaPorContexto;

    public function viewAny(User $user): bool
    {
        return $this->temAlgumVinculo($user);
    }

    public function view(User $user, Modalidade $modalidade): bool
    {
        return $this->temAlgumVinculo($user);
    }
}
