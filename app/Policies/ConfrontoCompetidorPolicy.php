<?php

namespace App\Policies;

use App\Enums\PerfilUsuario;
use App\Models\ConfrontoCompetidor;
use App\Models\User;
use App\Policies\Concerns\AutorizaPorContexto;

/**
 * Resultado de confronto: consulta por qualquer perfil vinculado à edição;
 * criação/exclusão pelo Chefe de Comissão; atualização de placar/parciais/W.O. por
 * Chefe de Comissão, Auxiliar de Comissão ou Mesário vinculados à edição.
 */
class ConfrontoCompetidorPolicy
{
    use AutorizaPorContexto;

    public function viewAny(User $user): bool
    {
        return $this->temAlgumVinculo($user);
    }

    public function view(User $user, ConfrontoCompetidor $resultado): bool
    {
        return $this->temVinculoNoEvento($user, $this->eventoId($resultado));
    }

    public function create(User $user, ?ConfrontoCompetidor $resultado = null): bool
    {
        if ($resultado === null) {
            return $this->temAlgumVinculo($user, PerfilUsuario::ChefeComissao);
        }

        return $this->atuaNoEvento($user, $this->eventoId($resultado), PerfilUsuario::ChefeComissao);
    }

    public function update(User $user, ConfrontoCompetidor $resultado): bool
    {
        return $this->atuaNoEvento(
            $user,
            $this->eventoId($resultado),
            PerfilUsuario::ChefeComissao,
            PerfilUsuario::AuxiliarComissao,
            PerfilUsuario::Mesario,
        );
    }

    public function delete(User $user, ConfrontoCompetidor $resultado): bool
    {
        return $this->atuaNoEvento($user, $this->eventoId($resultado), PerfilUsuario::ChefeComissao);
    }

    private function eventoId(ConfrontoCompetidor $resultado): ?int
    {
        return $this->contexto()->eventoIdDaEventoCategoria($resultado->evento_categoria_id);
    }
}
