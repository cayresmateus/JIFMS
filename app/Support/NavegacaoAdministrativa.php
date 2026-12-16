<?php

namespace App\Support;

use App\Models\Campus;
use App\Models\ComissaoOrganizadora;
use App\Models\Confronto;
use App\Models\Delegacao;
use App\Models\Documento;
use App\Models\Evento;
use App\Models\FaseCompeticao;
use App\Models\Modalidade;
use App\Models\Ocorrencia;
use App\Models\User;

/**
 * Registro central de navegação administrativa filtrado por permissões reais.
 *
 * Na Fase 2 apenas `Central de Operações` possui `disponivel: true`. Os demais módulos
 * já permanecem declarados com suas regras de permissão para ativação nas Fases 3–6.
 */
class NavegacaoAdministrativa
{
    /**
     * @return array<string, list<array{id: string, grupo: string, label: string, route: ?string, icon: string, disponivel: bool, ativo: bool}>>
     */
    public function gruposPara(User $user, ?Evento $edicaoAtiva = null, bool $somenteDisponiveis = true): array
    {
        $definicoes = [
            [
                'id' => 'painel',
                'grupo' => 'Operação',
                'label' => 'Central de Operações',
                'route' => 'admin.painel',
                'icon' => 'painel',
                'disponivel' => true,
                'podeVisualizar' => fn (User $u): bool => $u->ativo,
            ],
            [
                'id' => 'delegacoes',
                'grupo' => 'Operação',
                'label' => 'Delegações e Inscrições',
                'route' => null,
                'icon' => 'usuarios',
                'disponivel' => false,
                'podeVisualizar' => fn (User $u): bool => $u->can('viewAny', Delegacao::class),
            ],
            [
                'id' => 'documentos',
                'grupo' => 'Operação',
                'label' => 'Homologação Documental',
                'route' => null,
                'icon' => 'documento',
                'disponivel' => false,
                'podeVisualizar' => fn (User $u): bool => $u->can('viewAny', Documento::class),
            ],
            [
                'id' => 'chaves',
                'grupo' => 'Operação',
                'label' => 'Chaves e Grupos',
                'route' => null,
                'icon' => 'chave',
                'disponivel' => false,
                'podeVisualizar' => fn (User $u): bool => $u->can('viewAny', FaseCompeticao::class),
            ],
            [
                'id' => 'confrontos',
                'grupo' => 'Operação',
                'label' => 'Partidas e Súmulas',
                'route' => null,
                'icon' => 'prancheta',
                'disponivel' => false,
                'podeVisualizar' => fn (User $u): bool => $u->can('viewAny', Confronto::class),
            ],
            [
                'id' => 'ocorrencias',
                'grupo' => 'Operação',
                'label' => 'Ocorrências e Protestos',
                'route' => null,
                'icon' => 'alerta',
                'disponivel' => false,
                'podeVisualizar' => fn (User $u): bool => $u->can('viewAny', Ocorrencia::class),
            ],
            [
                'id' => 'campi',
                'grupo' => 'Cadastros',
                'label' => 'Campi',
                'route' => null,
                'icon' => 'campus',
                'disponivel' => false,
                'podeVisualizar' => fn (User $u): bool => $u->can('create', Campus::class),
            ],
            [
                'id' => 'eventos',
                'grupo' => 'Cadastros',
                'label' => 'Edições dos Jogos',
                'route' => null,
                'icon' => 'calendario',
                'disponivel' => false,
                'podeVisualizar' => fn (User $u): bool => $u->can('create', Evento::class),
            ],
            [
                'id' => 'modalidades',
                'grupo' => 'Cadastros',
                'label' => 'Modalidades e Categorias',
                'route' => null,
                'icon' => 'trofeu',
                'disponivel' => false,
                'podeVisualizar' => fn (User $u): bool => $u->can('create', Modalidade::class),
            ],
            [
                'id' => 'comissoes',
                'grupo' => 'Gestão',
                'label' => 'Comissões Organizadoras',
                'route' => null,
                'icon' => 'escudo',
                'disponivel' => false,
                'podeVisualizar' => fn (User $u): bool => $u->can('viewAny', ComissaoOrganizadora::class),
            ],
            [
                'id' => 'usuarios',
                'grupo' => 'Gestão',
                'label' => 'Contas de Acesso',
                'route' => null,
                'icon' => 'cadeado',
                'disponivel' => false,
                'podeVisualizar' => fn (User $u): bool => $u->can('viewAny', User::class),
            ],
        ];

        $grupos = [];

        foreach ($definicoes as $item) {
            if ($somenteDisponiveis && ! $item['disponivel']) {
                continue;
            }

            if (! $item['podeVisualizar']($user, $edicaoAtiva)) {
                continue;
            }

            $grupos[$item['grupo']][] = [
                'id' => $item['id'],
                'grupo' => $item['grupo'],
                'label' => $item['label'],
                'route' => $item['route'],
                'icon' => $item['icon'],
                'disponivel' => $item['disponivel'],
                'ativo' => $item['route'] !== null && request()->routeIs($item['route']),
            ];
        }

        return $grupos;
    }
}
