# Research & Technical Decisions: Autenticação, Autorização por Contexto e Layout Base

**Feature**: `002-autenticacao-autorizacao-layout` | **Date**: 2026-12-16

Este documento consolida todas as decisões técnicas da Fase 2, alinhadas à Constituição `v1.0.0`, ao `DESIGN.md`, às clarificações registradas em `spec.md` e às boas práticas do **Modern Web Guidance**.

---

## 1. Autenticação Nativa com Sessões e Rate Limiting (`FR-001`–`FR-005`)

- **Decision**: Implementar autenticação diretamente com os recursos nativos do Laravel 13 (`Auth::attempt`, `session()->regenerate()`, `session()->invalidate()`, `session()->regenerateToken()`, `RateLimiter`) via `LoginRequest` (FormRequest) e `AuthenticatedSessionController`, sem adicionar pacotes externos (Breeze, Fortify ou Jetstream).
- **Rationale**:
  - A Constituição proíbe adicionar dependências externas sem necessidade real; a Fase 2 exige apenas login por e-mail/senha, "manter conectado" (`remember`), logout e bloqueio por inatividade — tudo nativo no Laravel 13.
  - Rate limit exato conforme clarificação (`FR-004`): chave `Str::transliterate(Str::lower($email)).'|'.$request->ip()`, máximo **5 tentativas falhas por minuto** com decaimento de **60 segundos**, exibindo mensagem em `pt-BR` com segundos restantes.
  - Credenciais inválidas e conta inativa (`ativo = false`) retornam exatamente a mesma mensagem genérica em `pt-BR` ("Credenciais inválidas ou conta sem permissão de acesso."), evitando enumeração de e-mails ou exposição de status.
- **Middleware de conta ativa (`EnsureUserIsActive`)**:
  - Aplicado em todas as rotas autenticadas (`/admin/*`). Se `$request->user()` estiver com `ativo === false`, executa `Auth::logout()`, invalida e regenera o token de sessão e redireciona para `route('login')` com mensagem de aviso institucional.
- **Alternatives considered**:
  - *Instalar `laravel/fortify` ou `laravel/breeze`*: Rejeitado por introduzir scaffolding genérico em inglês e fluxos fora de escopo (autocadastro/reset de senha), exigindo limpeza extra e adicionando dependência externa.

---

## 2. Arquitetura de Autorização Contextual com Laravel 13 Policies (`FR-006`–`FR-012`)

- **Decision**: Centralizar consultas de vínculo contextual em um serviço coeso `App\Support\ContextoAutorizacao` (memoizado por requisição para evitar consultas repetidas no PostgreSQL) e implementar Policies nativas do Laravel 13 vinculadas aos Models via atributo `#[UsePolicy(...)]` (verificado em `Illuminate\Database\Eloquent\Attributes\UsePolicy`), somadas a `Gate::before` exclusivo para `Administrador` ativo.
- **Rationale**:
  - Conforme a clarificação `Q1 = Opção C`, **todos os 5 perfis não-administradores** exigem vínculo explícito na edição:
    - `ChefeDelegacao`: exige registro em `pessoas_delegacoes` com `pessoa_id = $user->pessoa_id`, `tipo_participacao = CHEFE_DELEGACAO` e `status_inscricao NOT IN (EXCLUIDA, SUBSTITUIDA)` para aquela delegação/edição.
    - `Secretaria`, `ChefeComissao`, `AuxiliarComissao` e `Mesario`: exigem registro em `comissao_organizadora` com `pessoa_id = $user->pessoa_id` e `evento_id = $eventoId`.
    - Julgamento de ocorrências (`julgar` em `OcorrenciaPolicy`): exige `Administrador` ou vínculo em `comissao_organizadora` naquela edição com `comissao IN (DISCIPLINAR, COORDENACAO_GERAL)`.
  - Conforme a clarificação `Q2 = Opção A`, após `delegacao.ratificada_em !== null`, o `ChefeDelegacao` mantém `view` / `viewAny` sobre sua delegação e recursos filhos, mas todas as abilities de escrita (`create`, `update`, `delete`) retornam `false`, mantendo ajustes excepcionais apenas para `Administrador` e `Secretaria` vinculada à edição.
  - `Gate::before` retorna `true` apenas quando `$user->ativo && $user->perfil === PerfilUsuario::Administrador`; retorna `false` imediatamente se `! $user->ativo` (garantindo que conta desativada nunca passe em checks de Policy mesmo fora do middleware HTTP).
- **Página de acesso negado (`403`)**:
  - Criar `resources/views/errors/403.blade.php` usando o visual institucional do `DESIGN.md` em `pt-BR`, exibindo explicação clara da restrição e botão primário para retornar à Central de Operações (`route('admin.painel')`).
- **Alternatives considered**:
  - *`spatie/laravel-permission`*: Desnecessário e inadequado para regras dependentes de contexto relacional (`evento_id`, `delegacao_id`, `ratificada_em`, `comissao`), além de violar a restrição de dependências mínimas.

---

## 3. Resolução de Edição Ativa na Sessão (`FR-015`, `FR-016`)

- **Decision**: Criar `App\Support\EdicaoAtivaService` responsável por listar as edições acessíveis ao operador (`eventosAcessiveis(User $user)`), resolver o `Evento` ativo atual na sessão (`jifms.evento_ativo_id`) com fallback automático para a edição acessível mais recente, e validar/gravar trocas de edição (`POST /admin/edicao-ativa`).
- **Rationale**:
  - Conforme a clarificação `Q4 = Opção A`, não-administradores veem no seletor apenas edições às quais possuem vínculo ativo (`comissao_organizadora` ou `pessoas_delegacoes` como `CHEFE_DELEGACAO`).
  - Se o usuário tentar enviar um `evento_id` fora de suas edições acessíveis via `POST /admin/edicao-ativa`, o controller nega com `403` (autorização via `EventoPolicy::view`).
  - Se não houver nenhuma edição acessível (ou banco sem edições), o serviço retorna `null` e a interface renderiza o estado informativo **"Sem edição vinculada"** (ou **"Nenhuma edição cadastrada"** para o Administrador) sem erro.
- **Alternatives considered**:
  - *Passar `evento_id` na URL de todas as rotas*: Polui URLs e dificulta persistência natural ao trocar de módulo; manter na sessão com fallback seguro simplifica todas as Fases 2–6.

---

## 4. Registro Central de Navegação (`FR-014`, `SC-004`)

- **Decision**: Criar `App\Support\NavegacaoAdministrativa` contendo a definição estruturada dos grupos e itens do menu lateral (conforme `DESIGN.md`), cada um com metadados (`id`, `grupo`, `label`, `route`, `icon`, `disponivel`, `autorizacao`).
- **Rationale**:
  - Conforme a clarificação `Q3 = Opção A`, na Fase 2 apenas `Central de Operações` (`admin.painel`) possui `disponivel: true` e aparece renderizada na barra lateral (desktop e gaveta móvel). Os itens das Fases 3–6 ficam declarados com suas respectivas regras de autorização (`Gate`/`Policy`) e `disponivel: false`, prontos para ativação em 1 linha nas fases seguintes e cobertos por testes unitários/feature garantindo filtragem correta por perfil.
- **Alternatives considered**:
  - *Hardcodar links diretamente no Blade da sidebar*: Duplicaria marcação entre sidebar desktop e drawer móvel e dificultaria testes automatizados de visibilidade por perfil.

---

## 5. Reaproveitamento Integral do `resources/css/app.css` e Padrões Modern Web Guidance (`FR-013`, `FR-017`)

- **Decision**: Construir os componentes Blade em `resources/views/components/ui/` e layouts em `resources/views/components/layouts/` reaproveitando **100%** dos tokens `@theme`, fontes `Inter` locais (`public/fonts/`), `.jifms-badge*`, `.jifms-table*`, `dialog.jifms-dialog`, `dialog.jifms-drawer` e `.jifms-stat-btn` já existentes em `resources/css/app.css`, adicionando JavaScript vanilla enxuto em `resources/js/app.js` sem adicionar frameworks JS extras.
- **Rationale**:
  - `resources/css/app.css` já implementa fielmente o `DESIGN.md` (351 linhas já prontas no repositório!).
  - Seguindo o **Modern Web Guidance**:
    - **Formulário de Login (`autofill-sign-in-form`)**: `<form>` nativo com `<input type="email" autocomplete="username" spellcheck="false" enterkeyhint="next" required>` e `<input type="password" autocomplete="current-password" enterkeyhint="done" required>`, botão acessível **Mostrar senha** (`aria-pressed`) e permissão total de colagem de senha.
    - **Diálogos e Gaveta Móvel (`light-dismiss-a-dialog`)**: `<dialog class="jifms-drawer" closedby="any" aria-label="Menu de navegação">` e `<dialog class="jifms-dialog" closedby="any" aria-labelledby="...">` abertos exclusivamente com `showModal()`, botão de fechar com `autofocus`, sincronização de `aria-expanded` no botão gatilho e fallback JS obrigatório para navegadores sem suporte a `closedBy` (Safari) verificando `event.target === dialog` + `getBoundingClientRect()`.
    - **Skip Link e Foco**: Link inicial "Pular para o conteúdo principal" (`sr-only focus:not-sr-only`) apontando para `<main id="conteudo-principal" tabindex="-1">`, preservando `:focus-visible` global verde IFMS (`#1e7e34`).
    - **Iconografia**: Componente `<x-ui.icon>` 100% SVG inline (`viewBox="0 0 24 24"`, `stroke-width="1.75"` / `"2"`, `aria-hidden="true"`), zero emojis ou pacotes externos de ícones.
- **Alternatives considered**:
  - *Adicionar Alpine.js ou Livewire na Fase 2*: Desnecessário para login, troca de edição via `<form>`, gaveta `<dialog>` e toast; mantém o bundle JS minúsculo (< 3 KB) e zero novas dependências NPM.
