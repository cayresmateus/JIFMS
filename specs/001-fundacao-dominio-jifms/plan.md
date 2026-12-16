# Implementation Plan: Fundação Operacional e Domínio do Sistema JIFMS 2026

**Branch**: `001-fundacao-dominio-jifms` | **Date**: 2026-12-16 | **Spec**: [spec.md](spec.md)

**Input**: Feature specification from `specs/001-fundacao-dominio-jifms/spec.md`

## Summary

Implementar a **Fase 0** (prontidão operacional do ambiente em `pt_BR`, fuso `America/Campo_Grande` e banco PostgreSQL 16 isolado `jifms_testing` para a suíte Pest) e a **Fase 1** (camada de dados e domínio integral do Regulamento Geral JIFMS 2026): 15 PHP Backed Enums, 19 migrations PostgreSQL ordenadas por dependência com `VARCHAR + CHECK` e chaves estrangeiras compostas (incluindo `ON DELETE SET NULL (grupo_id)` em `confrontos`), extensão da tabela `users` (`pessoa_id`, `perfil`, `ativo`), 19 Models Eloquent com atributos Laravel 13 (`#[Table]`, `#[Fillable]`, `#[Hidden]`), Factories, 4 Seeders idempotentes do JIFMS Campo Grande 2026 e testes automatizados Pest validando tanto fluxos positivos quanto bloqueios de integridade diretamente no PostgreSQL 16.

## Technical Context

**Language/Version**: PHP 8.5 (`^8.3` em `composer.json`, runtime local `8.5.4`), Laravel Framework `13.17`

**Primary Dependencies**: `laravel/framework: ^13.17`, `pestphp/pest: ^5.4`, `pestphp/pest-plugin-laravel: ^5.0`, `laravel/pint: ^1.27`, `fakerphp/faker: ^1.23` (nenhuma nova dependência externa necessária)

**Storage**: PostgreSQL 16 (`postgres:16-alpine` via Docker `compose.yaml`, container `jifms-db`, porta `127.0.0.1:5434`) — banco `jifms` (desenvolvimento) e banco `jifms_testing` (testes automatizados)

**Testing**: Pest 5 (`php artisan test --compact` / `vendor/bin/pest`) executando com `RefreshDatabase` diretamente contra PostgreSQL 16 (`jifms_testing`)

**Target Platform**: Linux web server (aplicação monolítica Laravel 13 + PostgreSQL 16)

**Project Type**: Aplicação web institucional Laravel (camada de fundação e domínio na Feature 001; sem endpoints HTTP ou telas nesta fase)

**Performance Goals**: Execução completa de `php artisan migrate:fresh --seed` em menos de 5 segundos e suíte de testes de integridade do domínio em menos de 10 segundos no PostgreSQL local; índices nos 8 caminhos de consulta de maior frequência (`delegacoes`, `pessoas_delegacoes`, `documentos`, `eventos_categorias`, `competidores`, `confrontos`, `ocorrencias`)

**Constraints**: Paridade 100% PostgreSQL 16 entre testes e produção; `pt_BR` e fuso `America/Campo_Grande`; zero novas dependências externas; proteção de invariantes críticos no banco (`CHECK` e FKs compostas); seeders 100% idempotentes; conformidade Laravel Pint

**Scale/Scope**: 15 PHP Backed Enums, 19 tabelas (18 novas de domínio + alteração em `users`), 19 Models, 19 Factories, 4 Seeders oficiais (+ `DatabaseSeeder`), 6 arquivos de testes Feature Pest cobrindo `US1`–`US6`

## Constitution Check

*GATE: Must pass before Phase 0 research. Re-check after Phase 1 design.*

| Princípio / Portão | Pré-Research | Pós-Design | Evidência no Design |
|---|---|---|---|
| **I. Fidelidade ao Regulamento Geral** | PASS | PASS | Todas as 18 entidades, 14 domínios do regulamento, limites do Art. 12, placares de W.O. do Art. 17 § 5º-A e parâmetros configuráveis por edição cobertos em `data-model.md`. |
| **II. Vocabulário Ubíquo em Português** | PASS | PASS | Tabelas, colunas, Models e Enums de domínio em português oficial (`campi`, `eventos`, `delegacoes`, `confrontos`, `ocorrencias`); `users`/`User` preservados em inglês; `pt_BR` + `America/Campo_Grande` configurados. |
| **III. Integridade Forte em PostgreSQL** | PASS | PASS | `phpunit.xml` migrado para `jifms_testing` (PostgreSQL 16); `VARCHAR + CHECK` + PHP Backed Enums; FKs compostas preservadas; `ON DELETE SET NULL (grupo_id)` corrigido para PostgreSQL 15+/16; `JSONB` e `TIMESTAMPTZ`. |
| **IV. Separação Identidade Civil e Acesso** | PASS | PASS | `users.pessoa_id` nullable/unique com `ON DELETE SET NULL` + `users.perfil` (`PerfilUsuario`) + `users.ativo`, sem acoplar estudantes-atletas a contas de login. |
| **V. Qualidade Verificável e Laravel 13** | PASS | PASS | Atributos nativos `#[Table]`, `#[Fillable]`, `#[Hidden]`; Enum keys em `TitleCase`; Factories e Seeders idempotentes para cada entidade; testes Pest cobrindo fluxos positivos e violações; formatação com Pint. |
| **VI. Desenvolvimento Spec-First** | PASS | PASS | `spec.md` validado com 16/16 itens no `checklists/requirements.md` sem vazamentos técnicos; `research.md`, `data-model.md` e `quickstart.md` concluídos antes de `tasks.md` e código. |
| **Restrições (Zero novas dependências / ECA)** | PASS | PASS | Nenhuma dependência externa adicionada; dados civis/documentais isolados em tabelas próprias e sem exposição pública. |

**Resultado do Gate**: **APROVADO** (zero violações pré e pós-design).

## Project Structure

### Documentation (this feature)

```text
specs/001-fundacao-dominio-jifms/
├── spec.md                       # Especificação validada (/speckit-specify)
├── checklists/
│   └── requirements.md           # Checklist de qualidade 16/16 aprovado
├── plan.md                       # Este arquivo (/speckit-plan)
├── research.md                   # Decisões técnicas da Fase 0
├── data-model.md                 # Modelo completo (15 Enums, 19 tabelas, seeders)
├── quickstart.md                 # Guia executável de validação end-to-end
└── tasks.md                      # Próximo passo (/speckit-tasks)
```

*(Nota: o diretório `contracts/` foi intencionalmente omitido porque a Feature 001 não expõe endpoints HTTP, APIs externas ou telas de UI — apenas a camada interna de fundação e domínio.)*

### Source Code (repository root)

```text
.env.example                                  # APP_NAME=JIFMS, pt_BR, America/Campo_Grande
config/
└── app.php                                   # timezone America/Campo_Grande, locale/faker pt_BR
phpunit.xml                                   # DB_CONNECTION=pgsql, DB_DATABASE=jifms_testing

app/
├── Enums/
│   ├── PerfilUsuario.php
│   ├── EtapaEvento.php
│   ├── TipoComissao.php
│   ├── PapelComissao.php
│   ├── TipoParticipacaoDelegacao.php
│   ├── ModalidadeEnsino.php
│   ├── NivelCurso.php
│   ├── StatusInscricao.php
│   ├── TipoDocumento.php
│   ├── StatusDocumento.php
│   ├── GeneroNaipe.php
│   ├── FuncaoCompetidor.php
│   ├── TipoFase.php
│   ├── StatusConfronto.php
│   └── TipoOcorrencia.php
└── Models/
    ├── User.php                              # Atualizado: pessoa_id, perfil, ativo, pessoa()
    ├── Campus.php
    ├── Evento.php
    ├── Pessoa.php
    ├── ComissaoOrganizadora.php
    ├── Delegacao.php
    ├── PessoaDelegacao.php
    ├── Documento.php
    ├── Modalidade.php
    ├── Categoria.php
    ├── EventoCategoria.php
    ├── DelegacaoCategoria.php
    ├── Competidor.php
    ├── PessoaCompetidor.php
    ├── FaseCompeticao.php
    ├── Grupo.php
    ├── GrupoCompetidor.php
    ├── Confronto.php
    ├── ConfrontoCompetidor.php
    └── Ocorrencia.php

database/
├── migrations/
│   ├── ..._create_campi_table.php
│   ├── ..._create_eventos_table.php
│   ├── ..._create_pessoas_table.php
│   ├── ..._add_dominio_fields_to_users_table.php
│   ├── ..._create_comissao_organizadora_table.php
│   ├── ..._create_delegacoes_table.php
│   ├── ..._create_pessoas_delegacoes_table.php
│   ├── ..._create_documentos_table.php
│   ├── ..._create_modalidades_table.php
│   ├── ..._create_categorias_table.php
│   ├── ..._create_eventos_categorias_table.php
│   ├── ..._create_delegacoes_categorias_table.php
│   ├── ..._create_competidores_table.php
│   ├── ..._create_pessoas_competidores_table.php
│   ├── ..._create_fases_competicao_table.php
│   ├── ..._create_grupos_table.php
│   ├── ..._create_grupos_competidores_table.php
│   ├── ..._create_confrontos_table.php
│   ├── ..._create_confrontos_competidores_table.php
│   └── ..._create_ocorrencias_table.php
├── factories/
│   ├── UserFactory.php                       # Atualizado: estados por PerfilUsuario + comPessoa()
│   ├── CampusFactory.php
│   ├── EventoFactory.php
│   ├── PessoaFactory.php
│   ├── ComissaoOrganizadoraFactory.php
│   ├── DelegacaoFactory.php
│   ├── PessoaDelegacaoFactory.php
│   ├── DocumentoFactory.php
│   ├── ModalidadeFactory.php
│   ├── CategoriaFactory.php
│   ├── EventoCategoriaFactory.php
│   ├── DelegacaoCategoriaFactory.php
│   ├── CompetidorFactory.php
│   ├── PessoaCompetidorFactory.php
│   ├── FaseCompeticaoFactory.php
│   ├── GrupoFactory.php
│   ├── GrupoCompetidorFactory.php
│   ├── ConfrontoFactory.php
│   ├── ConfrontoCompetidorFactory.php
│   └── OcorrenciaFactory.php
└── seeders/
    ├── DatabaseSeeder.php                    # Orquestra os 4 seeders oficiais
    ├── CampusSeeder.php
    ├── ModalidadeCategoriaSeeder.php
    ├── EventoJifms2026Seeder.php
    └── UsuarioAdminSeeder.php

tests/
├── Pest.php                                  # RefreshDatabase habilitado em Feature
└── Feature/
    └── Dominio/
        ├── BaseInstitucionalTest.php         # US1: campi, eventos, datas, comissões
        ├── DelegacoesElegibilidadeTest.php   # US2: delegações, sede ilimitada, elegibilidade >=75%/presencial, documentos
        ├── ModalidadesCompetidoresTest.php   # US3: modalidades/categorias, FKs compostas evento/delegação
        ├── CompeticaoConfrontosTest.php      # US4: fases, grupos, confrontos, ON DELETE SET NULL (grupo_id), JSONB
        ├── OcorrenciasAcessoTest.php         # US5: ocorrências, vínculo 1:1 users↔pessoas, perfis
        └── CargaInicialJifms2026Test.php     # US6: seeders oficiais, contagens Art. 12/17 e idempotência
```

**Structure Decision**: Adotar integralmente a estrutura monolítica padrão do Laravel 13 já existente no repositório (sem criar pastas raiz novas, conforme `CLAUDE.md`), organizando os domínios fechados em `app/Enums/`, os Models em `app/Models/`, as 20 migrations em ordem estrita de dependência em `database/migrations/` e os testes de integridade do domínio agrupados por User Story em `tests/Feature/Dominio/`.

## Complexity Tracking

Nenhuma violação da Constituição foi identificada; esta seção não se aplica.
