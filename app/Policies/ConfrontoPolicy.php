<?php

namespace App\Policies;

use App\Enums\PerfilUsuario;
use App\Models\Confronto;
use App\Models\User;
use App\Policies\Concerns\AutorizaPorContexto;

/**
 * Confronto (partida/bateria):
 * - Consulta: qualquer perfil com vínculo na edição.
 * - Criação/edição de agenda: Chefe ou Auxiliar de Comissão da edição.
 * - Lançamento de placar/parciais/W.O.: Chefe de Comissão ou Mesário vinculados à edição.
 * - Homologação e exclusão: Chefe de Comissão vinculado à edição.
 */
class ConfrontoPolicy
{
    use AutorizaPorContexto;

    public function viewAny(User $user): bool
    {
        return $this->temAlgumVinculo($user);
    }

    public function view(User $user, Confronto $confronto): bool
    {
        return $this->temVinculoNoEvento($user, $this->eventoId($confronto));
    }

    public function create(User $user, ?Confronto $confronto = null): bool
    {
        if ($confronto === null) {
            return $this->temAlgumVinculo($user, PerfilUsuario::ChefeComissao, PerfilUsuario::AuxiliarComissao);
        }

        return $this->atuaNoEvento($user, $this->eventoId($confronto), PerfilUsuario::ChefeComissao, PerfilUsuario::AuxiliarComissao);
    }

    public function update(User $user, Confronto $confronto): bool
    {
        return $this->atuaNoEvento($user, $this->eventoId($confronto), PerfilUsuario::ChefeComissao, PerfilUsuario::AuxiliarComissao);
    }

    public function delete(User $user, Confronto $confronto): bool
    {
        return $this->atuaNoEvento($user, $this->eventoId($confronto), PerfilUsuario::ChefeComissao);
    }

    public function lancarPlacar(User $user, Confronto $confronto): bool
    {
        return $this->atuaNoEvento($user, $this->eventoId($confronto), PerfilUsuario::ChefeComissao, PerfilUsuario::Mesario);
    }

    public function homologar(User $user, Confronto $confronto): bool
    {
        return $this->atuaNoEvento($user, $this->eventoId($confronto), PerfilUsuario::ChefeComissao);
    }

    private function eventoId(Confronto $confronto): ?int
    {
        return $this->contexto()->eventoIdDaEventoCategoria($confronto->evento_categoria_id);
    }
}
