<?php

namespace App\Policies;

use App\Enums\PerfilUsuario;
use App\Models\FaseCompeticao;
use App\Models\User;
use App\Policies\Concerns\AutorizaPorContexto;

/**
 * Fase de competição: consulta por qualquer perfil com vínculo na edição;
 * criação/edição por Chefe ou Auxiliar de Comissão da edição; exclusão apenas por Chefe de Comissão.
 */
class FaseCompeticaoPolicy
{
    use AutorizaPorContexto;

    public function viewAny(User $user): bool
    {
        return $this->temAlgumVinculo($user);
    }

    public function view(User $user, FaseCompeticao $fase): bool
    {
        return $this->temVinculoNoEvento($user, $this->eventoId($fase));
    }

    public function create(User $user, ?FaseCompeticao $fase = null): bool
    {
        if ($fase === null) {
            return $this->temAlgumVinculo($user, PerfilUsuario::ChefeComissao, PerfilUsuario::AuxiliarComissao);
        }

        return $this->atuaNoEvento($user, $this->eventoId($fase), PerfilUsuario::ChefeComissao, PerfilUsuario::AuxiliarComissao);
    }

    public function update(User $user, FaseCompeticao $fase): bool
    {
        return $this->atuaNoEvento($user, $this->eventoId($fase), PerfilUsuario::ChefeComissao, PerfilUsuario::AuxiliarComissao);
    }

    public function delete(User $user, FaseCompeticao $fase): bool
    {
        return $this->atuaNoEvento($user, $this->eventoId($fase), PerfilUsuario::ChefeComissao);
    }

    private function eventoId(FaseCompeticao $fase): ?int
    {
        return $this->contexto()->eventoIdDaEventoCategoria($fase->evento_categoria_id);
    }
}
