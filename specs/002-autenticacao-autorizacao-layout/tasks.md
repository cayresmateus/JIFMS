---

description: "Lista de tarefas ordenada por dependência para a implementação da Fase 2 (Autenticação, Autorização Contextual e Layout Base Administrativo) do Sistema JIFMS 2026"
---

# Tasks: Autenticação, Autorização por Contexto e Layout Base Administrativo

**Input**: Design documents from `specs/002-autenticacao-autorizacao-layout/`

**Prerequisites**: `plan.md` (required), `spec.md` (required for user stories), `research.md`, `data-model.md`, `contracts/routes-and-ui.md`, `quickstart.md`

**Tests**: Incluídos explicitamente por User Story conforme exigido pela Constituição (Princípio V e Portões de Qualidade) e pelos critérios `SC-001`–`SC-005` de `spec.md`.

**Organization**: Tarefas agrupadas por fase e User Story (`US1`–`US5`) em ordem de prioridade (`P1` → `P2`), permitindo validação incremental ponta a ponta no PostgreSQL 16 (`jifms_testing`).

## Format: `[ID] [P?] [Story] Description`

- **[P]**: Pode executar em paralelo (arquivos distintos, sem dependência de tarefa incompleta)
- **[Story]**: User Story correspondente (`US1`–`US5`)
- Todas as regras de permissão, sessões e componentes referenciam `specs/002-autenticacao-autorizacao-layout/data-model.md` e `specs/002-autenticacao-autorizacao-layout/contracts/routes-and-ui.md`.

## Path Conventions

- Aplicação monolítica Laravel 13 na raiz: `app/Http/`, `app/Policies/`, `app/Support/`, `app/Providers/`, `bootstrap/`, `routes/`, `resources/js/`, `resources/views/`, `tests/Feature/`.

---

## Phase 1: Setup (Shared Infrastructure)

**Purpose**: Configurar middleware de conta ativa, redirecionamento de visitantes e `Gate::before` global.

- [X] T001 Criar middleware `EnsureUserIsActive` (encerrando sessão imediatamente quando `User.ativo` for falso) em `app/Http/Middleware/EnsureUserIsActive.php` conforme `specs/002-autenticacao-autorizacao-layout/contracts/routes-and-ui.md`
- [X] T002 Registrar alias de middleware `ativo` e `redirectGuestsTo('/entrar')` em `bootstrap/app.php` conforme `specs/002-autenticacao-autorizacao-layout/contracts/routes-and-ui.md`
- [X] T003 Registrar singleton `ContextoAutorizacao` e `Gate::before` (bloqueando `User.ativo = false` e liberando `PerfilUsuario::Administrador` ativo) em `app/Providers/AppServiceProvider.php` conforme `specs/002-autenticacao-autorizacao-layout/data-model.md`

---

## Phase 2: Foundational (Blocking Prerequisites)

**Purpose**: Construir serviços centrais de contexto de autorização/edição ativa, script progressivo `app.js` e componente base de ícones SVG.

**⚠️ CRITICAL**: Nenhuma User Story deve iniciar antes da conclusão desta fase.

- [X] T004 [P] Criar serviço `ContextoAutorizacao` com memoização por requisição (`integraComissaoNoEvento`, `isChefeDaDelegacao`, `podeEditarDelegacaoComoChefe`, `eventosAcessiveisIds`, `delegacaoAtivaComoChefe`, `resumoContexto`) em `app/Support/ContextoAutorizacao.php` conforme `specs/002-autenticacao-autorizacao-layout/data-model.md` (`User.pessoa_id`, `User.perfil`, `User.ativo`, `Delegacao.ratificada_em`)
- [X] T005 [P] Criar serviço `EdicaoAtivaService` (`eventosAcessiveis`, `resolverEdicaoAtiva`, `definirEdicaoAtiva` usando chave de sessão `jifms.evento_ativo_id`) em `app/Support/EdicaoAtivaService.php` conforme `specs/002-autenticacao-autorizacao-layout/data-model.md`
- [X] T006 [P] Implementar utilitários progressivos em vanilla JS (toggle mostrar/ocultar senha, abertura/fechamento de `<dialog>` e gaveta móvel com sincronização de `aria-expanded` e fallback para navegadores sem `closedBy`, e auto-dismiss de toast) em `resources/js/app.js` conforme `specs/002-autenticacao-autorizacao-layout/research.md`
- [X] T007 [P] Criar componente SVG inline `<x-ui.icon>` (`viewBox="0 0 24 24"`, `aria-hidden="true"`) em `resources/views/components/ui/icon.blade.php` conforme `specs/002-autenticacao-autorizacao-layout/contracts/routes-and-ui.md`

**Checkpoint**: Infraestrutura de contexto, sessão, ícones e JS progressivo pronta.

---

## Phase 3: User Story 1 - Acesso Seguro à Central de Operações (Priority: P1) 🎯 MVP

**Goal**: Entregar tela institucional de login (`/entrar`), autenticação com rate limit `5/min`, bloqueio de conta inativa, redirecionamento `intended` e logout (`/sair`).

**Independent Test**: Executar `php artisan test --compact tests/Feature/Auth/AutenticacaoTest.php` verificando redirecionamento de visitante, login válido, erro genérico para senha incorreta/conta inativa, encerramento de sessão quando a conta é desativada em tempo real, bloqueio após 5 tentativas falhas/minuto e logout.

### Implementation for User Story 1

- [X] T008 [P] [US1] Criar `LoginRequest` com validação em `pt-BR`, `RateLimiter` (5 tentativas/minuto por e-mail+IP) e verificação de `User.ativo` em `app/Http/Requests/Auth/LoginRequest.php` conforme `specs/002-autenticacao-autorizacao-layout/contracts/routes-and-ui.md`
- [X] T009 [P] [US1] Criar componente `<x-ui.button>` (`primary`, `secondary`, `compact`, `ghost`) em `resources/views/components/ui/button.blade.php` conforme `specs/002-autenticacao-autorizacao-layout/contracts/routes-and-ui.md`
- [X] T010 [P] [US1] Criar componente `<x-ui.input>` (rótulo associado, `spellcheck="false"` em `email`, erro `@error` em `pt-BR`, `aria-invalid`/`aria-describedby` e toggle opcional de senha) em `resources/views/components/ui/input.blade.php` conforme `specs/002-autenticacao-autorizacao-layout/contracts/routes-and-ui.md`
- [X] T011 [P] [US1] Criar componente `<x-ui.toast>` (`aria-live="polite"`, leitura de `session('toast')`) em `resources/views/components/ui/toast.blade.php` conforme `specs/002-autenticacao-autorizacao-layout/contracts/routes-and-ui.md`
- [X] T012 [US1] Criar layout `<x-layouts.guest>` (casca clara `#f8fafc`, skip link, monograma provisório `IF`, fontes `Inter` e Vite) em `resources/views/components/layouts/guest.blade.php` conforme `specs/002-autenticacao-autorizacao-layout/contracts/routes-and-ui.md`
- [X] T013 [US1] Criar view de acesso institucional `resources/views/auth/login.blade.php` (`autocomplete="username"`, `autocomplete="current-password"`, `enterkeyhint`, botão "Entrar" e orientação de contato institucional) conforme `specs/002-autenticacao-autorizacao-layout/research.md`
- [X] T014 [US1] Criar `AuthenticatedSessionController` (`create`, `store`, `destroy`) em `app/Http/Controllers/Auth/AuthenticatedSessionController.php` e registrar rotas `/`, `/entrar` e `/sair` em `routes/web.php` conforme `specs/002-autenticacao-autorizacao-layout/contracts/routes-and-ui.md`

### Tests for User Story 1

- [X] T015 [US1] Criar testes Feature de autenticação (visitante redirecionado, `intended`, login ativo, falha genérica, conta inativa na entrada e durante sessão ativa, rate limit 5/min e logout) em `tests/Feature/Auth/AutenticacaoTest.php`

**Checkpoint**: User Story 1 (MVP) operacional e validada no PostgreSQL `jifms_testing`.

---

## Phase 4: User Story 2 - Autorização por Papel Operacional e Contexto (Priority: P1)

**Goal**: Implementar todas as 20 Policies vinculadas via `#[UsePolicy]` cobrindo os 6 perfis × 19 Models, com vínculo explícito por edição para todos os perfis não-administradores, isolamento entre campi, congelamento pós-ratificação do `ChefeDelegacao`, julgamento restrito de ocorrências e página institucional `403`.

**Independent Test**: Executar `php artisan test --compact tests/Feature/Autorizacao/` validando todas as permissões positivas e negativas da matriz de `data-model.md`.

### Implementation for User Story 2

- [X] T016 [P] [US2] Criar `CampusPolicy` em `app/Policies/CampusPolicy.php` conforme matriz de `specs/002-autenticacao-autorizacao-layout/data-model.md`
- [X] T017 [P] [US2] Criar `EventoPolicy` em `app/Policies/EventoPolicy.php` conforme matriz de `specs/002-autenticacao-autorizacao-layout/data-model.md`
- [X] T018 [P] [US2] Criar `PessoaPolicy` em `app/Policies/PessoaPolicy.php` conforme matriz de `specs/002-autenticacao-autorizacao-layout/data-model.md`
- [X] T019 [P] [US2] Criar `ComissaoOrganizadoraPolicy` em `app/Policies/ComissaoOrganizadoraPolicy.php` conforme matriz de `specs/002-autenticacao-autorizacao-layout/data-model.md`
- [X] T020 [P] [US2] Criar `DelegacaoPolicy` (incluindo ability `ratificar`) em `app/Policies/DelegacaoPolicy.php` conforme matriz de `specs/002-autenticacao-autorizacao-layout/data-model.md` (`Delegacao.ratificada_em`)
- [X] T021 [P] [US2] Criar `PessoaDelegacaoPolicy` (incluindo abilities `ratificar` e `liberarCracha` e bloqueio pós-ratificação) em `app/Policies/PessoaDelegacaoPolicy.php` conforme matriz de `specs/002-autenticacao-autorizacao-layout/data-model.md`
- [X] T022 [P] [US2] Criar `DocumentoPolicy` (incluindo abilities `aprovar` e `rejeitar`, resolução de contexto por delegação/participante/pessoa e bloqueio pós-ratificação) em `app/Policies/DocumentoPolicy.php` conforme matriz de `specs/002-autenticacao-autorizacao-layout/data-model.md`
- [X] T023 [P] [US2] Criar `ModalidadePolicy` em `app/Policies/ModalidadePolicy.php` conforme matriz de `specs/002-autenticacao-autorizacao-layout/data-model.md`
- [X] T024 [P] [US2] Criar `CategoriaPolicy` em `app/Policies/CategoriaPolicy.php` conforme matriz de `specs/002-autenticacao-autorizacao-layout/data-model.md`
- [X] T025 [P] [US2] Criar `EventoCategoriaPolicy` em `app/Policies/EventoCategoriaPolicy.php` conforme matriz de `specs/002-autenticacao-autorizacao-layout/data-model.md`
- [X] T026 [P] [US2] Criar `DelegacaoCategoriaPolicy` (incluindo ability `ratificar` e bloqueio pós-ratificação) em `app/Policies/DelegacaoCategoriaPolicy.php` conforme matriz de `specs/002-autenticacao-autorizacao-layout/data-model.md`
- [X] T027 [P] [US2] Criar `CompetidorPolicy` (com bloqueio pós-ratificação para `ChefeDelegacao`) em `app/Policies/CompetidorPolicy.php` conforme matriz de `specs/002-autenticacao-autorizacao-layout/data-model.md`
- [X] T028 [P] [US2] Criar `PessoaCompetidorPolicy` (com bloqueio pós-ratificação para `ChefeDelegacao`) em `app/Policies/PessoaCompetidorPolicy.php` conforme matriz de `specs/002-autenticacao-autorizacao-layout/data-model.md`
- [X] T029 [P] [US2] Criar `FaseCompeticaoPolicy` em `app/Policies/FaseCompeticaoPolicy.php` conforme matriz de `specs/002-autenticacao-autorizacao-layout/data-model.md`
- [X] T030 [P] [US2] Criar `GrupoPolicy` em `app/Policies/GrupoPolicy.php` conforme matriz de `specs/002-autenticacao-autorizacao-layout/data-model.md`
- [X] T031 [P] [US2] Criar `GrupoCompetidorPolicy` em `app/Policies/GrupoCompetidorPolicy.php` conforme matriz de `specs/002-autenticacao-autorizacao-layout/data-model.md`
- [X] T032 [P] [US2] Criar `ConfrontoPolicy` (incluindo abilities `lancarPlacar` e `homologar`) em `app/Policies/ConfrontoPolicy.php` conforme matriz de `specs/002-autenticacao-autorizacao-layout/data-model.md`
- [X] T033 [P] [US2] Criar `ConfrontoCompetidorPolicy` em `app/Policies/ConfrontoCompetidorPolicy.php` conforme matriz de `specs/002-autenticacao-autorizacao-layout/data-model.md`
- [X] T034 [P] [US2] Criar `OcorrenciaPolicy` (incluindo ability `julgar` restrita a `Administrador`, `DISCIPLINAR` e `COORDENACAO_GERAL`) em `app/Policies/OcorrenciaPolicy.php` conforme matriz de `specs/002-autenticacao-autorizacao-layout/data-model.md`
- [X] T035 [P] [US2] Criar `UserPolicy` em `app/Policies/UserPolicy.php` conforme matriz de `specs/002-autenticacao-autorizacao-layout/data-model.md`
- [X] T036 [US2] Vincular atributo `#[UsePolicy(...)]` em todos os 19 Models (`User`, `Campus`, `Evento`, `Pessoa`, `ComissaoOrganizadora`, `Delegacao`, `PessoaDelegacao`, `Documento`, `Modalidade`, `Categoria`, `EventoCategoria`, `DelegacaoCategoria`, `Competidor`, `PessoaCompetidor`, `FaseCompeticao`, `Grupo`, `GrupoCompetidor`, `Confronto`, `ConfrontoCompetidor`, `Ocorrencia`) em `app/Models/` (depende de T016–T035)
- [X] T037 [P] [US2] Criar página institucional de acesso restrito `403` em `pt-BR` com retorno à Central de Operações em `resources/views/errors/403.blade.php` conforme `specs/002-autenticacao-autorizacao-layout/contracts/routes-and-ui.md`

### Tests for User Story 2

- [X] T038 [P] [US2] Criar testes Feature da matriz geral de autorização contextual (6 perfis × 19 models, exigência de vínculo na edição para todos os perfis não-administradores, conta inativa, conta sem `pessoa_id` e julgamento disciplinar) em `tests/Feature/Autorizacao/AutorizacaoContextualTest.php`
- [X] T039 [P] [US2] Criar testes Feature de isolamento de delegação (Campus A vs. Campus B, edição 2025 vs. 2026, bloqueio pós-ratificação do `ChefeDelegacao`, acesso de `Secretaria` e proteção de `Documento`) em `tests/Feature/Autorizacao/AutorizacaoEscopoDelegacaoTest.php`

**Checkpoint**: Matriz completa de autorização contextual testada e aprovada no PostgreSQL.

---

## Phase 5: User Story 3 - Casca Administrativa Responsiva e Identidade Visual (Priority: P1)

**Goal**: Entregar o registro central de navegação, o layout base administrativo (`<x-layouts.admin>`) fiel ao `DESIGN.md` (sidebar 248px desktop + gaveta `<dialog class="jifms-drawer">` móvel + bloco do operador + seletor de edição) e a rota de troca de edição ativa.

**Independent Test**: Validado via `LayoutPainelEdicaoTest` (conferindo sidebar desktop/drawer móvel, navegação filtrada exibindo apenas `Central de Operações`, bloco do operador + sair, skip link e troca/bloqueio `403` do seletor de edição).

### Implementation for User Story 3

- [X] T040 [P] [US3] Criar registro central `NavegacaoAdministrativa` (com `Central de Operações` `disponivel: true` e módulos das Fases 3–6 declarados com regras de permissão e `disponivel: false`) em `app/Support/NavegacaoAdministrativa.php` conforme `specs/002-autenticacao-autorizacao-layout/data-model.md`
- [X] T041 [P] [US3] Criar componente `<x-ui.badge>` (`live` com `.jifms-live-dot`, `wait`, `wo`, `approved`, `neutral`, `scheduled`) em `resources/views/components/ui/badge.blade.php` conforme `specs/002-autenticacao-autorizacao-layout/contracts/routes-and-ui.md`
- [X] T042 [P] [US3] Criar componente `<x-ui.select>` em `resources/views/components/ui/select.blade.php` conforme `specs/002-autenticacao-autorizacao-layout/contracts/routes-and-ui.md`
- [X] T043 [US3] Criar `EdicaoAtivaController` (`POST /admin/edicao-ativa` autorizando via `EventoPolicy::view` e salvando `jifms.evento_ativo_id`) em `app/Http/Controllers/Admin/EdicaoAtivaController.php` e registrar rota `admin.edicao-ativa.update` em `routes/web.php`
- [X] T044 [US3] Criar layout base administrativo `<x-layouts.admin>` (skip link, sidebar fixa `248px` desktop, topbar `56px` + `<dialog class="jifms-drawer" closedby="any">` móvel, bloco do operador real + logout, seletor de edição / "Sem edição vinculada" e `<x-ui.toast>`) em `resources/views/components/layouts/admin.blade.php` conforme `specs/002-autenticacao-autorizacao-layout/contracts/routes-and-ui.md`

**Checkpoint**: Casca administrativa responsiva e troca segura de edição prontas.

---

## Phase 6: User Story 4 - Central de Operações Inicial e Seletor de Edição Ativa (Priority: P2)

**Goal**: Entregar a Central de Operações (`GET /admin`) alimentada exclusivamente por dados reais da edição ativa selecionada (4 KPIs tabulares + panorama institucional + visão isolada para `ChefeDelegacao` + estados vazios informativos).

**Independent Test**: Validado em `LayoutPainelEdicaoTest` confirmando 4 KPIs reais com carga do JIFMS 2026 (`0` delegações, `22` categorias, `0` documentos, `0` confrontos), visão isolada do Chefe de Delegação, troca entre duas edições e estado vazio sem edição vinculada.

### Implementation for User Story 4

- [X] T045 [P] [US4] Criar componente `<x-ui.card>` em `resources/views/components/ui/card.blade.php` conforme `specs/002-autenticacao-autorizacao-layout/contracts/routes-and-ui.md`
- [X] T046 [P] [US4] Criar componente `<x-ui.kpi-card>` (número tabular `.tabular-nums`, `.jifms-stat-btn`, tons semânticos) em `resources/views/components/ui/kpi-card.blade.php` conforme `specs/002-autenticacao-autorizacao-layout/contracts/routes-and-ui.md`
- [X] T047 [P] [US4] Criar componente `<x-ui.empty-state>` em `resources/views/components/ui/empty-state.blade.php` conforme `specs/002-autenticacao-autorizacao-layout/contracts/routes-and-ui.md`
- [X] T048 [US4] Criar serviço `PainelResumoService` calculando os 4 KPIs reais da edição (visão geral vs. visão isolada do `ChefeDelegacao` e visão focada em quadra do `Mesario`) em `app/Support/PainelResumoService.php` conforme `specs/002-autenticacao-autorizacao-layout/data-model.md`
- [X] T049 [US4] Criar `PainelController` (`GET /admin`) em `app/Http/Controllers/Admin/PainelController.php` e registrar rota `admin.painel` com middleware `['auth', 'ativo']` em `routes/web.php`
- [X] T050 [US4] Criar view `resources/views/admin/painel.blade.php` com faixa de 4 `<x-ui.kpi-card>`, panorama da edição ativa (campus sede, janelas oficiais, situação de vínculo) e estados vazios reais usando `<x-layouts.admin>`

**Checkpoint**: Central de Operações funcional com dados reais da edição ativa.

---

## Phase 7: User Story 5 - Catálogo Base de Componentes de Interface Reutilizáveis (Priority: P2)

**Goal**: Completar o catálogo base de componentes reutilizáveis (`<x-ui.table>` e `<x-ui.dialog>`) e validar toda a casca administrativa, Central de Operações, navegação, seletor de edição e componentes UI com testes automatizados Pest.

**Independent Test**: Executar `php artisan test --compact tests/Feature/Admin/LayoutPainelEdicaoTest.php` cobrindo casca admin, navegação por perfil, troca de edição, KPIs reais e renderização de todos os componentes UI.

### Implementation for User Story 5

- [X] T051 [P] [US5] Criar componente `<x-ui.table>` (`.jifms-table-wrapper`, `tabindex="0" role="region"`, `.jifms-table`, suporte opcional a `.jifms-responsive-table`) em `resources/views/components/ui/table.blade.php` conforme `specs/002-autenticacao-autorizacao-layout/contracts/routes-and-ui.md`
- [X] T052 [P] [US5] Criar componente `<x-ui.dialog>` (`<dialog class="jifms-dialog" closedby="any">`, `aria-labelledby`, cabeçalho, corpo, rodapé `#f8fafc` e botão fechar com `autofocus`) em `resources/views/components/ui/dialog.blade.php` conforme `specs/002-autenticacao-autorizacao-layout/contracts/routes-and-ui.md`

### Tests for User Story 3, User Story 4 & User Story 5

- [X] T053 [US5] Criar testes Feature abrangendo casca administrativa (`US3`), registro central `NavegacaoAdministrativa` por perfil (`US3`), seletor de edição ativa + fallback + `403` em edição sem vínculo (`US4`), 4 KPIs reais incluindo isolamento do `ChefeDelegacao` (`US4`) e renderização dos componentes UI reutilizáveis (`US5`) em `tests/Feature/Admin/LayoutPainelEdicaoTest.php`

**Checkpoint**: Todas as 5 User Stories (`US1`–`US5`) implementadas e validadas.

---

## Phase 8: Polish & Cross-Cutting Concerns

**Purpose**: Compilar assets Vite/Tailwind v4, executar toda a suíte Pest (Fase 1 + Fase 2) no PostgreSQL `jifms_testing`, formatar com Pint e validar o `quickstart.md`.

- [X] T054 Executar `npm run build` confirmando geração limpa do manifesto Vite em `public/build/` com `resources/css/app.css` e `resources/js/app.js`
- [X] T055 Executar a suíte completa `php artisan test --compact` contra `jifms_testing` confirmando 100% de aprovação das suítes da Fase 1 e da Fase 2
- [X] T056 Executar `vendor/bin/pint --dirty --format agent` confirmando zero pendências de estilo em todos os arquivos PHP criados ou modificados
- [X] T057 Validar cenários ponta a ponta descritos em `specs/002-autenticacao-autorizacao-layout/quickstart.md` (incluindo verificação de rotas com `php artisan route:list`)

---

## Dependencies & Execution Order

### Phase Dependencies

- **Phase 1 (Setup)**: Sem dependências — inicia imediatamente.
- **Phase 2 (Foundational)**: Pode rodar em paralelo/logo após Phase 1 — **BLOQUEIA** todas as User Stories.
- **Phase 3 (US1 — Autenticação)**: Depende de Phase 1 e Phase 2.
- **Phase 4 (US2 — Políticas Contextuais)**: Depende de Phase 1 (`Gate::before`) e Phase 2 (`ContextoAutorizacao`).
- **Phase 5 (US3 — Casca Administrativa)**: Depende de US1 (rotas/componentes base) e US2 (`EventoPolicy` e Policies usadas na navegação).
- **Phase 6 (US4 — Central de Operações)**: Depende de US3 (`<x-layouts.admin>` e `EdicaoAtivaService`).
- **Phase 7 (US5 — Catálogo UI + Testes Integrados)**: Depende de US3 e US4.
- **Phase 8 (Polish)**: Depende de todas as fases anteriores concluídas.

### Parallel Opportunities

- **Phase 2**: `T004`, `T005`, `T006` e `T007` totalmente paralelizáveis.
- **Phase 3 (US1)**: `T008`, `T009`, `T010` e `T011` em paralelo antes de `T012`–`T014`.
- **Phase 4 (US2)**: Todas as 20 Policies (`T016`–`T035`) + `T037` (`403.blade.php`) paralelizáveis; `T038` e `T039` em paralelo após `T036`.
- **Phase 5 (US3)**: `T040`, `T041`, `T042` em paralelo antes de `T044`.
- **Phase 6 (US4)**: `T045`, `T046`, `T047` em paralelo antes de `T050`.
- **Phase 7 (US5)**: `T051` e `T052` em paralelo antes de `T053`.

---

## Implementation Strategy

### MVP First (User Story 1)

1. Concluir Phase 1 (Setup) e Phase 2 (Foundational).
2. Concluir Phase 3 (`US1` — Autenticação `/entrar`, `/sair`, rate limit `5/min`, `EnsureUserIsActive`).
3. **PARAR e VALIDAR**: rodar `php artisan test --compact tests/Feature/Auth/AutenticacaoTest.php`.

### Incremental Delivery

1. Setup + Foundational → Infraestrutura pronta.
2. `US1` → Autenticação segura validada (`AutenticacaoTest`).
3. `US2` → 20 Policies contextuais + página `403` validadas (`AutorizacaoContextualTest`, `AutorizacaoEscopoDelegacaoTest`).
4. `US3` + `US4` + `US5` → Casca administrativa fiel ao `DESIGN.md`, Central de Operações real e catálogo de componentes UI validados (`LayoutPainelEdicaoTest`).
5. Phase 8 → `npm run build`, `php artisan test --compact` (Fase 1 + Fase 2) e `vendor/bin/pint --dirty --format agent`.
