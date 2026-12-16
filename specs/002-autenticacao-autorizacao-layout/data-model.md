# Data Model & Authorization Matrix: Autenticação, Autorização e Layout Base

**Feature**: `002-autenticacao-autorizacao-layout` | **Date**: 2026-12-16 | **Spec**: [spec.md](spec.md)

---

## 1. Impacto no Schema PostgreSQL

**Nenhuma nova tabela ou migration é necessária na Fase 2.** Toda a persistência reaproveita integralmente o schema entregue na Feature 001:
- `users` (`id`, `pessoa_id`, `name`, `email`, `password`, `perfil`, `ativo`, `remember_token`)
- `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`)
- `comissao_organizadora` (`evento_id`, `pessoa_id`, `comissao`, `papel`) — vínculo de contexto para `Secretaria`, `ChefeComissao`, `AuxiliarComissao` e `Mesario`
- `delegacoes` (`id`, `evento_id`, `campus_id`, `ratificada_em`) e `pessoas_delegacoes` (`delegacao_id`, `pessoa_id`, `tipo_participacao`, `status_inscricao`) — vínculo de contexto para `ChefeDelegacao`
- `eventos`, `eventos_categorias`, `documentos`, `confrontos`, `ocorrencias` — fonte dos indicadores reais da Central de Operações

---

## 2. Regras de Contexto (`App\Support\ContextoAutorizacao`)

Para qualquer `$user` com `$user->ativo === false`: **todas as verificações retornam `false`**.

Para `$user->ativo === true`:
- **Administrador (`PerfilUsuario::Administrador`)**: acesso irrestrito via `Gate::before` (não exige `pessoa_id` nem vínculo na edição).
- **Vínculo em Comissão Organizadora (`integraComissaoNoEvento(User $user, int $eventoId, ?array $comissoes = null): bool`)**:
  - Exige `$user->pessoa_id !== null`.
  - Consulta `comissao_organizadora` onde `evento_id = $eventoId` e `pessoa_id = $user->pessoa_id` (e `comissao IN (...)` quando `$comissoes` for informado).
- **Vínculo como Chefe de Delegação (`isChefeDaDelegacao(User $user, Delegacao $delegacao): bool`)**:
  - Exige `$user->perfil === PerfilUsuario::ChefeDelegacao` e `$user->pessoa_id !== null`.
  - Consulta `pessoas_delegacoes` onde `delegacao_id = $delegacao->id`, `pessoa_id = $user->pessoa_id`, `tipo_participacao = 'CHEFE_DELEGACAO'` e `status_inscricao NOT IN ('EXCLUIDA', 'SUBSTITUIDA')`.
- **Delegação editável pelo Chefe (`podeEditarDelegacaoComoChefe(User $user, Delegacao $delegacao): bool`)**:
  - Verdadeiro somente se `isChefeDaDelegacao($user, $delegacao) && $delegacao->ratificada_em === null` *(regra de congelamento pós-ratificação do Art. 13)*.
- **Edições acessíveis (`eventosAcessiveisIds(User $user): array<int>`)**:
  - `Administrador`: todos os IDs em `eventos`.
  - `ChefeDelegacao`: IDs distintos de `delegacoes.evento_id` onde o usuário é chefe ativo.
  - `Secretaria`, `ChefeComissao`, `AuxiliarComissao`, `Mesario`: IDs distintos de `comissao_organizadora.evento_id` onde `pessoa_id = $user->pessoa_id`.

---

## 3. Matriz Completa de Autorização (6 Perfis × 19 Models)

Legenda:
- **Tudo**: `viewAny`, `view`, `create`, `update`, `delete` + abilities especiais
- **Ver (ed.)**: apenas na edição em que possui vínculo ativo
- **Gerir (ed.)**: `view`, `create`, `update`, `delete` apenas na edição em que possui vínculo ativo
- **Própria deleg.**: restrito à delegação em que atua como `ChefeDelegacao` (escrita bloqueada se `ratificada_em !== null`)
- **Negado**: `false`

| Model / Policy (`#[UsePolicy]`) | Administrador | Secretaria *(com vínculo na edição)* | Chefe de Comissão *(com vínculo na edição)* | Auxiliar de Comissão *(com vínculo na edição)* | Mesário *(com vínculo na edição)* | Chefe de Delegação *(própria delegação)* |
|---|---|---|---|---|---|---|
| `Campus` (`CampusPolicy`) | Tudo | `viewAny`, `view` | `viewAny`, `view` | `viewAny`, `view` | `viewAny`, `view` | `viewAny`, `view` |
| `Evento` (`EventoPolicy`) | Tudo | `viewAny`, `view` (ed.) | `viewAny`, `view` (ed.) | `viewAny`, `view` (ed.) | `viewAny`, `view` (ed.) | `viewAny`, `view` (ed. da deleg.) |
| `Pessoa` (`PessoaPolicy`) | Tudo | `viewAny`, `view`, `create`, `update` | `view` (somente se da edição) | `view` (somente se da edição) | Negado | `view`, `create`, `update` (própria deleg. não ratif.) |
| `ComissaoOrganizadora` (`ComissaoOrganizadoraPolicy`) | Tudo | `view` (ed.) | `view` (ed.) | `view` (ed.) | `view` (ed.) | Negado |
| `Delegacao` (`DelegacaoPolicy`) | Tudo | `view` (ed.), `ratificar` (ed.) | `view` (ed.) | `view` (ed.) | `view` (ed.) | `view` (própria deleg.) |
| `PessoaDelegacao` (`PessoaDelegacaoPolicy`) | Tudo | `view`, `update`, `ratificar`, `liberarCracha` (ed.) | `view` (ed.) | `view` (ed.) | Negado | `view` (própria deleg.); `create`/`update`/`delete` (se não ratif.) |
| `Documento` (`DocumentoPolicy`) | Tudo | `view`, `aprovar`, `rejeitar` (ed.) | Negado | Negado | Negado | `view` (própria deleg.); `create`/`delete` (se não ratif.) |
| `Modalidade` (`ModalidadePolicy`) | Tudo | `viewAny`, `view` | `viewAny`, `view` | `viewAny`, `view` | `viewAny`, `view` | `viewAny`, `view` |
| `Categoria` (`CategoriaPolicy`) | Tudo | `viewAny`, `view` | `viewAny`, `view` | `viewAny`, `view` | `viewAny`, `view` | `viewAny`, `view` |
| `EventoCategoria` (`EventoCategoriaPolicy`) | Tudo | `view` (ed.) | `view`, `update` (ed.) | `view` (ed.) | `view` (ed.) | `view` (ed. da deleg.) |
| `DelegacaoCategoria` (`DelegacaoCategoriaPolicy`) | Tudo | `view`, `ratificar` (ed.) | `view` (ed.) | `view` (ed.) | `view` (ed.) | `view` (própria deleg.); `create`/`delete` (se não ratif.) |
| `Competidor` (`CompetidorPolicy`) | Tudo | `view` (ed.) | `view`, `update` (ed.) | `view` (ed.) | `view` (ed.) | `view` (própria deleg.); `create`/`update`/`delete` (se não ratif.) |
| `PessoaCompetidor` (`PessoaCompetidorPolicy`) | Tudo | `view` (ed.) | `view` (ed.) | `view` (ed.) | `view` (ed.) | `view` (própria deleg.); `create`/`update`/`delete` (se não ratif.) |
| `FaseCompeticao` (`FaseCompeticaoPolicy`) | Tudo | `view` (ed.) | Gerir (ed.) | `view`, `create`, `update` (ed.) | `view` (ed.) | `view` (ed. da deleg.) |
| `Grupo` (`GrupoPolicy`) | Tudo | `view` (ed.) | Gerir (ed.) | `view`, `create`, `update` (ed.) | `view` (ed.) | `view` (ed. da deleg.) |
| `GrupoCompetidor` (`GrupoCompetidorPolicy`) | Tudo | `view` (ed.) | Gerir (ed.) | `view`, `create`, `update` (ed.) | `view` (ed.) | `view` (ed. da deleg.) |
| `Confronto` (`ConfrontoPolicy`) | Tudo | `view` (ed.) | Gerir + `lancarPlacar` + `homologar` (ed.) | `view`, `create`, `update` (ed.) | `view`, `lancarPlacar` (ed.) | `view` (ed. da deleg.) |
| `ConfrontoCompetidor` (`ConfrontoCompetidorPolicy`) | Tudo | `view` (ed.) | Gerir (ed.) | `view`, `update` (ed.) | `view`, `update` (ed.) | `view` (ed. da deleg.) |
| `Ocorrencia` (`OcorrenciaPolicy`) | Tudo + `julgar` | `view`, `create` (ed.) | `view`, `create` (ed.) + `julgar` *(somente se `DISCIPLINAR` ou `COORDENACAO_GERAL`)* | `view`, `create` (ed.) | `view`, `create` (ed.) | `view` (própria deleg.), `create` (protesto na ed.) |
| `User` (`UserPolicy`) | Tudo | Negado | Negado | Negado | Negado | Negado |

*Nota sobre `Documento` vinculado apenas a `pessoa_id`*: `DocumentoPolicy` resolve a edição/delegação a partir de `documento->delegacao_id`, `documento->pessoaDelegacao->delegacao_id` ou das delegações ativas de `documento->pessoa_id`, aplicando rigorosamente o isolamento entre campi e edições.

---

## 4. Estruturas de Sessão, Painel e Navegação

### 4.1 Chaves de Sessão Operacional
- `jifms.evento_ativo_id` (`?int`): ID do `Evento` selecionado no cabeçalho pelo operador.
- Flash de notificação toast: `toast` (`array{tipo: 'sucesso'|'aviso'|'erro', mensagem: string}`).

### 4.2 Indicadores da Central de Operações (`PainelResumoService`)

Retorna exatamente **4 cartões KPI** reais (zero dados sintéticos) adaptados ao escopo:
- **Visão de Gestão / Comissão / Secretaria / Mesário** (com edição ativa):
  1. `Delegações inscritas` (`delegacoes` da edição) + subtítulo com total de `ratificadas`.
  2. `Categorias habilitadas` (`eventos_categorias` da edição) + subtítulo com modalidades ativas.
  3. `Documentos pendentes` (`documentos` da edição com `status_validacao = ENVIADO` — para Mesário, substituído por `Confrontos agendados/em andamento`).
  4. `Confrontos registrados` (`confrontos` da edição) + subtítulo com `ocorrências` em aberto.
- **Visão Isolada do Chefe de Delegação** (restrita à sua delegação na edição ativa):
  1. `Participantes da delegação` (`pessoas_delegacoes` da própria delegação) + subtítulo com limite (`X / 30` ou `Ilimitado — sede`).
  2. `Documentos pendentes` (`documentos` enviados/rejeitados da própria delegação).
  3. `Categorias inscritas` (`delegacoes_categorias` da própria delegação).
  4. `Situação da delegação` (`Ratificada` ou `Em preparação` com data ou status).

### 4.3 Registro Central de Navegação (`App\Support\NavegacaoAdministrativa`)

Cada item possui: `id`, `grupo` (`Operação`, `Cadastros`, `Gestão`), `label` (`pt-BR`), `route`, `icon`, `disponivel` (`bool`), `podeVisualizar(User $user, ?Evento $evento): bool`.
- Na Fase 2, apenas `painel` (`Central de Operações`, rota `admin.painel`, grupo `Operação`) possui `disponivel: true`.
- Os itens das Fases 3–6 (`campi`, `eventos`, `modalidades`, `comissoes`, `delegacoes`, `documentos`, `chaves`, `confrontos`, `ocorrencias`, `usuarios`) permanecem registrados com `disponivel: false` e regras reais de `podeVisualizar` testáveis via Pest.
