# Roadmap de Implementação — Sistema JIFMS 2026

Plano incremental de construção do **Sistema dos Jogos do Instituto Federal de Mato Grosso do Sul (JIFMS)**, organizado do núcleo de dados ao portal público.

## Visão Geral de Progresso

| Fase | Escopo | Spec | Status |
|---|---|---|---|
| **Fase 0** | Ambiente e decisões base | [001-fundacao-dominio-jifms](specs/001-fundacao-dominio-jifms/spec.md) | Concluída |
| **Fase 1** | Camada de Dados e Domínio | [001-fundacao-dominio-jifms](specs/001-fundacao-dominio-jifms/spec.md) | Concluída |
| **Fase 2** | Autenticação, Autorização (Policies) e Layout Base | [002-autenticacao-autorizacao-layout](specs/002-autenticacao-autorizacao-layout/spec.md) | Concluída |
| **Fase 3** | Configuração da Edição (Admin) | — | Pendente |
| **Fase 4** | Inscrições e Homologação (núcleo de negócio) | — | Pendente |
| **Fase 5** | Motor de Competição (Chaveamento e Programação) | — | Pendente |
| **Fase 6** | Operação ao Vivo (Mesários e Disciplinar) | — | Pendente |
| **Fase 7** | Portal Público e Boletins | — | Pendente |

---

## Fase 0 — Ambiente e decisões base

- [x] Subir o PostgreSQL com `docker compose up -d`, validar `.env` e rodar `php artisan test` (banco isolado `jifms_testing` configurado em `phpunit.xml`, `pt_BR` e `America/Campo_Grande`).
- [x] Fechar decisões base (registradas em `.specify/memory/constitution.md`):
  - Ligação `users ↔ pessoas` (`users.pessoa_id` nullable/unique + `users.perfil` + `users.ativo`) combinada a vínculos contextuais obrigatórios por edição em `comissao_organizadora` e `pessoas_delegacoes`.
  - Camada de UI com Blade + Tailwind CSS v4 + JavaScript vanilla progressivo (zero dependências extras).

## Fase 1 — Camada de Dados e Domínio

- [x] Criar os Backed Enums PHP para os domínios do regulamento (`15` enums em `app/Enums/`, incluindo `PerfilUsuario`).
- [x] Traduzir `schema-jifms-2026.sql` em Migrations PostgreSQL na ordem de dependência (mantendo FKs compostas, `ON DELETE SET NULL (grupo_id)` em `confrontos` e `CHECK`s de elegibilidade).
- [x] Criar Models Eloquent, relacionamentos, Factories e Seeders reais do JIFMS 2026 (10 campi do IFMS, modalidades/categorias com limites do Art. 12 e edição 2026 em Campo Grande).
- [x] Escrever testes Pest validando as constraints no banco (ex.: frequência ≥ 75%, ensino presencial, mesma delegação/evento).

## Fase 2 — Autenticação, Autorização (Policies) e Layout Base

- [x] Login (`/entrar`, `/sair`, rate limit `5/min`, `EnsureUserIsActive`) + papéis por contexto (evento/delegação/comissão) com `20` Policies vinculadas via `#[UsePolicy]`.
- [x] Layout base administrativo (`<x-layouts.admin>`, Central de Operações com 4 KPIs reais, seletor de edição ativa, página `403` e catálogo de componentes Blade) seguindo `DESIGN.md`.

## Fase 3 — Configuração da Edição (Admin)

- [ ] CRUDs de **Campi**, **Eventos** (prazos, campus sede, regras), **Modalidades/Categorias**, **EventosCategorias** (limites por naipe e placar de W.O.) e **Comissão Organizadora**.

## Fase 4 — Inscrições e Homologação (núcleo de negócio)

- [ ] **Chefe de Delegação**: inscrição de atletas/servidores com camada de regras (*Actions/Services*) validando limite de 30 atletas (ilimitado no campus sede), mínimo de 2 servidores, idade (nascidos ≥ 2007), limite 2 coletivas + 2 individuais e janelas de prazo.
- [ ] **Secretaria / Comissão**: conferência de documentos (RG, foto 3x4, boletim ≤ 30 dias, termo único), ratificação no congresso técnico e liberação de crachá.

## Fase 5 — Motor de Competição (Chaveamento e Programação)

- [ ] Geração de fases/grupos conforme o Art. 17 (3–5 rodízio, 6–8 duas chaves + semi, 9 três chaves + melhor 2º, 10 três chaves + jogo extra + semi) e agenda de confrontos/locais.

## Fase 6 — Operação ao Vivo (Mesários e Disciplinar)

- [ ] Tela focada de súmula: placar, parciais/sets, W.O. automático (Art. 17 § 5º-A) e registro de ocorrências (expulsão com suspensão automática, protesto até 1h pós-jogo), atualizando classificação e pódio.

## Fase 7 — Portal Público e Boletins

- [ ] Telas públicas de programação, resultados ao vivo, tabelas/chaves e quadro de medalhas por campus.
