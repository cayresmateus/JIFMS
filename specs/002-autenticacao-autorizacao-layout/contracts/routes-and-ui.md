# Contracts: Rotas Web e Componentes UI (Fase 2)

**Feature**: `002-autenticacao-autorizacao-layout` | **Date**: 2026-12-16

---

## 1. Contratos de Rotas Web (`routes/web.php`)

| Método | URI | Nome da Rota | Middleware | Comportamento Esperado |
|---|---|---|---|---|
| `GET` | `/` | `home` | `web` | Redireciona para `route('admin.painel')` se autenticado; redireciona para `route('login')` se visitante. |
| `GET` | `/entrar` | `login` | `web`, `guest` | Renderiza tela institucional de acesso (`auth.login`); redireciona para `route('admin.painel')` se já autenticado. |
| `POST` | `/entrar` | `login.store` | `web`, `guest` | Valida credenciais (`LoginRequest`), aplica rate limit (`5/min` por e-mail+IP), exige `ativo === true`, regenera sessão e redireciona para `intended(route('admin.painel'))`. Em falha retorna `302` com erro em `email` e `old('email')` preservado. |
| `POST` | `/sair` | `logout` | `web`, `auth` | Executa `Auth::logout()`, invalida sessão, regenera token CSRF e redireciona para `route('login')` com toast informativo. |
| `GET` | `/admin` | `admin.painel` | `web`, `auth`, `ativo` | Renderiza Central de Operações (`admin.painel`) dentro de `<x-layouts.admin>` com a edição ativa resolvida e os 4 KPIs reais filtrados por perfil/escopo. |
| `POST` | `/admin/edicao-ativa` | `admin.edicao-ativa.update` | `web`, `auth`, `ativo` | Valida `evento_id` (`exists:eventos,id`), verifica autorização via `Gate::authorize('view', $evento)`, salva `jifms.evento_ativo_id` na sessão e redireciona `back()` (ou `route('admin.painel')`) com toast de confirmação. Retorna `403` com página institucional se não autorizado. |

### Middleware Customizado
- Alias `ativo` → `App\Http\Middleware\EnsureUserIsActive`:
  - Se `$request->user() !== null && ! $request->user()->ativo`: faz logout, invalida sessão, regenera token CSRF e redireciona para `route('login')` com erro em `email` indicando conta desativada/sem acesso.

### Página de Erro `403` (`resources/views/errors/403.blade.php`)
- Retorna status HTTP `403` com layout institucional claro (`DESIGN.md`), título em `pt-BR` ("Acesso restrito"), mensagem amigável (sem stack trace ou detalhes técnicos) e botão primário "Voltar à Central de Operações" (`route('admin.painel')`).

---

## 2. Contratos dos Componentes Blade (`resources/views/components/`)

### Layouts
- `<x-layouts.guest :title="...">`: Casca limpa centralizada sobre `#f8fafc` (`canvas`) para tela de acesso, com skip link, monograma provisório `IF`, fontes `Inter` e Vite (`@vite(['resources/css/app.css', 'resources/js/app.js'])`).
- `<x-layouts.admin :title="..." :edicaoAtiva="$edicaoAtiva" :edicoesAcessiveis="$edicoesAcessiveis">`:
  - Skip link "Pular para o conteúdo principal" → `<main id="conteudo-principal" tabindex="-1">`.
  - Desktop (`lg:`): sidebar fixa `248px` (`#ffffff`, borda direita `1px solid #e2e8f0`) com marca `IF` / `JIFMS Admin`, navegação filtrada por `NavegacaoAdministrativa` (`aria-current="page"` no ativo) e bloco do operador (nome, `perfil->label()`, contexto resumido e `<form method="POST" action="{{ route('logout') }}">`).
  - Mobile/Tablet (`< lg`): topbar fixa `56px` (`h-14`) com botão `aria-controls="jifms-mobile-drawer" aria-expanded="false"` abrindo `<dialog id="jifms-mobile-drawer" class="jifms-drawer" closedby="any" aria-label="Menu de navegação">`.
  - Cabeçalho operacional: `<h1>`, seletor `<form method="POST" action="{{ route('admin.edicao-ativa.update') }}">` (ou indicador "Sem edição vinculada") e slot opcional `actions`.
  - Região global de notificações `<x-ui.toast />` (`aria-live="polite"`).

### Componentes UI Reutilizáveis (`resources/views/components/ui/`)
| Componente | Props Principais | Contrato Visual (`DESIGN.md`) |
|---|---|---|
| `<x-ui.button>` | `variant` (`primary`, `secondary`, `compact`, `ghost`), `type`, `href`, `icon` | Verde IFMS `#1e7e34` apenas em `primary`/`compact`; `8px` raio; hover `#166534`; foco global `:focus-visible`. |
| `<x-ui.card>` | `title`, `subtitle`, `padding` (bool) | Superfície `#ffffff`, borda `1px solid #e2e8f0`, raio `12px`, `shadow-xs`. |
| `<x-ui.kpi-card>` | `label`, `value`, `meta`, `tone` (`default`, `live`, `warning`, `danger`), `active` (bool) | Número em `24px` bold `.tabular-nums`; borda `#1e7e34` quando ativo. |
| `<x-ui.badge>` | `variant` (`live`, `wait`, `wo`, `approved`, `neutral`, `scheduled`) | Usa `.jifms-badge` + `.jifms-badge-{variant}`; inclui `.jifms-live-dot` em `live`; sempre exige rótulo textual no slot. |
| `<x-ui.input>` | `name`, `label`, `type`, `value`, `autocomplete`, `required`, `hint` | `<label for>` associado, `spellcheck="false"` em `email`, borda `#cbd5e1`, erro de validação `@error($name)` em `#991b1b` com `aria-invalid`/`aria-describedby`. |
| `<x-ui.select>` | `name`, `label`, `options`, `selected`, `required`, `placeholder` | Mesmo contrato de rótulo, foco e erro de `<x-ui.input>`. |
| `<x-ui.table>` | `caption`, `responsive` (bool) | Envolve `.jifms-table-wrapper` (`tabindex="0" role="region"`) + `.jifms-table` (+ `.jifms-responsive-table` para `@container (width < 580px)`). |
| `<x-ui.empty-state>` | `title`, `description`, `icon` + slot `actions` | Painel centralizado claro com mensagem objetiva em `pt-BR` e ação opcional. |
| `<x-ui.dialog>` | `id`, `title`, `description` + slot `footer` | `<dialog class="jifms-dialog" closedby="any" aria-labelledby="...">` com botão fechar (`autofocus`), cabeçalho, corpo e rodapé sobre `#f8fafc`. |
| `<x-ui.toast>` | lê `session('toast')` ou props `tipo`/`mensagem` | `aria-live="polite"`, fixo canto inferior direito (`bottom-4 right-4 z-40`), `#0f172a`/`#ffffff`, auto-dismiss `3200ms`. |
| `<x-ui.icon>` | `name`, `class`, `strokeWidth` | SVG inline `viewBox="0 0 24 24"`, `fill="none"`, `stroke="currentColor"`, `aria-hidden="true"`. |
