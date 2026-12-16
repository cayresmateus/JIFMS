<?php

namespace App\Policies;

use App\Enums\PerfilUsuario;
use App\Models\Delegacao;
use App\Models\User;
use App\Policies\Concerns\AutorizaPorContexto;

/**
 * Delegação: consulta pelos perfis de comissão vinculados à edição e pelo Chefe da própria delegação.
 * A ratificação (congresso técnico) cabe à Secretaria vinculada. Gestão estrutural é do Administrador.
 */
class DelegacaoPolicy
{
    use AutorizaPorContexto;

    public function viewAny(User $user): bool
    {
        return $this->temAlgumVinculo($user);
    }

    public function view(User $user, Delegacao $delegacao): bool
    {
        return $this->consultaComissaoOuChefe($user, $delegacao->evento_id, $delegacao->id);
    }

    public function ratificar(User $user, Delegacao $delegacao): bool
    {
        return $this->atuaNoEvento($user, $delegacao->evento_id, PerfilUsuario::Secretaria);
    }
}
