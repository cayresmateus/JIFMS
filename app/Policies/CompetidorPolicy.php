<?php

namespace App\Policies;

use App\Enums\PerfilUsuario;
use App\Models\Competidor;
use App\Models\User;
use App\Policies\Concerns\AutorizaPorContexto;

/**
 * Competidor (equipe, atleta ou dupla): consulta por comissão vinculada e Chefe da delegação;
 * escrita pelo Chefe antes da ratificação; ajustes pelo Chefe de Comissão da edição.
 */
class CompetidorPolicy
{
    use AutorizaPorContexto;

    public function viewAny(User $user): bool
    {
        return $this->temAlgumVinculo($user);
    }

    public function view(User $user, Competidor $competidor): bool
    {
        return $this->consultaComissaoOuChefe(
            $user,
            $this->contexto()->eventoIdDaDelegacao($competidor->delegacao_id),
            $competidor->delegacao_id,
        );
    }

    public function create(User $user, ?Competidor $competidor = null): bool
    {
        return $this->chefePodeEditar($user, $competidor?->delegacao_id);
    }

    public function update(User $user, Competidor $competidor): bool
    {
        return $this->atuaNoEvento(
            $user,
            $this->contexto()->eventoIdDaDelegacao($competidor->delegacao_id),
            PerfilUsuario::ChefeComissao,
        ) || $this->chefePodeEditar($user, $competidor->delegacao_id);
    }

    public function delete(User $user, Competidor $competidor): bool
    {
        return $this->chefePodeEditar($user, $competidor->delegacao_id);
    }
}
