<?php

namespace App\Policies;

use App\Enums\PerfilUsuario;
use App\Enums\TipoComissao;
use App\Enums\TipoOcorrencia;
use App\Models\Ocorrencia;
use App\Models\User;
use App\Policies\Concerns\AutorizaPorContexto;

/**
 * Ocorrências disciplinares e protestos (Títulos VIII e IX).
 *
 * - Consulta e registro: perfis de comissão vinculados à edição; Chefe de Delegação consulta
 *   ocorrências da própria delegação (ou que registrou) e pode protocolar protestos na sua edição.
 * - Julgamento (julgar): estritamente Administrador (Gate::before) ou Chefe de Comissão
 *   designado na Comissão Disciplinar ou Coordenação Geral daquela edição.
 */
class OcorrenciaPolicy
{
    use AutorizaPorContexto;

    public function viewAny(User $user): bool
    {
        return $this->temAlgumVinculo($user);
    }

    public function view(User $user, Ocorrencia $ocorrencia): bool
    {
        if ($this->atuaNoEvento($user, $ocorrencia->evento_id, ...$this->perfisDeComissao())) {
            return true;
        }

        if ($user->perfil !== PerfilUsuario::ChefeDelegacao) {
            return false;
        }

        $delegacaoParticipante = $this->contexto()->delegacaoIdDaPessoaDelegacao($ocorrencia->pessoa_delegacao_id);
        $delegacaoCompetidor = $this->contexto()->delegacaoIdDoCompetidor($ocorrencia->competidor_id);

        if ($this->ehChefeDaDelegacao($user, $delegacaoParticipante)
            || $this->ehChefeDaDelegacao($user, $delegacaoCompetidor)) {
            return true;
        }

        return $user->pessoa_id !== null
            && $ocorrencia->autor_registro_id === $user->pessoa_id
            && $this->temVinculoNoEvento($user, $ocorrencia->evento_id);
    }

    public function create(User $user, ?Ocorrencia $ocorrencia = null): bool
    {
        if ($ocorrencia === null) {
            return $this->temAlgumVinculo($user);
        }

        if (! $this->temVinculoNoEvento($user, $ocorrencia->evento_id)) {
            return false;
        }

        if ($user->perfil === PerfilUsuario::ChefeDelegacao) {
            return $ocorrencia->tipo === TipoOcorrencia::Protesto;
        }

        return true;
    }

    public function julgar(User $user, Ocorrencia $ocorrencia): bool
    {
        return $this->perfilEstaEntre($user, PerfilUsuario::ChefeComissao)
            && $this->contexto()->integraComissaoNoEvento(
                $user,
                $ocorrencia->evento_id,
                [TipoComissao::Disciplinar, TipoComissao::CoordenacaoGeral],
            );
    }
}
