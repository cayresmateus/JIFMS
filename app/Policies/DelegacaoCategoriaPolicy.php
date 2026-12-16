<?php

namespace App\Policies;

use App\Enums\PerfilUsuario;
use App\Models\DelegacaoCategoria;
use App\Models\User;
use App\Policies\Concerns\AutorizaPorContexto;

/**
 * Inscrição da delegação em categoria: consulta por comissão vinculada e Chefe da delegação;
 * inclusão/remoção pelo Chefe antes da ratificação; ratificação pela Secretaria.
 */
class DelegacaoCategoriaPolicy
{
    use AutorizaPorContexto;

    public function viewAny(User $user): bool
    {
        return $this->temAlgumVinculo($user);
    }

    public function view(User $user, DelegacaoCategoria $inscricao): bool
    {
        return $this->consultaComissaoOuChefe($user, $inscricao->evento_id, $inscricao->delegacao_id);
    }

    public function create(User $user, ?DelegacaoCategoria $inscricao = null): bool
    {
        return $this->chefePodeEditar($user, $inscricao?->delegacao_id);
    }

    public function delete(User $user, DelegacaoCategoria $inscricao): bool
    {
        return $this->chefePodeEditar($user, $inscricao->delegacao_id);
    }

    public function ratificar(User $user, DelegacaoCategoria $inscricao): bool
    {
        return $this->atuaNoEvento($user, $inscricao->evento_id, PerfilUsuario::Secretaria);
    }
}
