<?php

namespace App\Policies;

use App\Enums\PerfilUsuario;
use App\Models\Documento;
use App\Models\User;
use App\Policies\Concerns\AutorizaPorContexto;

/**
 * Documento (dados restritos por ECA/LGPD).
 *
 * O contexto do documento é resolvido pela delegação, pela inscrição individual ou pelas
 * delegações da pessoa. Somente a Secretaria vinculada à edição valida (aprova/rejeita) e
 * somente o Chefe da própria delegação envia/remove, antes da ratificação.
 * Comissões esportivas e Mesário não acessam documentos.
 */
class DocumentoPolicy
{
    use AutorizaPorContexto;

    public function viewAny(User $user): bool
    {
        return $this->temAlgumVinculo($user, PerfilUsuario::Secretaria, PerfilUsuario::ChefeDelegacao);
    }

    public function view(User $user, Documento $documento): bool
    {
        foreach ($this->delegacoesDoDocumento($documento) as $delegacaoId => $eventoId) {
            if ($this->atuaNoEvento($user, $eventoId, PerfilUsuario::Secretaria)
                || $this->ehChefeDaDelegacao($user, $delegacaoId)) {
                return true;
            }
        }

        return false;
    }

    public function create(User $user, ?Documento $documento = null): bool
    {
        return $this->chefeEditaDocumento($user, $documento);
    }

    public function delete(User $user, Documento $documento): bool
    {
        return $this->chefeEditaDocumento($user, $documento);
    }

    public function aprovar(User $user, Documento $documento): bool
    {
        return $this->secretariaDaEdicao($user, $documento);
    }

    public function rejeitar(User $user, Documento $documento): bool
    {
        return $this->secretariaDaEdicao($user, $documento);
    }

    private function secretariaDaEdicao(User $user, Documento $documento): bool
    {
        foreach ($this->delegacoesDoDocumento($documento) as $eventoId) {
            if ($this->atuaNoEvento($user, $eventoId, PerfilUsuario::Secretaria)) {
                return true;
            }
        }

        return false;
    }

    private function chefeEditaDocumento(User $user, ?Documento $documento): bool
    {
        if ($documento === null) {
            return $this->chefePodeEditar($user, null);
        }

        foreach (array_keys($this->delegacoesDoDocumento($documento)) as $delegacaoId) {
            if ($this->chefePodeEditar($user, $delegacaoId)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return array<int, int> delegacao_id => evento_id
     */
    private function delegacoesDoDocumento(Documento $documento): array
    {
        $contexto = $this->contexto();
        $delegacoes = [];

        if ($documento->delegacao_id !== null) {
            $delegacoes[$documento->delegacao_id] = $contexto->eventoIdDaDelegacao($documento->delegacao_id);
        }

        if ($documento->pessoa_delegacao_id !== null) {
            $delegacaoId = $contexto->delegacaoIdDaPessoaDelegacao($documento->pessoa_delegacao_id);

            if ($delegacaoId !== null) {
                $delegacoes[$delegacaoId] = $contexto->eventoIdDaDelegacao($delegacaoId);
            }
        }

        if ($documento->delegacao_id === null && $documento->pessoa_delegacao_id === null && $documento->pessoa_id !== null) {
            $delegacoes = $contexto->delegacoesDaPessoa($documento->pessoa_id);
        }

        return array_filter($delegacoes, fn (?int $eventoId): bool => $eventoId !== null);
    }
}
