<?php

namespace App\Policies;

use App\Enums\PerfilUsuario;
use App\Models\Grupo;
use App\Models\User;
use App\Policies\Concerns\AutorizaPorContexto;

/**
 * Grupo (Chave): consulta por qualquer perfil com vínculo na edição;
 * criação/edição por Chefe ou Auxiliar de Comissão da edição; exclusão apenas por Chefe de Comissão.
 */
class GrupoPolicy
{
    use AutorizaPorContexto;

    public function viewAny(User $user): bool
    {
        return $this->temAlgumVinculo($user);
    }

    public function view(User $user, Grupo $grupo): bool
    {
        return $this->temVinculoNoEvento($user, $this->eventoId($grupo));
    }

    public function create(User $user, ?Grupo $grupo = null): bool
    {
        if ($grupo === null) {
            return $this->temAlgumVinculo($user, PerfilUsuario::ChefeComissao, PerfilUsuario::AuxiliarComissao);
        }

        return $this->atuaNoEvento($user, $this->eventoId($grupo), PerfilUsuario::ChefeComissao, PerfilUsuario::AuxiliarComissao);
    }

    public function update(User $user, Grupo $grupo): bool
    {
        return $this->atuaNoEvento($user, $this->eventoId($grupo), PerfilUsuario::ChefeComissao, PerfilUsuario::AuxiliarComissao);
    }

    public function delete(User $user, Grupo $grupo): bool
    {
        return $this->atuaNoEvento($user, $this->eventoId($grupo), PerfilUsuario::ChefeComissao);
    }

    private function eventoId(Grupo $grupo): ?int
    {
        return $this->contexto()->eventoIdDaEventoCategoria($grupo->evento_categoria_id);
    }
}
