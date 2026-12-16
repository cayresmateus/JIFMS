<?php

namespace App\Policies;

use App\Enums\PerfilUsuario;
use App\Models\GrupoCompetidor;
use App\Models\User;
use App\Policies\Concerns\AutorizaPorContexto;

/**
 * Participação em grupo (classificação/índice técnico): consulta por qualquer perfil com vínculo
 * na edição; criação/edição por Chefe ou Auxiliar de Comissão; exclusão apenas por Chefe de Comissão.
 */
class GrupoCompetidorPolicy
{
    use AutorizaPorContexto;

    public function viewAny(User $user): bool
    {
        return $this->temAlgumVinculo($user);
    }

    public function view(User $user, GrupoCompetidor $participacao): bool
    {
        return $this->temVinculoNoEvento($user, $this->eventoId($participacao));
    }

    public function create(User $user, ?GrupoCompetidor $participacao = null): bool
    {
        if ($participacao === null) {
            return $this->temAlgumVinculo($user, PerfilUsuario::ChefeComissao, PerfilUsuario::AuxiliarComissao);
        }

        return $this->atuaNoEvento($user, $this->eventoId($participacao), PerfilUsuario::ChefeComissao, PerfilUsuario::AuxiliarComissao);
    }

    public function update(User $user, GrupoCompetidor $participacao): bool
    {
        return $this->atuaNoEvento($user, $this->eventoId($participacao), PerfilUsuario::ChefeComissao, PerfilUsuario::AuxiliarComissao);
    }

    public function delete(User $user, GrupoCompetidor $participacao): bool
    {
        return $this->atuaNoEvento($user, $this->eventoId($participacao), PerfilUsuario::ChefeComissao);
    }

    private function eventoId(GrupoCompetidor $participacao): ?int
    {
        return $this->contexto()->eventoIdDaEventoCategoria($participacao->evento_categoria_id);
    }
}
