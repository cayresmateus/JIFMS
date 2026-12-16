<?php

namespace App\Policies;

use App\Enums\PerfilUsuario;
use App\Models\Pessoa;
use App\Models\User;
use App\Policies\Concerns\AutorizaPorContexto;

/**
 * Pessoa (cadastro civil, dados restritos por ECA/LGPD).
 *
 * - Secretaria: consulta, cria e atualiza pessoas das edições em que está vinculada.
 * - Chefe/Auxiliar de Comissão: consulta pessoas das edições em que atuam.
 * - Chefe de Delegação: consulta e (antes da ratificação) cadastra/atualiza pessoas da própria delegação.
 * - Mesário: sem acesso a dados civis.
 */
class PessoaPolicy
{
    use AutorizaPorContexto;

    public function viewAny(User $user): bool
    {
        return $this->temAlgumVinculo($user, PerfilUsuario::Secretaria);
    }

    public function view(User $user, Pessoa $pessoa): bool
    {
        return $this->pessoaDaEdicao($user, $pessoa, PerfilUsuario::Secretaria, PerfilUsuario::ChefeComissao, PerfilUsuario::AuxiliarComissao)
            || $this->pessoaDeDelegacaoDoChefe($user, $pessoa, somenteEditavel: false);
    }

    public function create(User $user, ?Pessoa $pessoa = null): bool
    {
        return $this->temAlgumVinculo($user, PerfilUsuario::Secretaria)
            || $this->contexto()->chefeTemDelegacaoEditavel($user);
    }

    public function update(User $user, Pessoa $pessoa): bool
    {
        return $this->pessoaDaEdicao($user, $pessoa, PerfilUsuario::Secretaria)
            || $this->pessoaDeDelegacaoDoChefe($user, $pessoa, somenteEditavel: true);
    }

    private function pessoaDaEdicao(User $user, Pessoa $pessoa, PerfilUsuario ...$perfis): bool
    {
        if (! $this->perfilEstaEntre($user, ...$perfis)) {
            return false;
        }

        $eventosDaPessoa = $this->contexto()->eventosDaPessoa($pessoa->id);

        return array_intersect($eventosDaPessoa, $this->contexto()->eventosAcessiveisIds($user)) !== [];
    }

    private function pessoaDeDelegacaoDoChefe(User $user, Pessoa $pessoa, bool $somenteEditavel): bool
    {
        foreach (array_keys($this->contexto()->delegacoesDaPessoa($pessoa->id)) as $delegacaoId) {
            $permitido = $somenteEditavel
                ? $this->chefePodeEditar($user, $delegacaoId)
                : $this->ehChefeDaDelegacao($user, $delegacaoId);

            if ($permitido) {
                return true;
            }
        }

        return false;
    }
}
