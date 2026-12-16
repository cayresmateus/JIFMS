<?php

namespace App\Policies;

use App\Models\Evento;
use App\Models\User;
use App\Policies\Concerns\AutorizaPorContexto;

/**
 * Edição: consulta apenas das edições com vínculo ativo. Gestão é exclusiva do Administrador.
 */
class EventoPolicy
{
    use AutorizaPorContexto;

    public function viewAny(User $user): bool
    {
        return $this->temAlgumVinculo($user);
    }

    public function view(User $user, Evento $evento): bool
    {
        return $this->temVinculoNoEvento($user, $evento->id);
    }
}
