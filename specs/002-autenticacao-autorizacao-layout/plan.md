# Implementation Plan: Autenticação, Autorização por Contexto e Layout Base Administrativo

**Branch**: `002-autenticacao-autorizacao-layout` | **Date**: 2026-12-16 | **Spec**: [spec.md](spec.md)

**Input**: Feature specification from `specs/002-autenticacao-autorizacao-layout/spec.md`

## Summary

Implementar a **Fase 2** do Sistema JIFMS 2026 sobre o domínio da Fase 1: (1) autenticação web nativa com sessões, rate limit de 5 tentativas/minuto com bloqueio de 1 minuto, logout seguro e middleware `EnsureUserIsActive` para encerrar sessões de contas desativadas; (2) camada completa de autorização contextual via `App\Support\ContextoAutorizacao` + `Gate::before` (apenas `Administrador` ativo) + 20 Policies vinculadas via `#[UsePolicy]` cobrindo todos os 19 Models, exigindo vínculo explícito por edição para todos os perfis não-administradores e congelamento pós-ratificação para `ChefeDelegacao`; (3) gestão de edição ativa na sessão (`EdicaoAtivaService`) filtrada por vínculo ativo e registro central de navegação (`NavegacaoAdministrativa`) exibindo apenas `Central de Operações` na Fase 2; e (4) casca administrativa responsiva, Central de Operações com 4 KPIs reais, página institucional `403` e catálogo de 11 componentes Blade reutilizáveis sobre os tokens já existentes em `resources/css/app.css` e JavaScript vanilla mínimo seguindo `DESIGN.md` e **Modern Web Guidance**.

## Technical Context

**Language/Version**: PHP 8.5 (`8.5.4`), Laravel Framework `13.17`, Vite `8.0`, Tailwind CSS `4.0`

**Primary Dependencies**: `laravel/framework: ^13.17`, `tailwindcss: ^4.0`, `@tailwindcss/vite: ^4.0`, `pestphp/pest: ^5.4`, `pestphp/pest-plugin-laravel: ^5.0`, `laravel/pint: ^1.27` (zero novas dependências PHP ou NPM)

**Storage**: PostgreSQL 16 (`jifms` em desenvolvimento, `jifms_testing` em testes; reaproveita 100% do schema da Feature 001 — nenhuma nova migration necessária)

**Testing**: Pest 5 (`php artisan test --compact`) executando com `RefreshDatabase` contra PostgreSQL 16 (`jifms_testing`), cobrindo fluxos HTTP de autenticação, matriz completa de autorização contextual e renderização/interações da casca administrativa e Central de Operações

**Target Platform**: Navegadores modernos desktop (`>= 1024px`) e mobile/tablet (`>= 375px`) servidos por aplicação monolítica Laravel 13

**Project Type**: Aplicação web monolítica Laravel 13 (Blade + Tailwind CSS v4 + Vanilla JS progressivo)

**Performance Goals**: Renderização da Central de Operações com no máximo 6 consultas agregadas (memoização por requisição no `ContextoAutorizacao` sem N+1); bundle JS `< 5 KB` minificado; `npm run build` em `< 5s`

**Constraints**: Zero novas dependências externas; 100% `pt-BR`; contraste texto/fundo `>= 4.5:1`; verde IFMS `< 10%` da área visível (`DESIGN.md`); `tabular-nums` em todos os contadores; suporte completo a teclado, `<dialog closedby="any">` com fallback JS e `prefers-reduced-motion`; isolamento estrito entre campi e edições (ECA/LGPD)

**Scale/Scope**: 1 FormRequest, 1 Middleware, 3 Controllers, 4 serviços/suportes de domínio/UI, 20 Policies, 2 Layouts Blade, 11 Componentes UI Blade, 3 Views (`auth.login`, `admin.painel`, `errors.403`), `resources/js/app.js`, 4 suítes de testes Feature Pest

## Constitution Check

*GATE: Must pass before Phase 0 research. Re-check after Phase 1 design.*

| Princípio / Portão | Pré-Research | Pós-Design | Evidência no Design |
|---|---|---|---|
| **I. Fidelidade ao Regulamento Geral** | PASS | PASS | Congelamento pós-ratificação do Chefe de Delegação (Art. 13), julgamento disciplinar restrito à Comissão Disciplinar/Coordenação Geral (Art. 7º/8º) e KPIs 100% reais da edição JIFMS 2026. |
| **II. Vocabulário Ubíquo em Português** | PASS | PASS | Rotas web (`/entrar`, `/sair`, `/admin`, `/admin/edicao-ativa`), serviços (`ContextoAutorizacao`, `EdicaoAtivaService`, `NavegacaoAdministrativa`, `PainelResumoService`), microcopy e mensagens de validação/erro 100% em `pt-BR`. |
| **III. Integridade Forte em PostgreSQL** | PASS | PASS | Testes de autenticação e políticas executados diretamente sobre PostgreSQL 16 (`jifms_testing`) com as FKs compostas e `CHECK`s reais da Fase 1. |
| **IV. Separação Identidade Civil e Acesso** | PASS | PASS | Políticas combinam `users.perfil` + `users.ativo` + `users.pessoa_id` com vínculos em `comissao_organizadora` e `pessoas_delegacoes`; contas sem `pessoa_id` em perfil não-administrador têm acesso contextual negado por padrão. |
| **V. Qualidade Verificável e Laravel 13** | PASS | PASS | Policies declaradas via atributo `#[UsePolicy]` do Laravel 13, tipagem estrita PHP 8.5, cobertura Pest para todos os 6 perfis e formatação com Laravel Pint. |
| **VI. Desenvolvimento Spec-First** | PASS | PASS | `spec.md` clarificado em 5 pontos críticos (`/speckit-clarify`) e validado com 16/16 no `checklists/requirements.md` antes do planejamento técnico. |
| **Restrições (Zero novas dependências / ECA / `DESIGN.md`)** | PASS | PASS | Zero novos pacotes Composer/NPM; isolamento rigoroso de documentos e delegações entre campi; reaproveitamento total dos tokens e classes de `resources/css/app.css` conforme `DESIGN.md`. |

**Resultado do Gate**: **APROVADO** (zero violações pré e pós-design).

## Project Structure

### Documentation (this feature)

```text
specs/002-autenticacao-autorizacao-layout/
├── spec.md                       # Especificação validada + 5 clarificações
├── checklists/
│   └── requirements.md           # Checklist de qualidade 16/16 aprovado
├── plan.md                       # Este arquivo (/speckit-plan)
├── research.md                   # Decisões técnicas da Fase 0
├── data-model.md                 # Matriz completa de autorização (6 × 19) e estruturas
├── contracts/
│   └── routes-and-ui.md          # Contratos de rotas web e 13 componentes Blade
├── quickstart.md                 # Guia executável de validação end-to-end
└── tasks.md                      # Próximo passo (/speckit-tasks)
```

### Source Code (repository root)

```text
bootstrap/
└── app.php                                   # Registrar alias de middleware 'ativo' e redirectGuestsTo('/entrar')

routes/
└── web.php                                   # Rotas /, /entrar, /sair, /admin, /admin/edicao-ativa

app/
├── Providers/
│   └── AppServiceProvider.php                # Gate::before (conta inativa => false; Admin ativo => true) + singleton ContextoAutorizacao
├── Http/
│   ├── Middleware/
│   │   └── EnsureUserIsActive.php            # Encerra sessão imediatamente se user->ativo === false
│   ├── Requests/
│   │   └── Auth/
│   │       └── LoginRequest.php              # Validação pt-BR, RateLimiter 5/min e verificação ativo === true
│   └── Controllers/
│       ├── Auth/
│       │   └── AuthenticatedSessionController.php
│       └── Admin/
│           ├── PainelController.php          # Central de Operações (GET /admin)
│           └── EdicaoAtivaController.php     # Troca de edição na sessão (POST /admin/edicao-ativa)
├── Support/
│   ├── ContextoAutorizacao.php               # Consultas memoizadas de vínculo por evento/comissão/delegação + resumoContexto()
│   ├── EdicaoAtivaService.php                # Resolução, fallback e listagem de edições acessíveis
│   ├── NavegacaoAdministrativa.php           # Registro central de navegação filtrada por permissão
│   └── PainelResumoService.php               # Cálculo dos 4 KPIs reais adaptados ao perfil/escopo
├── Models/                                   # Atualizados com atributo #[UsePolicy(...)] nos 19 Models
└── Policies/
    ├── CampusPolicy.php
    ├── EventoPolicy.php
    ├── PessoaPolicy.php
    ├── ComissaoOrganizadoraPolicy.php
    ├── DelegacaoPolicy.php
    ├── PessoaDelegacaoPolicy.php
    ├── DocumentoPolicy.php
    ├── ModalidadePolicy.php
    ├── CategoriaPolicy.php
    ├── EventoCategoriaPolicy.php
    ├── DelegacaoCategoriaPolicy.php
    ├── CompetidorPolicy.php
    ├── PessoaCompetidorPolicy.php
    ├── FaseCompeticaoPolicy.php
    ├── GrupoPolicy.php
    ├── GrupoCompetidorPolicy.php
    ├── ConfrontoPolicy.php
    ├── ConfrontoCompetidorPolicy.php
    ├── OcorrenciaPolicy.php
    └── UserPolicy.php

resources/
├── css/
│   └── app.css                               # Mantém tokens DESIGN.md intactos (ajustes mínimos apenas se necessário)
├── js/
│   └── app.js                                # Vanilla JS: toggle mostrar senha, <dialog>/drawer com fallback closedBy, auto-dismiss toast
└── views/
    ├── auth/
    │   └── login.blade.php                   # Tela institucional de acesso
    ├── admin/
    │   └── painel.blade.php                  # Central de Operações inicial
    ├── errors/
    │   └── 403.blade.php                     # Página institucional de acesso restrito
    └── components/
        ├── layouts/
        │   ├── guest.blade.php               # Casca de autenticação
        │   └── admin.blade.php               # Casca administrativa responsiva (sidebar 248px + drawer móvel + header + toast)
        └── ui/
            ├── button.blade.php
            ├── card.blade.php
            ├── kpi-card.blade.php
            ├── badge.blade.php
            ├── input.blade.php
            ├── select.blade.php
            ├── table.blade.php
            ├── empty-state.blade.php
            ├── dialog.blade.php
            ├── toast.blade.php
            └── icon.blade.php

tests/
└── Feature/
    ├── Auth/
    │   └── AutenticacaoTest.php              # US1: login, intended, conta inativa, rate limit 5/min, logout
    ├── Autorizacao/
    │   ├── AutorizacaoContextualTest.php     # US2: 6 perfis × 19 models, vínculo obrigatório por edição, julgamento disciplinar, 403
    │   └── AutorizacaoEscopoDelegacaoTest.php# US2: isolamento Campus A vs Campus B, congelamento pós-ratificação
    └── Admin/
        └── LayoutPainelEdicaoTest.php        # US3–US5: casca admin, navegação filtrada, seletor de edição, KPIs reais e componentes UI
```

**Structure Decision**: Manter a arquitetura monolítica Laravel 13 com `app/Support/` para serviços de contexto/sessão/navegação, `app/Policies/` vinculadas declarativamente via `#[UsePolicy]` nos Models existentes, e Blade Components anônimos em `resources/views/components/layouts/` e `resources/views/components/ui/` apoiados diretamente sobre `resources/css/app.css`.

## Complexity Tracking

Nenhuma violação da Constituição foi identificada; esta seção não se aplica.
