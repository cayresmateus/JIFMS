<?php

namespace App\Policies;

use App\Enums\PerfilUsuario;
use App\Models\PessoaDelegacao;
use App\Models\User;
use App\Policies\Concerns\AutorizaPorContexto;

/**
 * Participante da delegação (inscrição individual).
 *
 * - Secretaria/Chefe/Auxiliar de Comissão: consulta na edição vinculada (Mesário não acessa).
 * - Secretaria: ajustes (update), ratificação e liberação de crachá na edição vinculada.
 * - Chefe de Delegação: consulta sempre; escrita apenas antes da ratificação da delegação (Art. 13).
 */
class PessoaDelegacaoPolicy
{
    use AutorizaPorContexto;

    public function viewAny(User $user): bool
    {
        return $this->temAlgumVinculo(
            $user,
            PerfilUsuario::Secretaria,
            PerfilUsuario::ChefeComissao,
            PerfilUsuario::AuxiliarComissao,
            PerfilUsuario::ChefeDelegacao,
        );
    }

    public function view(User $user, PessoaDelegacao $participante): bool
    {
        return $this->consultaComissaoOuChefe(
            $user,
            $this->contexto()->eventoIdDaDelegacao($participante->delegacao_id),
            $participante->delegacao_id,
            PerfilUsuario::Secretaria,
            PerfilUsuario::ChefeComissao,
            PerfilUsuario::AuxiliarComissao,
        );
    }

    public function create(User $user, ?PessoaDelegacao $participante = null): bool
    {
        return $this->chefePodeEditar($user, $participante?->delegacao_id);
    }

    public function update(User $user, PessoaDelegacao $participante): bool
    {
        return $this->secretariaDaEdicao($user, $participante)
            || $this->chefePodeEditar($user, $participante->delegacao_id);
    }

    public function delete(User $user, PessoaDelegacao $participante): bool
    {
        return $this->chefePodeEditar($user, $participante->delegacao_id);
    }

    public function ratificar(User $user, PessoaDelegacao $participante): bool
    {
        return $this->secretariaDaEdicao($user, $participante);
    }

    public function liberarCracha(User $user, PessoaDelegacao $participante): bool
    {
        return $this->secretariaDaEdicao($user, $participante);
    }

    private function secretariaDaEdicao(User $user, PessoaDelegacao $participante): bool
    {
        return $this->atuaNoEvento(
            $user,
            $this->contexto()->eventoIdDaDelegacao($participante->delegacao_id),
            PerfilUsuario::Secretaria,
        );
    }
}
