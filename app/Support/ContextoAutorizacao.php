<?php

namespace App\Support;

use App\Enums\PerfilUsuario;
use App\Enums\StatusInscricao;
use App\Enums\TipoComissao;
use App\Enums\TipoParticipacaoDelegacao;
use App\Models\ComissaoOrganizadora;
use App\Models\Competidor;
use App\Models\Delegacao;
use App\Models\Evento;
use App\Models\EventoCategoria;
use App\Models\PessoaDelegacao;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Consolida os vínculos contextuais (comissão e delegação) de uma conta de acesso.
 *
 * As consultas são memoizadas por instância (uma por requisição) para evitar N+1
 * nas Policies. Use {@see self::limpar()} quando os vínculos mudarem no mesmo ciclo.
 */
class ContextoAutorizacao
{
    /** @var array<int, Collection<int, ComissaoOrganizadora>> */
    private array $comissoes = [];

    /** @var array<int, array<int, int>> */
    private array $delegacoesComoChefe = [];

    /** @var array<int, int|null> */
    private array $eventoPorDelegacao = [];

    /** @var array<int, int|null> */
    private array $eventoPorEventoCategoria = [];

    /** @var array<int, int|null> */
    private array $delegacaoPorPessoaDelegacao = [];

    /** @var array<int, array<int, int>> */
    private array $delegacoesPorPessoa = [];

    /** @var array<int, list<int>> */
    private array $eventosPorPessoa = [];

    /** @var array<int, int|null> */
    private array $delegacaoPorCompetidor = [];

    /** @var array<int, bool> */
    private array $ratificadaPorDelegacao = [];

    /** @var array<string, Delegacao|null> */
    private array $delegacaoAtivaPorUsuarioEvento = [];

    /** @var list<int>|null */
    private ?array $todosEventosIds = null;

    public function limpar(): void
    {
        $this->comissoes = [];
        $this->delegacoesComoChefe = [];
        $this->eventoPorDelegacao = [];
        $this->eventoPorEventoCategoria = [];
        $this->delegacaoPorPessoaDelegacao = [];
        $this->delegacoesPorPessoa = [];
        $this->eventosPorPessoa = [];
        $this->delegacaoPorCompetidor = [];
        $this->ratificadaPorDelegacao = [];
        $this->delegacaoAtivaPorUsuarioEvento = [];
        $this->todosEventosIds = null;
    }

    public function ehAdministrador(User $user): bool
    {
        return $user->ativo && $user->perfil === PerfilUsuario::Administrador;
    }

    /**
     * @param  list<TipoComissao>|null  $comissoes
     */
    public function integraComissaoNoEvento(User $user, int $eventoId, ?array $comissoes = null): bool
    {
        if (! $user->ativo) {
            return false;
        }

        return $this->comissoesDoUsuario($user)->contains(
            fn (ComissaoOrganizadora $membro): bool => (int) $membro->evento_id === $eventoId
                && ($comissoes === null || in_array($membro->comissao, $comissoes, true)),
        );
    }

    public function isChefeDaDelegacao(User $user, int $delegacaoId): bool
    {
        if (! $user->ativo || $user->perfil !== PerfilUsuario::ChefeDelegacao) {
            return false;
        }

        return array_key_exists($delegacaoId, $this->delegacoesComoChefe($user));
    }

    public function delegacaoRatificada(int $delegacaoId): bool
    {
        if (! array_key_exists($delegacaoId, $this->ratificadaPorDelegacao)) {
            $this->ratificadaPorDelegacao[$delegacaoId] = Delegacao::query()
                ->whereKey($delegacaoId)
                ->whereNotNull('ratificada_em')
                ->exists();
        }

        return $this->ratificadaPorDelegacao[$delegacaoId];
    }

    /**
     * Após a ratificação (Art. 13) o Chefe de Delegação passa a ter apenas consulta.
     */
    public function podeEditarDelegacaoComoChefe(User $user, int $delegacaoId): bool
    {
        return $this->isChefeDaDelegacao($user, $delegacaoId)
            && ! $this->delegacaoRatificada($delegacaoId);
    }

    public function chefeTemDelegacaoEditavel(User $user): bool
    {
        if (! $user->ativo || $user->perfil !== PerfilUsuario::ChefeDelegacao) {
            return false;
        }

        foreach (array_keys($this->delegacoesComoChefe($user)) as $delegacaoId) {
            if (! $this->delegacaoRatificada($delegacaoId)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Vínculo exigido por perfil: Chefe de Delegação atua na delegação; os demais perfis
     * não-administradores atuam por designação na Comissão Organizadora da edição.
     */
    public function temVinculoNoEvento(User $user, int $eventoId): bool
    {
        if (! $user->ativo) {
            return false;
        }

        if ($user->perfil === PerfilUsuario::Administrador) {
            return true;
        }

        return in_array($eventoId, $this->eventosAcessiveisIds($user), true);
    }

    public function temAlgumVinculo(User $user): bool
    {
        return $user->ativo && $this->eventosAcessiveisIds($user) !== [];
    }

    /**
     * @return list<int>
     */
    public function eventosAcessiveisIds(User $user): array
    {
        if (! $user->ativo) {
            return [];
        }

        if ($user->perfil === PerfilUsuario::Administrador) {
            $this->todosEventosIds ??= Evento::query()->pluck('id')->map(fn ($id): int => (int) $id)->all();

            return $this->todosEventosIds;
        }

        if ($user->perfil === PerfilUsuario::ChefeDelegacao) {
            return array_values(array_unique(array_values($this->delegacoesComoChefe($user))));
        }

        return $this->comissoesDoUsuario($user)
            ->pluck('evento_id')
            ->map(fn ($id): int => (int) $id)
            ->unique()
            ->values()
            ->all();
    }

    public function delegacaoAtivaComoChefe(User $user, int $eventoId): ?Delegacao
    {
        if (! $user->ativo || $user->perfil !== PerfilUsuario::ChefeDelegacao) {
            return null;
        }

        $chave = $user->id.':'.$eventoId;

        if (! array_key_exists($chave, $this->delegacaoAtivaPorUsuarioEvento)) {
            $delegacaoId = array_search($eventoId, $this->delegacoesComoChefe($user), true);

            $this->delegacaoAtivaPorUsuarioEvento[$chave] = $delegacaoId === false
                ? null
                : Delegacao::query()->with('campus')->find($delegacaoId);
        }

        return $this->delegacaoAtivaPorUsuarioEvento[$chave];
    }

    /**
     * @return list<TipoComissao>
     */
    public function comissoesNoEvento(User $user, int $eventoId): array
    {
        return $this->comissoesDoUsuario($user)
            ->filter(fn (ComissaoOrganizadora $membro): bool => (int) $membro->evento_id === $eventoId)
            ->map(fn (ComissaoOrganizadora $membro): TipoComissao => $membro->comissao)
            ->unique(fn (TipoComissao $comissao): string => $comissao->value)
            ->values()
            ->all();
    }

    public function eventoIdDaDelegacao(?int $delegacaoId): ?int
    {
        if ($delegacaoId === null) {
            return null;
        }

        if (! array_key_exists($delegacaoId, $this->eventoPorDelegacao)) {
            $eventoId = Delegacao::query()->whereKey($delegacaoId)->value('evento_id');
            $this->eventoPorDelegacao[$delegacaoId] = $eventoId === null ? null : (int) $eventoId;
        }

        return $this->eventoPorDelegacao[$delegacaoId];
    }

    public function eventoIdDaEventoCategoria(?int $eventoCategoriaId): ?int
    {
        if ($eventoCategoriaId === null) {
            return null;
        }

        if (! array_key_exists($eventoCategoriaId, $this->eventoPorEventoCategoria)) {
            $eventoId = EventoCategoria::query()->whereKey($eventoCategoriaId)->value('evento_id');
            $this->eventoPorEventoCategoria[$eventoCategoriaId] = $eventoId === null ? null : (int) $eventoId;
        }

        return $this->eventoPorEventoCategoria[$eventoCategoriaId];
    }

    public function delegacaoIdDaPessoaDelegacao(?int $pessoaDelegacaoId): ?int
    {
        if ($pessoaDelegacaoId === null) {
            return null;
        }

        if (! array_key_exists($pessoaDelegacaoId, $this->delegacaoPorPessoaDelegacao)) {
            $delegacaoId = PessoaDelegacao::query()->whereKey($pessoaDelegacaoId)->value('delegacao_id');
            $this->delegacaoPorPessoaDelegacao[$pessoaDelegacaoId] = $delegacaoId === null ? null : (int) $delegacaoId;
        }

        return $this->delegacaoPorPessoaDelegacao[$pessoaDelegacaoId];
    }

    /**
     * Delegações ativas em que a pessoa participa (exclui inscrições excluídas/substituídas).
     *
     * @return array<int, int> delegacao_id => evento_id
     */
    public function delegacoesDaPessoa(int $pessoaId): array
    {
        if (! array_key_exists($pessoaId, $this->delegacoesPorPessoa)) {
            $this->delegacoesPorPessoa[$pessoaId] = PessoaDelegacao::query()
                ->join('delegacoes', 'delegacoes.id', '=', 'pessoas_delegacoes.delegacao_id')
                ->where('pessoas_delegacoes.pessoa_id', $pessoaId)
                ->whereNotIn('pessoas_delegacoes.status_inscricao', [
                    StatusInscricao::Excluida->value,
                    StatusInscricao::Substituida->value,
                ])
                ->pluck('delegacoes.evento_id', 'delegacoes.id')
                ->map(fn ($eventoId): int => (int) $eventoId)
                ->all();
        }

        return $this->delegacoesPorPessoa[$pessoaId];
    }

    /**
     * Edições em que a pessoa participa (por delegação ou por comissão organizadora).
     *
     * @return list<int>
     */
    public function eventosDaPessoa(int $pessoaId): array
    {
        if (! array_key_exists($pessoaId, $this->eventosPorPessoa)) {
            $porComissao = ComissaoOrganizadora::query()
                ->where('pessoa_id', $pessoaId)
                ->pluck('evento_id')
                ->map(fn ($eventoId): int => (int) $eventoId)
                ->all();

            $this->eventosPorPessoa[$pessoaId] = array_values(array_unique([
                ...array_values($this->delegacoesDaPessoa($pessoaId)),
                ...$porComissao,
            ]));
        }

        return $this->eventosPorPessoa[$pessoaId];
    }

    public function delegacaoIdDoCompetidor(?int $competidorId): ?int
    {
        if ($competidorId === null) {
            return null;
        }

        if (! array_key_exists($competidorId, $this->delegacaoPorCompetidor)) {
            $delegacaoId = Competidor::query()->whereKey($competidorId)->value('delegacao_id');
            $this->delegacaoPorCompetidor[$competidorId] = $delegacaoId === null ? null : (int) $delegacaoId;
        }

        return $this->delegacaoPorCompetidor[$competidorId];
    }

    /**
     * Texto curto exibido no bloco do operador (campus, comissão ou acesso total).
     */
    public function resumoContexto(User $user, ?Evento $evento): string
    {
        if ($user->perfil === PerfilUsuario::Administrador) {
            return 'Acesso total à plataforma';
        }

        if ($user->pessoa_id === null) {
            return 'Conta sem pessoa vinculada';
        }

        if ($evento === null) {
            return 'Sem edição vinculada';
        }

        if ($user->perfil === PerfilUsuario::ChefeDelegacao) {
            $delegacao = $this->delegacaoAtivaComoChefe($user, $evento->id);

            return $delegacao !== null
                ? 'Delegação: '.$delegacao->campus->nome
                : 'Sem delegação nesta edição';
        }

        $comissoes = $this->comissoesNoEvento($user, $evento->id);

        if ($comissoes === []) {
            return 'Sem comissão nesta edição';
        }

        return 'Comissão: '.implode(', ', array_map(fn (TipoComissao $comissao): string => $comissao->label(), $comissoes));
    }

    /**
     * @return Collection<int, ComissaoOrganizadora>
     */
    private function comissoesDoUsuario(User $user): Collection
    {
        if (! array_key_exists($user->id, $this->comissoes)) {
            $this->comissoes[$user->id] = $user->pessoa_id === null
                ? new Collection
                : ComissaoOrganizadora::query()->where('pessoa_id', $user->pessoa_id)->get();
        }

        return $this->comissoes[$user->id];
    }

    /**
     * @return array<int, int> delegacao_id => evento_id
     */
    private function delegacoesComoChefe(User $user): array
    {
        if (! array_key_exists($user->id, $this->delegacoesComoChefe)) {
            if ($user->pessoa_id === null) {
                $this->delegacoesComoChefe[$user->id] = [];
            } else {
                $linhas = PessoaDelegacao::query()
                    ->join('delegacoes', 'delegacoes.id', '=', 'pessoas_delegacoes.delegacao_id')
                    ->where('pessoas_delegacoes.pessoa_id', $user->pessoa_id)
                    ->where('pessoas_delegacoes.tipo_participacao', TipoParticipacaoDelegacao::ChefeDelegacao->value)
                    ->whereNotIn('pessoas_delegacoes.status_inscricao', [
                        StatusInscricao::Excluida->value,
                        StatusInscricao::Substituida->value,
                    ])
                    ->get(['delegacoes.id', 'delegacoes.evento_id', 'delegacoes.ratificada_em']);

                $mapa = [];

                foreach ($linhas as $linha) {
                    $delegacaoId = (int) $linha->id;
                    $mapa[$delegacaoId] = (int) $linha->evento_id;
                    $this->ratificadaPorDelegacao[$delegacaoId] = $linha->ratificada_em !== null;
                }

                $this->delegacoesComoChefe[$user->id] = $mapa;
            }
        }

        return $this->delegacoesComoChefe[$user->id];
    }
}
