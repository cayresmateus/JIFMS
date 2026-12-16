<?php

namespace App\Policies\Concerns;

use App\Enums\PerfilUsuario;
use App\Models\User;
use App\Support\ContextoAutorizacao;

/**
 * Primitivas de autorização contextual compartilhadas pelas Policies.
 *
 * O Administrador ativo é liberado e contas inativas são barradas por Gate::before;
 * os métodos abaixo avaliam apenas perfis não-administradores, que sempre exigem
 * vínculo explícito na edição (comissão ou delegação).
 */
trait AutorizaPorContexto
{
    protected function contexto(): ContextoAutorizacao
    {
        return app(ContextoAutorizacao::class);
    }

    /**
     * @return list<PerfilUsuario>
     */
    protected function perfisDeComissao(): array
    {
        return [
            PerfilUsuario::Secretaria,
            PerfilUsuario::ChefeComissao,
            PerfilUsuario::AuxiliarComissao,
            PerfilUsuario::Mesario,
        ];
    }

    protected function perfilEstaEntre(User $user, PerfilUsuario ...$perfis): bool
    {
        return in_array($user->perfil, $perfis, true);
    }

    /**
     * Perfil permitido E vínculo ativo do perfil com a edição.
     */
    protected function atuaNoEvento(User $user, ?int $eventoId, PerfilUsuario ...$perfis): bool
    {
        return $eventoId !== null
            && $this->perfilEstaEntre($user, ...$perfis)
            && $this->contexto()->temVinculoNoEvento($user, $eventoId);
    }

    /**
     * Qualquer perfil com vínculo na edição (comissão ou delegação) pode consultá-la.
     */
    protected function temVinculoNoEvento(User $user, ?int $eventoId): bool
    {
        return $eventoId !== null && $this->contexto()->temVinculoNoEvento($user, $eventoId);
    }

    protected function temAlgumVinculo(User $user, PerfilUsuario ...$perfis): bool
    {
        if ($perfis !== [] && ! $this->perfilEstaEntre($user, ...$perfis)) {
            return false;
        }

        return $this->contexto()->temAlgumVinculo($user);
    }

    protected function ehChefeDaDelegacao(User $user, ?int $delegacaoId): bool
    {
        return $delegacaoId !== null && $this->contexto()->isChefeDaDelegacao($user, $delegacaoId);
    }

    /**
     * Chefe da delegação e delegação ainda não ratificada (Art. 13).
     * Sem delegação informada (verificação em nível de classe), avalia a capacidade geral.
     */
    protected function chefePodeEditar(User $user, ?int $delegacaoId): bool
    {
        if ($delegacaoId === null) {
            return $this->contexto()->chefeTemDelegacaoEditavel($user);
        }

        return $this->contexto()->podeEditarDelegacaoComoChefe($user, $delegacaoId);
    }

    /**
     * Consulta por perfis de comissão vinculados à edição ou pelo Chefe da própria delegação.
     */
    protected function consultaComissaoOuChefe(User $user, ?int $eventoId, ?int $delegacaoId, PerfilUsuario ...$perfisDeComissao): bool
    {
        if ($perfisDeComissao === []) {
            $perfisDeComissao = $this->perfisDeComissao();
        }

        return $this->atuaNoEvento($user, $eventoId, ...$perfisDeComissao)
            || $this->ehChefeDaDelegacao($user, $delegacaoId);
    }
}
