<?php

namespace App\Support;

use App\Models\Evento;
use App\Models\User;
use Illuminate\Support\Collection;

class EdicaoAtivaService
{
    public const CHAVE_SESSAO = 'jifms.evento_ativo_id';

    public function __construct(private readonly ContextoAutorizacao $contexto) {}

    /**
     * Edições visíveis ao operador: todas para Administrador; demais perfis apenas com vínculo ativo.
     *
     * @return Collection<int, Evento>
     */
    public function eventosAcessiveis(User $user): Collection
    {
        $ids = $this->contexto->eventosAcessiveisIds($user);

        if ($ids === []) {
            return new Collection;
        }

        return Evento::query()
            ->with('campusSede')
            ->whereIn('id', $ids)
            ->orderByDesc('ano')
            ->orderByDesc('data_inicio_evento')
            ->orderByDesc('id')
            ->get();
    }

    /**
     * Resolve a edição ativa da sessão, com fallback para a edição acessível mais recente.
     *
     * @param  Collection<int, Evento>|null  $acessiveis
     */
    public function resolverEdicaoAtiva(User $user, ?Collection $acessiveis = null): ?Evento
    {
        $acessiveis ??= $this->eventosAcessiveis($user);

        if ($acessiveis->isEmpty()) {
            session()->forget(self::CHAVE_SESSAO);

            return null;
        }

        $selecionadaId = session(self::CHAVE_SESSAO);
        $evento = $selecionadaId === null ? null : $acessiveis->firstWhere('id', (int) $selecionadaId);

        if ($evento === null) {
            $evento = $acessiveis->first();
            session()->put(self::CHAVE_SESSAO, $evento->id);
        }

        return $evento;
    }

    public function definirEdicaoAtiva(Evento $evento): void
    {
        session()->put(self::CHAVE_SESSAO, $evento->id);
    }
}
