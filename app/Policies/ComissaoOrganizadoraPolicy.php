<?php

namespace App\Policies;

use App\Models\ComissaoOrganizadora;
use App\Models\User;
use App\Policies\Concerns\AutorizaPorContexto;

/**
 * Comissão Organizadora: consulta pelos perfis de comissão vinculados à edição.
 * O Chefe de Delegação não acessa a composição das comissões.
 */
class ComissaoOrganizadoraPolicy
{
    use AutorizaPorContexto;

    public function viewAny(User $user): bool
    {
        return $this->temAlgumVinculo($user, ...$this->perfisDeComissao());
    }

    public function view(User $user, ComissaoOrganizadora $membro): bool
    {
        return $this->atuaNoEvento($user, $membro->evento_id, ...$this->perfisDeComissao());
    }
}
