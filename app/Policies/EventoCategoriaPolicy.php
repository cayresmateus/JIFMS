<?php

namespace App\Policies;

use App\Enums\PerfilUsuario;
use App\Models\EventoCategoria;
use App\Models\User;
use App\Policies\Concerns\AutorizaPorContexto;

/**
 * Categoria habilitada na edição (limites por naipe): consulta por qualquer perfil com vínculo
 * na edição; ajustes pelo Chefe de Comissão da edição.
 */
class EventoCategoriaPolicy
{
    use AutorizaPorContexto;

    public function viewAny(User $user): bool
    {
        return $this->temAlgumVinculo($user);
    }

    public function view(User $user, EventoCategoria $eventoCategoria): bool
    {
        return $this->temVinculoNoEvento($user, $eventoCategoria->evento_id);
    }

    public function update(User $user, EventoCategoria $eventoCategoria): bool
    {
        return $this->atuaNoEvento($user, $eventoCategoria->evento_id, PerfilUsuario::ChefeComissao);
    }
}
