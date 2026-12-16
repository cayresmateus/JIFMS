<?php

namespace App\Policies;

use App\Models\PessoaCompetidor;
use App\Models\User;
use App\Policies\Concerns\AutorizaPorContexto;

/**
 * Integrante do competidor (escalação): consulta por comissão vinculada e Chefe da delegação;
 * escrita exclusiva do Chefe da delegação antes da ratificação.
 */
class PessoaCompetidorPolicy
{
    use AutorizaPorContexto;

    public function viewAny(User $user): bool
    {
        return $this->temAlgumVinculo($user);
    }

    public function view(User $user, PessoaCompetidor $integrante): bool
    {
        return $this->consultaComissaoOuChefe(
            $user,
            $this->contexto()->eventoIdDaDelegacao($integrante->delegacao_id),
            $integrante->delegacao_id,
        );
    }

    public function create(User $user, ?PessoaCompetidor $integrante = null): bool
    {
        return $this->chefePodeEditar($user, $integrante?->delegacao_id);
    }

    public function update(User $user, PessoaCompetidor $integrante): bool
    {
        return $this->chefePodeEditar($user, $integrante->delegacao_id);
    }

    public function delete(User $user, PessoaCompetidor $integrante): bool
    {
        return $this->chefePodeEditar($user, $integrante->delegacao_id);
    }
}
