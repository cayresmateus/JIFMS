<?php

namespace App\Support;

use App\Enums\PerfilUsuario;
use App\Enums\StatusConfronto;
use App\Enums\StatusDocumento;
use App\Enums\StatusInscricao;
use App\Models\Confronto;
use App\Models\Delegacao;
use App\Models\DelegacaoCategoria;
use App\Models\Documento;
use App\Models\Evento;
use App\Models\EventoCategoria;
use App\Models\Ocorrencia;
use App\Models\PessoaDelegacao;
use App\Models\User;
use Illuminate\Database\Query\Builder;

/**
 * Calcula os 4 indicadores reais exibidos na Central de Operações, respeitando
 * o escopo de visibilidade do perfil autenticado.
 */
class PainelResumoService
{
    public function __construct(private readonly ContextoAutorizacao $contexto) {}

    /**
     * @return list<array{label: string, value: string, meta: string, tone: string}>
     */
    public function indicadores(User $user, Evento $evento): array
    {
        if ($user->perfil === PerfilUsuario::ChefeDelegacao) {
            return $this->indicadoresChefeDelegacao($user, $evento);
        }

        if ($user->perfil === PerfilUsuario::Mesario) {
            return $this->indicadoresMesario($evento);
        }

        return $this->indicadoresGestao($evento);
    }

    /**
     * @return list<array{label: string, value: string, meta: string, tone: string}>
     */
    private function indicadoresGestao(Evento $evento): array
    {
        $resumoDelegacoes = Delegacao::query()
            ->where('evento_id', $evento->id)
            ->selectRaw('COUNT(*) AS total, COUNT(ratificada_em) AS ratificadas')
            ->first();

        $totalDelegacoes = (int) ($resumoDelegacoes->total ?? 0);
        $delegacoesRatificadas = (int) ($resumoDelegacoes->ratificadas ?? 0);

        $resumoCategorias = EventoCategoria::query()
            ->join('categorias', 'categorias.id', '=', 'eventos_categorias.categoria_id')
            ->where('eventos_categorias.evento_id', $evento->id)
            ->selectRaw('COUNT(*) AS total_categorias, COUNT(DISTINCT categorias.modalidade_id) AS total_modalidades')
            ->first();

        $totalCategorias = (int) ($resumoCategorias->total_categorias ?? 0);
        $totalModalidades = (int) ($resumoCategorias->total_modalidades ?? 0);

        $statusInativos = [StatusInscricao::Excluida->value, StatusInscricao::Substituida->value];

        $documentosPendentes = Documento::query()
            ->where('status_validacao', StatusDocumento::Enviado->value)
            ->where(function ($query) use ($evento, $statusInativos): void {
                $query->whereExists(function (Builder $sub) use ($evento): void {
                    $sub->selectRaw('1')
                        ->from('delegacoes')
                        ->whereColumn('delegacoes.id', 'documentos.delegacao_id')
                        ->where('delegacoes.evento_id', $evento->id);
                })
                    ->orWhereExists(function (Builder $sub) use ($evento, $statusInativos): void {
                        $sub->selectRaw('1')
                            ->from('pessoas_delegacoes')
                            ->join('delegacoes', 'delegacoes.id', '=', 'pessoas_delegacoes.delegacao_id')
                            ->whereColumn('pessoas_delegacoes.id', 'documentos.pessoa_delegacao_id')
                            ->where('delegacoes.evento_id', $evento->id)
                            ->whereNotIn('pessoas_delegacoes.status_inscricao', $statusInativos);
                    })
                    ->orWhere(function ($sub) use ($evento, $statusInativos): void {
                        $sub->whereNull('documentos.delegacao_id')
                            ->whereNull('documentos.pessoa_delegacao_id')
                            ->whereNotNull('documentos.pessoa_id')
                            ->whereExists(function (Builder $exists) use ($evento, $statusInativos): void {
                                $exists->selectRaw('1')
                                    ->from('pessoas_delegacoes')
                                    ->join('delegacoes', 'delegacoes.id', '=', 'pessoas_delegacoes.delegacao_id')
                                    ->whereColumn('pessoas_delegacoes.pessoa_id', 'documentos.pessoa_id')
                                    ->where('delegacoes.evento_id', $evento->id)
                                    ->whereNotIn('pessoas_delegacoes.status_inscricao', $statusInativos);
                            });
                    });
            })
            ->count();

        $totalConfrontos = Confronto::query()
            ->join('eventos_categorias', 'eventos_categorias.id', '=', 'confrontos.evento_categoria_id')
            ->where('eventos_categorias.evento_id', $evento->id)
            ->count();

        $totalOcorrencias = Ocorrencia::query()->where('evento_id', $evento->id)->count();

        return [
            [
                'label' => 'Delegações inscritas',
                'value' => (string) $totalDelegacoes,
                'meta' => $this->plural($delegacoesRatificadas, 'ratificada', 'ratificadas').' no congresso técnico',
                'tone' => 'default',
            ],
            [
                'label' => 'Categorias habilitadas',
                'value' => (string) $totalCategorias,
                'meta' => $this->plural($totalModalidades, 'modalidade configurada', 'modalidades configuradas'),
                'tone' => 'default',
            ],
            [
                'label' => 'Documentos pendentes',
                'value' => (string) $documentosPendentes,
                'meta' => $documentosPendentes > 0 ? 'Aguardando conferência da secretaria' : 'Nenhuma pendência documental',
                'tone' => $documentosPendentes > 0 ? 'warning' : 'default',
            ],
            [
                'label' => 'Confrontos registrados',
                'value' => (string) $totalConfrontos,
                'meta' => $this->plural($totalOcorrencias, 'ocorrência', 'ocorrências').' em ata',
                'tone' => $totalOcorrencias > 0 ? 'danger' : 'default',
            ],
        ];
    }

    /**
     * @return list<array{label: string, value: string, meta: string, tone: string}>
     */
    private function indicadoresMesario(Evento $evento): array
    {
        $resumoConfrontos = Confronto::query()
            ->join('eventos_categorias', 'eventos_categorias.id', '=', 'confrontos.evento_categoria_id')
            ->where('eventos_categorias.evento_id', $evento->id)
            ->selectRaw(
                'SUM(CASE WHEN confrontos.status = ? THEN 1 ELSE 0 END) AS agendados, '
                .'SUM(CASE WHEN confrontos.status = ? THEN 1 ELSE 0 END) AS em_andamento, '
                .'SUM(CASE WHEN confrontos.status IN (?, ?) THEN 1 ELSE 0 END) AS encerrados',
                [
                    StatusConfronto::Agendado->value,
                    StatusConfronto::EmAndamento->value,
                    StatusConfronto::Encerrado->value,
                    StatusConfronto::Wo->value,
                ],
            )
            ->first();

        $agendados = (int) ($resumoConfrontos->agendados ?? 0);
        $emAndamento = (int) ($resumoConfrontos->em_andamento ?? 0);
        $encerrados = (int) ($resumoConfrontos->encerrados ?? 0);

        $ocorrencias = Ocorrencia::query()->where('evento_id', $evento->id)->count();

        return [
            [
                'label' => 'Partidas em andamento',
                'value' => (string) $emAndamento,
                'meta' => $emAndamento > 0 ? 'Em quadra neste momento' : 'Nenhuma partida ativa',
                'tone' => $emAndamento > 0 ? 'live' : 'default',
            ],
            [
                'label' => 'Partidas agendadas',
                'value' => (string) $agendados,
                'meta' => 'Aguardando abertura de súmula',
                'tone' => 'default',
            ],
            [
                'label' => 'Partidas encerradas',
                'value' => (string) $encerrados,
                'meta' => 'Incluindo decisões por W.O.',
                'tone' => 'default',
            ],
            [
                'label' => 'Ocorrências registradas',
                'value' => (string) $ocorrencias,
                'meta' => 'Expulsões, protestos e atas',
                'tone' => $ocorrencias > 0 ? 'danger' : 'default',
            ],
        ];
    }

    /**
     * @return list<array{label: string, value: string, meta: string, tone: string}>
     */
    private function indicadoresChefeDelegacao(User $user, Evento $evento): array
    {
        $delegacao = $this->contexto->delegacaoAtivaComoChefe($user, $evento->id);

        if ($delegacao === null) {
            return [];
        }

        $statusInativos = [StatusInscricao::Excluida->value, StatusInscricao::Substituida->value];

        $participantes = PessoaDelegacao::query()
            ->where('delegacao_id', $delegacao->id)
            ->whereNotIn('status_inscricao', $statusInativos)
            ->count();

        $docsPendentes = Documento::query()
            ->whereIn('status_validacao', [StatusDocumento::Enviado->value, StatusDocumento::Rejeitado->value])
            ->where(function ($query) use ($delegacao, $statusInativos): void {
                $query->where('documentos.delegacao_id', $delegacao->id)
                    ->orWhereExists(function (Builder $sub) use ($delegacao, $statusInativos): void {
                        $sub->selectRaw('1')
                            ->from('pessoas_delegacoes')
                            ->whereColumn('pessoas_delegacoes.id', 'documentos.pessoa_delegacao_id')
                            ->where('pessoas_delegacoes.delegacao_id', $delegacao->id)
                            ->whereNotIn('pessoas_delegacoes.status_inscricao', $statusInativos);
                    })
                    ->orWhere(function ($sub) use ($delegacao, $statusInativos): void {
                        $sub->whereNull('documentos.delegacao_id')
                            ->whereNull('documentos.pessoa_delegacao_id')
                            ->whereNotNull('documentos.pessoa_id')
                            ->whereExists(function (Builder $exists) use ($delegacao, $statusInativos): void {
                                $exists->selectRaw('1')
                                    ->from('pessoas_delegacoes')
                                    ->whereColumn('pessoas_delegacoes.pessoa_id', 'documentos.pessoa_id')
                                    ->where('pessoas_delegacoes.delegacao_id', $delegacao->id)
                                    ->whereNotIn('pessoas_delegacoes.status_inscricao', $statusInativos);
                            });
                    });
            })
            ->count();

        $categoriasInscritas = DelegacaoCategoria::query()
            ->where('delegacao_id', $delegacao->id)
            ->count();

        $ratificada = $delegacao->ratificada_em !== null;

        return [
            [
                'label' => 'Participantes da delegação',
                'value' => (string) $participantes,
                'meta' => $delegacao->limite_atletas === null
                    ? 'Campus sede · limite ilimitado'
                    : 'Limite regulamentar: '.$delegacao->limite_atletas.' atletas',
                'tone' => 'default',
            ],
            [
                'label' => 'Documentos pendentes',
                'value' => (string) $docsPendentes,
                'meta' => $docsPendentes > 0 ? 'Enviados ou aguardando correção' : 'Documentação em dia',
                'tone' => $docsPendentes > 0 ? 'warning' : 'default',
            ],
            [
                'label' => 'Categorias inscritas',
                'value' => (string) $categoriasInscritas,
                'meta' => $delegacao->campus->nome,
                'tone' => 'default',
            ],
            [
                'label' => 'Situação da delegação',
                'value' => $ratificada ? 'Ratificada' : 'Em preparação',
                'meta' => $ratificada
                    ? 'Somente leitura após congresso técnico'
                    : 'Aberta para gestão da delegação',
                'tone' => $ratificada ? 'live' : 'warning',
            ],
        ];
    }

    private function plural(int $quantidade, string $singular, string $plural): string
    {
        return $quantidade.' '.($quantidade === 1 ? $singular : $plural);
    }
}
