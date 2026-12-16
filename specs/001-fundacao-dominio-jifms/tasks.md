---

description: "Lista de tarefas ordenada por dependência para a implementação da Fase 0 e Fase 1 do Sistema JIFMS 2026"
---

# Tasks: Fundação Operacional e Domínio do Sistema JIFMS 2026

**Input**: Design documents from `specs/001-fundacao-dominio-jifms/`

**Prerequisites**: `plan.md` (required), `spec.md` (required for user stories), `research.md`, `data-model.md`, `quickstart.md`

**Tests**: Incluídos explicitamente por User Story conforme exigido pela Constituição (Princípio V e Portões de Qualidade) e pelos critérios `SC-002`, `SC-004` e `SC-005` de `spec.md`.

**Organization**: Tarefas agrupadas por fase e User Story (`US1`–`US6`) em ordem de prioridade (`P1` → `P2` → `P3`), garantindo entregas incrementais e independentemente testáveis no PostgreSQL 16.

## Format: `[ID] [P?] [Story] Description`

- **[P]**: Pode executar em paralelo (arquivos distintos, sem dependência de tarefa incompleta)
- **[Story]**: User Story correspondente (`US1`–`US6`)
- Todas as citações de campos restritos referenciam explicitamente `specs/001-fundacao-dominio-jifms/data-model.md` no formato `Entidade.campo`.

## Path Conventions

- Aplicação monolítica Laravel 13 na raiz do repositório: `app/Enums/`, `app/Models/`, `config/`, `database/migrations/`, `database/factories/`, `database/seeders/`, `tests/Feature/Dominio/`.

---

## Phase 1: Setup (Shared Infrastructure — Fase 0)

**Purpose**: Preparar ambiente PostgreSQL 16 isolado de testes, localização `pt_BR`, fuso `America/Campo_Grande` e `RefreshDatabase` no Pest.

- [X] T001 Provisionar database isolado `jifms_testing` no container `jifms-db` definido em `compose.yaml` conforme `specs/001-fundacao-dominio-jifms/quickstart.md`
- [X] T002 Configurar conexão PostgreSQL de testes (`jifms_testing`) em `phpunit.xml` conforme `specs/001-fundacao-dominio-jifms/research.md`
- [X] T003 [P] Configurar `APP_NAME`, `timezone` (`America/Campo_Grande`) e locales `pt_BR` em `config/app.php`, `.env` e `.env.example`
- [X] T004 [P] Habilitar `RefreshDatabase` para a suíte `Feature` em `tests/Pest.php`

---

## Phase 2: Foundational (Blocking Prerequisites — 15 PHP Backed Enums)

**Purpose**: Criar os 15 PHP Backed Enums (`TitleCase` keys, `label(): string` em `pt-BR`, `values(): array`) que bloqueiam todas as migrations, Models e Factories das User Stories.

**⚠️ CRITICAL**: Nenhuma migration ou Model das User Stories deve iniciar antes da conclusão dos Enums desta fase.

- [X] T005 [P] Criar enum `PerfilUsuario` em `app/Enums/PerfilUsuario.php` conforme `specs/001-fundacao-dominio-jifms/data-model.md` (`User.perfil`)
- [X] T006 [P] Criar enum `EtapaEvento` em `app/Enums/EtapaEvento.php` conforme `specs/001-fundacao-dominio-jifms/data-model.md` (`Evento.etapa`)
- [X] T007 [P] Criar enum `TipoComissao` em `app/Enums/TipoComissao.php` conforme `specs/001-fundacao-dominio-jifms/data-model.md` (`ComissaoOrganizadora.comissao`)
- [X] T008 [P] Criar enum `PapelComissao` em `app/Enums/PapelComissao.php` conforme `specs/001-fundacao-dominio-jifms/data-model.md` (`ComissaoOrganizadora.papel`)
- [X] T009 [P] Criar enum `TipoParticipacaoDelegacao` em `app/Enums/TipoParticipacaoDelegacao.php` conforme `specs/001-fundacao-dominio-jifms/data-model.md` (`PessoaDelegacao.tipo_participacao`)
- [X] T010 [P] Criar enum `ModalidadeEnsino` em `app/Enums/ModalidadeEnsino.php` conforme `specs/001-fundacao-dominio-jifms/data-model.md` (`PessoaDelegacao.modalidade_ensino`)
- [X] T011 [P] Criar enum `NivelCurso` em `app/Enums/NivelCurso.php` conforme `specs/001-fundacao-dominio-jifms/data-model.md` (`PessoaDelegacao.nivel_curso`)
- [X] T012 [P] Criar enum `StatusInscricao` em `app/Enums/StatusInscricao.php` conforme `specs/001-fundacao-dominio-jifms/data-model.md` (`PessoaDelegacao.status_inscricao`, `DelegacaoCategoria.status`)
- [X] T013 [P] Criar enum `TipoDocumento` em `app/Enums/TipoDocumento.php` conforme `specs/001-fundacao-dominio-jifms/data-model.md` (`Documento.tipo`)
- [X] T014 [P] Criar enum `StatusDocumento` em `app/Enums/StatusDocumento.php` conforme `specs/001-fundacao-dominio-jifms/data-model.md` (`Documento.status_validacao`)
- [X] T015 [P] Criar enum `GeneroNaipe` em `app/Enums/GeneroNaipe.php` conforme `specs/001-fundacao-dominio-jifms/data-model.md` (`EventoCategoria.genero`)
- [X] T016 [P] Criar enum `FuncaoCompetidor` em `app/Enums/FuncaoCompetidor.php` conforme `specs/001-fundacao-dominio-jifms/data-model.md` (`PessoaCompetidor.funcao`)
- [X] T017 [P] Criar enum `TipoFase` em `app/Enums/TipoFase.php` conforme `specs/001-fundacao-dominio-jifms/data-model.md` (`FaseCompeticao.tipo`)
- [X] T018 [P] Criar enum `StatusConfronto` em `app/Enums/StatusConfronto.php` conforme `specs/001-fundacao-dominio-jifms/data-model.md` (`Confronto.status`)
- [X] T019 [P] Criar enum `TipoOcorrencia` em `app/Enums/TipoOcorrencia.php` conforme `specs/001-fundacao-dominio-jifms/data-model.md` (`Ocorrencia.tipo`)

**Checkpoint**: Fundação pronta — ambiente PostgreSQL de testes ativo e todos os 15 Backed Enums disponíveis.

---

## Phase 3: User Story 1 - Base Institucional e Configuração da Edição JIFMS 2026 (Priority: P1) 🎯 MVP

**Goal**: Persistir e validar campi, edições com parâmetros e janelas regulamentares, cadastro civil de pessoas e designação das 8 comissões organizadoras por portaria.

**Independent Test**: Executar `php artisan test --compact tests/Feature/Dominio/BaseInstitucionalTest.php` verificando criação válida de campi, edição JIFMS 2026, pessoas e comissões, além da rejeição no PostgreSQL de datas incoerentes, CPF inválido e duplicidade na mesma comissão.

### Implementation for User Story 1

- [X] T020 [US1] Criar migration da tabela `campi` em `database/migrations/2026_01_01_000001_create_campi_table.php` implementando `Campus.sigla`, `Campus.nome`, `Campus.cidade`, `Campus.instituicao` e `Campus.ativo` conforme `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T021 [US1] Criar migration da tabela `eventos` em `database/migrations/2026_01_01_000002_create_eventos_table.php` implementando `Evento.nome`, `Evento.ano`, `Evento.etapa`, `Evento.campus_sede_id`, `Evento.data_inicio_evento`, `Evento.data_fim_evento`, `Evento.data_inicio_inscricao`, `Evento.data_fim_inscricao`, `Evento.data_limite_realocacao`, `Evento.ano_nascimento_minimo`, `Evento.limite_cat_individual`, `Evento.limite_cat_coletiva`, `Evento.limite_atletas_delegacao`, `Evento.min_servidores_delegacao` e `Evento.prazo_max_boletim_dias` conforme `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T022 [US1] Criar migration da tabela `pessoas` em `database/migrations/2026_01_01_000003_create_pessoas_table.php` implementando `Pessoa.nome_completo`, `Pessoa.cpf`, `Pessoa.rg`, `Pessoa.data_nascimento`, `Pessoa.email` e `Pessoa.telefone` conforme `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T023 [US1] Criar migration da tabela `comissao_organizadora` em `database/migrations/2026_01_01_000004_create_comissao_organizadora_table.php` implementando `ComissaoOrganizadora.evento_id`, `ComissaoOrganizadora.pessoa_id`, `ComissaoOrganizadora.comissao`, `ComissaoOrganizadora.papel` e `ComissaoOrganizadora.numero_portaria` conforme `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T024 [P] [US1] Criar model `Campus` (`#[Table('campi')]`) com relacionamentos e casts em `app/Models/Campus.php` conforme `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T025 [P] [US1] Criar model `Evento` (`#[Table('eventos')]`) com relacionamentos e casts em `app/Models/Evento.php` conforme `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T026 [P] [US1] Criar model `Pessoa` (`#[Table('pessoas')]`) com relacionamentos e casts em `app/Models/Pessoa.php` conforme `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T027 [P] [US1] Criar model `ComissaoOrganizadora` (`#[Table('comissao_organizadora')]`) com relacionamentos e casts em `app/Models/ComissaoOrganizadora.php` conforme `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T028 [P] [US1] Criar `CampusFactory` em `database/factories/CampusFactory.php`
- [X] T029 [P] [US1] Criar `EventoFactory` em `database/factories/EventoFactory.php`
- [X] T030 [P] [US1] Criar `PessoaFactory` em `database/factories/PessoaFactory.php`
- [X] T031 [P] [US1] Criar `ComissaoOrganizadoraFactory` em `database/factories/ComissaoOrganizadoraFactory.php`

### Tests for User Story 1

- [X] T032 [US1] Criar testes Feature de integridade institucional, datas coerentes de `Evento`, CPF único/numérico de `Pessoa` e unicidade de `ComissaoOrganizadora` em `tests/Feature/Dominio/BaseInstitucionalTest.php`

**Checkpoint**: User Story 1 funcional e validada isoladamente no PostgreSQL `jifms_testing`.

---

## Phase 4: User Story 2 - Pessoas, Delegações, Elegibilidade e Documentação (Priority: P1)

**Goal**: Persistir delegações por edição/campus (com sede ilimitada), participantes com garantia estrutural de elegibilidade de estudante-atleta (`PRESENCIAL`, matrícula ativa, frequência `>= 75%`) e documentos comprobatórios contextualizados.

**Independent Test**: Executar `php artisan test --compact tests/Feature/Dominio/DelegacoesElegibilidadeTest.php` validando sede ilimitada, aprovação com `75,00%`, bloqueio no PostgreSQL para EAD/FIC/`74,99%`/matrícula inativa e bloqueio de documento sem contexto.

### Implementation for User Story 2

- [X] T033 [US2] Criar migration da tabela `delegacoes` em `database/migrations/2026_01_01_000005_create_delegacoes_table.php` implementando `Delegacao.evento_id`, `Delegacao.campus_id`, `Delegacao.limite_atletas` e `Delegacao.ratificada_em` (incluindo índice único composto `(id, evento_id)`) conforme `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T034 [US2] Criar migration da tabela `pessoas_delegacoes` em `database/migrations/2026_01_01_000006_create_pessoas_delegacoes_table.php` implementando `PessoaDelegacao.delegacao_id`, `PessoaDelegacao.pessoa_id`, `PessoaDelegacao.tipo_participacao`, `PessoaDelegacao.status_inscricao`, `PessoaDelegacao.cracha_liberado`, `PessoaDelegacao.matricula`, `PessoaDelegacao.curso`, `PessoaDelegacao.nivel_curso`, `PessoaDelegacao.modalidade_ensino`, `PessoaDelegacao.periodo_semestre`, `PessoaDelegacao.matricula_ativa`, `PessoaDelegacao.percentual_frequencia`, `PessoaDelegacao.siape`, `PessoaDelegacao.projeto_vinculo` e `PessoaDelegacao.inscrito_em` (incluindo `chk_elegibilidade_estudante` e único composto `(id, delegacao_id)`) conforme `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T035 [US2] Criar migration da tabela `documentos` em `database/migrations/2026_01_01_000007_create_documentos_table.php` implementando `Documento.tipo`, `Documento.arquivo_url`, `Documento.data_emissao`, `Documento.status_validacao`, `Documento.observacao_validacao`, `Documento.enviado_em`, `Documento.pessoa_id`, `Documento.pessoa_delegacao_id` e `Documento.delegacao_id` (incluindo `chk_documento_tem_contexto`) conforme `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T036 [P] [US2] Criar model `Delegacao` (`#[Table('delegacoes')]`) com relacionamentos e casts em `app/Models/Delegacao.php` conforme `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T037 [P] [US2] Criar model `PessoaDelegacao` (`#[Table('pessoas_delegacoes')]`) com relacionamentos e casts em `app/Models/PessoaDelegacao.php` conforme `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T038 [P] [US2] Criar model `Documento` (`#[Table('documentos')]`) com relacionamentos e casts em `app/Models/Documento.php` conforme `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T039 [P] [US2] Criar `DelegacaoFactory` (incluindo estado `sedeIlimitada()`) em `database/factories/DelegacaoFactory.php`
- [X] T040 [P] [US2] Criar `PessoaDelegacaoFactory` (incluindo estados `estudanteAtleta()`, `chefeDelegacao()`, `servidorEdFisica()`, `servidorOutro()`, `docenteExterno()`) em `database/factories/PessoaDelegacaoFactory.php`
- [X] T041 [P] [US2] Criar `DocumentoFactory` (com estados por contexto) em `database/factories/DocumentoFactory.php`

### Tests for User Story 2

- [X] T042 [US2] Criar testes Feature cobrindo delegações (sede ilimitada vs. visitante), elegibilidade de `PessoaDelegacao` (`75,00%`, `74,99%`, EAD, FIC, matrícula inativa, servidores) e `chk_documento_tem_contexto` em `tests/Feature/Dominio/DelegacoesElegibilidadeTest.php`

**Checkpoint**: User Stories 1 e 2 independentemente testáveis e aprovadas.

---

## Phase 5: User Story 3 - Catálogo Esportivo, Inscrições por Categoria e Competidores (Priority: P1)

**Goal**: Persistir modalidades, categorias, configurações por edição/naipe, inscrições delegação-categoria com FK composta de mesmo evento, competidores e escalação de integrantes com FK composta de mesma delegação.

**Independent Test**: Executar `php artisan test --compact tests/Feature/Dominio/ModalidadesCompetidoresTest.php` validando Tênis de Mesa Equipe em modalidade individual, competidores coletivos e individuais e rejeição no PostgreSQL de cruzamento entre eventos ou delegações distintos.

### Implementation for User Story 3

- [X] T043 [US3] Criar migration da tabela `modalidades` em `database/migrations/2026_01_01_000008_create_modalidades_table.php` implementando `Modalidade.nome` e `Modalidade.is_individual` conforme `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T044 [US3] Criar migration da tabela `categorias` em `database/migrations/2026_01_01_000009_create_categorias_table.php` implementando `Categoria.modalidade_id`, `Categoria.nome` e `Categoria.por_equipe` conforme `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T045 [US3] Criar migration da tabela `eventos_categorias` em `database/migrations/2026_01_01_000010_create_eventos_categorias_table.php` implementando `EventoCategoria.evento_id`, `EventoCategoria.categoria_id`, `EventoCategoria.genero`, `EventoCategoria.max_inscritos_delegacao`, `EventoCategoria.min_atletas_jogo`, `EventoCategoria.num_suplentes`, `EventoCategoria.min_delegacoes`, `EventoCategoria.placar_wo_vencedor` e `EventoCategoria.placar_wo_perdedor` (incluindo único composto `(id, evento_id)`) conforme `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T046 [US3] Criar migration da tabela `delegacoes_categorias` em `database/migrations/2026_01_01_000011_create_delegacoes_categorias_table.php` implementando `DelegacaoCategoria.evento_id`, `DelegacaoCategoria.delegacao_id`, `DelegacaoCategoria.evento_categoria_id`, `DelegacaoCategoria.status` e `DelegacaoCategoria.inscrita_em` com FKs compostas `fk_dc_delegacao` e `fk_dc_evento_categoria` conforme `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T047 [US3] Criar migration da tabela `competidores` em `database/migrations/2026_01_01_000012_create_competidores_table.php` implementando `Competidor.delegacao_categoria_id`, `Competidor.delegacao_id`, `Competidor.evento_categoria_id`, `Competidor.nome_exibicao`, `Competidor.colocacao_final` e `Competidor.desclassificado` com FK composta `fk_comp_dc` e únicos compostos `(id, evento_categoria_id)` e `(id, delegacao_id)` conforme `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T048 [US3] Criar migration da tabela `pessoas_competidores` em `database/migrations/2026_01_01_000013_create_pessoas_competidores_table.php` implementando `PessoaCompetidor.competidor_id`, `PessoaCompetidor.delegacao_id`, `PessoaCompetidor.pessoa_delegacao_id`, `PessoaCompetidor.funcao` e `PessoaCompetidor.numero_camisa` com FKs compostas `fk_pc_competidor` e `fk_pc_pessoa_delegacao` conforme `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T049 [P] [US3] Criar model `Modalidade` (`#[Table('modalidades')]`) em `app/Models/Modalidade.php` conforme `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T050 [P] [US3] Criar model `Categoria` (`#[Table('categorias')]`) em `app/Models/Categoria.php` conforme `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T051 [P] [US3] Criar model `EventoCategoria` (`#[Table('eventos_categorias')]`) em `app/Models/EventoCategoria.php` conforme `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T052 [P] [US3] Criar model `DelegacaoCategoria` (`#[Table('delegacoes_categorias')]`) em `app/Models/DelegacaoCategoria.php` conforme `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T053 [P] [US3] Criar model `Competidor` (`#[Table('competidores')]`) em `app/Models/Competidor.php` conforme `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T054 [P] [US3] Criar model `PessoaCompetidor` (`#[Table('pessoas_competidores')]`) em `app/Models/PessoaCompetidor.php` conforme `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T055 [P] [US3] Criar `ModalidadeFactory` em `database/factories/ModalidadeFactory.php`
- [X] T056 [P] [US3] Criar `CategoriaFactory` em `database/factories/CategoriaFactory.php`
- [X] T057 [P] [US3] Criar `EventoCategoriaFactory` em `database/factories/EventoCategoriaFactory.php`
- [X] T058 [P] [US3] Criar `DelegacaoCategoriaFactory` em `database/factories/DelegacaoCategoriaFactory.php`
- [X] T059 [P] [US3] Criar `CompetidorFactory` em `database/factories/CompetidorFactory.php`
- [X] T060 [P] [US3] Criar `PessoaCompetidorFactory` em `database/factories/PessoaCompetidorFactory.php`

### Tests for User Story 3

- [X] T061 [US3] Criar testes Feature validando catálogo esportivo, competidores coletivos/individuais, número de camisa `> 0` e bloqueio das FKs compostas de mesmo evento (`delegacoes_categorias`) e mesma delegação (`pessoas_competidores`) em `tests/Feature/Dominio/ModalidadesCompetidoresTest.php`

**Checkpoint**: Todo o núcleo P1 (`US1`, `US2`, `US3`) operacional e validado no PostgreSQL.

---

## Phase 6: User Story 4 - Estrutura de Competição: Fases, Grupos e Confrontos (Priority: P2)

**Goal**: Persistir fases ordenadas, grupos/chaves, classificação em grupos, confrontos (com grupo opcional da mesma fase e `ON DELETE SET NULL (grupo_id)`) e resultados com `parciais_json` em `JSONB`.

**Independent Test**: Executar `php artisan test --compact tests/Feature/Dominio/CompeticaoConfrontosTest.php` validando criação de fases/grupos/confrontos, `parciais_json`, desvinculação segura ao excluir grupo mantendo `fase_id`, e rejeição de grupo de outra fase ou competidor de outra categoria.

### Implementation for User Story 4

- [X] T062 [US4] Criar migration da tabela `fases_competicao` em `database/migrations/2026_01_01_000014_create_fases_competicao_table.php` implementando `FaseCompeticao.evento_categoria_id`, `FaseCompeticao.nome`, `FaseCompeticao.tipo` e `FaseCompeticao.ordem` (incluindo único composto `(id, evento_categoria_id)`) conforme `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T063 [US4] Criar migration da tabela `grupos` em `database/migrations/2026_01_01_000015_create_grupos_table.php` implementando `Grupo.fase_id`, `Grupo.evento_categoria_id` e `Grupo.nome` com FK composta `fk_grupo_fase` e únicos compostos `(id, fase_id)` e `(id, evento_categoria_id)` conforme `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T064 [US4] Criar migration da tabela `grupos_competidores` em `database/migrations/2026_01_01_000016_create_grupos_competidores_table.php` implementando `GrupoCompetidor.grupo_id`, `GrupoCompetidor.evento_categoria_id`, `GrupoCompetidor.competidor_id`, `GrupoCompetidor.pontos`, `GrupoCompetidor.indice_tecnico` e `GrupoCompetidor.classificacao` com FKs compostas `fk_gc_grupo` e `fk_gc_competidor` conforme `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T065 [US4] Criar migration da tabela `confrontos` em `database/migrations/2026_01_01_000017_create_confrontos_table.php` implementando `Confronto.fase_id`, `Confronto.evento_categoria_id`, `Confronto.grupo_id`, `Confronto.numero_rodada`, `Confronto.data_hora_prevista`, `Confronto.data_hora_inicio`, `Confronto.data_hora_fim`, `Confronto.local_disputa`, `Confronto.status` e `Confronto.observacoes_sumula` com FKs compostas `fk_conf_fase` e `fk_conf_grupo_mesma_fase` (`ON DELETE SET NULL (grupo_id)`) conforme `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T066 [US4] Criar migration da tabela `confrontos_competidores` em `database/migrations/2026_01_01_000018_create_confrontos_competidores_table.php` implementando `ConfrontoCompetidor.confronto_id`, `ConfrontoCompetidor.evento_categoria_id`, `ConfrontoCompetidor.competidor_id`, `ConfrontoCompetidor.placar`, `ConfrontoCompetidor.parciais_json`, `ConfrontoCompetidor.wo`, `ConfrontoCompetidor.vencedor` e `ConfrontoCompetidor.ordem_posicao` com FKs compostas `fk_cc_confronto` e `fk_cc_competidor` conforme `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T067 [P] [US4] Criar model `FaseCompeticao` (`#[Table('fases_competicao')]`) em `app/Models/FaseCompeticao.php` conforme `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T068 [P] [US4] Criar model `Grupo` (`#[Table('grupos')]`) em `app/Models/Grupo.php` conforme `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T069 [P] [US4] Criar model `GrupoCompetidor` (`#[Table('grupos_competidores')]`) em `app/Models/GrupoCompetidor.php` conforme `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T070 [P] [US4] Criar model `Confronto` (`#[Table('confrontos')]`) em `app/Models/Confronto.php` conforme `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T071 [P] [US4] Criar model `ConfrontoCompetidor` (`#[Table('confrontos_competidores')]`) em `app/Models/ConfrontoCompetidor.php` conforme `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T072 [P] [US4] Criar `FaseCompeticaoFactory` em `database/factories/FaseCompeticaoFactory.php`
- [X] T073 [P] [US4] Criar `GrupoFactory` em `database/factories/GrupoFactory.php`
- [X] T074 [P] [US4] Criar `GrupoCompetidorFactory` em `database/factories/GrupoCompetidorFactory.php`
- [X] T075 [P] [US4] Criar `ConfrontoFactory` em `database/factories/ConfrontoFactory.php`
- [X] T076 [P] [US4] Criar `ConfrontoCompetidorFactory` em `database/factories/ConfrontoCompetidorFactory.php`

### Tests for User Story 4

- [X] T077 [US4] Criar testes Feature validando fases/grupos/confrontos (com e sem grupo), `parciais_json` em `JSONB`, remoção de grupo preservando `fase_id`, e rejeição de grupo de outra fase ou competidor de outra `evento_categoria_id` em `tests/Feature/Dominio/CompeticaoConfrontosTest.php`

**Checkpoint**: Motor estrutural de competição (`US4`) validado no PostgreSQL.

---

## Phase 7: User Story 5 - Ocorrências Disciplinares, Protestos e Vínculo de Contas de Acesso (Priority: P2)

**Goal**: Persistir ocorrências disciplinares/protestos vinculadas ao evento e estender `users` com perfil operacional, status ativo e vínculo opcional 1:1 com `pessoas`.

**Independent Test**: Executar `php artisan test --compact tests/Feature/Dominio/OcorrenciasAcessoTest.php` validando os 6 tipos de ocorrência, `jogos_suspensao >= 0`, contas com e sem pessoa, bloqueio de segunda conta para a mesma pessoa e `ON DELETE SET NULL` ao remover pessoa.

### Implementation for User Story 5

- [X] T078 [P] [US5] Criar migration de extensão da tabela `users` em `database/migrations/2026_01_01_000019_add_dominio_fields_to_users_table.php` implementando `User.pessoa_id`, `User.perfil` e `User.ativo` conforme `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T079 [P] [US5] Criar migration da tabela `ocorrencias` em `database/migrations/2026_01_01_000020_create_ocorrencias_table.php` implementando `Ocorrencia.evento_id`, `Ocorrencia.confronto_id`, `Ocorrencia.competidor_id`, `Ocorrencia.pessoa_delegacao_id`, `Ocorrencia.autor_registro_id`, `Ocorrencia.tipo`, `Ocorrencia.descricao`, `Ocorrencia.registrada_em`, `Ocorrencia.jogos_suspensao`, `Ocorrencia.decisao_comissao` e `Ocorrencia.julgada_em` conforme `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T080 [P] [US5] Atualizar model `User` com `#[Fillable]` (`pessoa_id`, `perfil`, `ativo`), casts (`PerfilUsuario`, `boolean`) e relacionamento `pessoa()` em `app/Models/User.php` conforme `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T081 [P] [US5] Criar model `Ocorrencia` (`#[Table('ocorrencias')]`) com relacionamentos e casts em `app/Models/Ocorrencia.php` conforme `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T082 [P] [US5] Atualizar `UserFactory` (estados `administrador()`, `secretaria()`, `chefeComissao()`, `auxiliarComissao()`, `mesario()`, `chefeDelegacao()`, `comPessoa()`) em `database/factories/UserFactory.php`
- [X] T083 [P] [US5] Criar `OcorrenciaFactory` em `database/factories/OcorrenciaFactory.php`

### Tests for User Story 5

- [X] T084 [US5] Criar testes Feature validando ocorrências disciplinares/protestos (`jogos_suspensao >= 0`, tipos permitidos) e contas de acesso (`User.perfil`, `User.pessoa_id` único/opcional e `ON DELETE SET NULL`) em `tests/Feature/Dominio/OcorrenciasAcessoTest.php`

**Checkpoint**: Todas as 19 tabelas/Models do domínio + acesso implementadas e validadas (`US1`–`US5`).

---

## Phase 8: User Story 6 - Carga Inicial Oficial JIFMS 2026 e Prontidão Operacional (Priority: P3)

**Goal**: Fornecer seeders idempotentes com os 10 campi oficiais do IFMS, as 10 modalidades/11 categorias, a edição JIFMS Campo Grande 2026 com as 22 `eventos_categorias` (limites Art. 12 e W.O. Art. 17 § 5º-A) e a conta inicial de Administrador.

**Independent Test**: Executar `php artisan test --compact tests/Feature/Dominio/CargaInicialJifms2026Test.php` confirmando contagens exatas após 1ª e 2ª execução dos seeders (idempotência de 100%) e configuração `pt_BR` / `America/Campo_Grande`.

### Implementation for User Story 6

- [X] T085 [P] [US6] Criar `CampusSeeder` idempotente com os 10 campi oficiais do IFMS em `database/seeders/CampusSeeder.php` conforme matriz da Seção 5.1 de `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T086 [P] [US6] Criar `ModalidadeCategoriaSeeder` idempotente com as 10 modalidades e 11 categorias em `database/seeders/ModalidadeCategoriaSeeder.php` conforme matriz da Seção 5.2 de `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T087 [P] [US6] Criar `UsuarioAdminSeeder` idempotente com a conta inicial de Administrador (`PerfilUsuario::Administrador`) em `database/seeders/UsuarioAdminSeeder.php` conforme `specs/001-fundacao-dominio-jifms/research.md`
- [X] T088 [US6] Criar `EventoJifms2026Seeder` idempotente com a edição JIFMS Campo Grande 2026 e as 22 `eventos_categorias` (Masculino e Feminino) em `database/seeders/EventoJifms2026Seeder.php` conforme Seções 5.2 e 5.3 de `specs/001-fundacao-dominio-jifms/data-model.md` (depende de T085, T086)
- [X] T089 [US6] Atualizar `DatabaseSeeder` para orquestrar `CampusSeeder`, `ModalidadeCategoriaSeeder`, `EventoJifms2026Seeder` e `UsuarioAdminSeeder` em `database/seeders/DatabaseSeeder.php` (depende de T085–T088)

### Tests for User Story 6

- [X] T090 [US6] Criar testes Feature validando localização/fuso, contagens exatas da carga inicial (10 campi, 1 edição sede CG, 10 modalidades, 11 categorias, 22 `eventos_categorias`, limites Art. 12 e W.O. Art. 17 § 5º-A, 1 admin) e idempotência ao executar `DatabaseSeeder` duas vezes em `tests/Feature/Dominio/CargaInicialJifms2026Test.php`

**Checkpoint**: Carga oficial JIFMS 2026 e todas as 6 User Stories concluídas.

---

## Phase 9: Polish & Cross-Cutting Concerns

**Purpose**: Revisão final de relacionamentos cruzados, validação ponta a ponta do `quickstart.md` e portões obrigatórios da Constituição.

- [X] T091 Auditar e completar relacionamentos inversos entre todos os 19 Models em `app/Models/` (`Campus`, `Evento`, `Pessoa`, `User`, `Delegacao`, `EventoCategoria`, `Competidor`, `Confronto`) contra `specs/001-fundacao-dominio-jifms/data-model.md`
- [X] T092 Executar validação ponta a ponta de `php artisan migrate:fresh --seed` e segunda execução de `php artisan db:seed` no banco `jifms` conforme `specs/001-fundacao-dominio-jifms/quickstart.md`
- [X] T093 Executar a suíte completa `php artisan test --compact` contra `jifms_testing` e confirmar que os dados de desenvolvimento em `jifms` permanecem inalterados
- [X] T094 Executar `vendor/bin/pint --dirty --format agent` e confirmar zero pendências de formatação em todos os arquivos PHP criados/modificados

---

## Dependencies & Execution Order

### Phase Dependencies

- **Phase 1 (Setup)**: Sem dependências — inicia imediatamente.
- **Phase 2 (Foundational — 15 Enums)**: Depende de Phase 1 (ou pode iniciar em paralelo com T003/T004) — **BLOQUEIA** todas as User Stories.
- **Phase 3 (US1 — Base Institucional)**: Depende de Phase 2.
- **Phase 4 (US2 — Delegações, Elegibilidade e Documentos)**: Depende de US1 (`campi`, `eventos`, `pessoas`).
- **Phase 5 (US3 — Modalidades, Categorias e Competidores)**: Depende de US1 (`eventos`) e US2 (`delegacoes`, `pessoas_delegacoes`).
- **Phase 6 (US4 — Fases, Grupos e Confrontos)**: Depende de US3 (`eventos_categorias`, `competidores`).
- **Phase 7 (US5 — Ocorrências e Acesso)**: `users` depende de US1 (`pessoas`); `ocorrencias` depende de US1 (`eventos`, `pessoas`), US2 (`pessoas_delegacoes`), US3 (`competidores`) e US4 (`confrontos`).
- **Phase 8 (US6 — Carga Inicial JIFMS 2026)**: Depende de US1 (`Campus`, `Evento`), US3 (`Modalidade`, `Categoria`, `EventoCategoria`) e US5 (`User`).
- **Phase 9 (Polish)**: Depende de todas as fases anteriores concluídas.

### Parallel Opportunities

- **Phase 1**: `T003` e `T004` em paralelo após/junto de `T001`–`T002`.
- **Phase 2**: Todos os 15 Enums (`T005`–`T019`) totalmente paralelizáveis.
- **Dentro de cada User Story**:
  - Migrations seguem ordem sequencial de FK, mas todos os **Models** e **Factories** da mesma story podem ser gerados em paralelo (`[P]`).
  - Em `US5`: `T078` e `T079` (migrations independentes `users` e `ocorrencias`), `T080`–`T083` (Models e Factories) rodam em paralelo.
  - Em `US6`: `T085`, `T086` e `T087` (`CampusSeeder`, `ModalidadeCategoriaSeeder`, `UsuarioAdminSeeder`) rodam em paralelo antes de `T088`.

---

## Parallel Example: Phase 2 (Enums) & User Story 3 (Models/Factories)

```bash
# Phase 2 — Criar todos os Enums em paralelo:
T005 app/Enums/PerfilUsuario.php
T006 app/Enums/EtapaEvento.php
...
T019 app/Enums/TipoOcorrencia.php

# User Story 3 — Após migrations T043–T048, criar Models e Factories em paralelo:
T049 app/Models/Modalidade.php        | T055 database/factories/ModalidadeFactory.php
T050 app/Models/Categoria.php         | T056 database/factories/CategoriaFactory.php
T051 app/Models/EventoCategoria.php   | T057 database/factories/EventoCategoriaFactory.php
T052 app/Models/DelegacaoCategoria.php| T058 database/factories/DelegacaoCategoriaFactory.php
T053 app/Models/Competidor.php        | T059 database/factories/CompetidorFactory.php
T054 app/Models/PessoaCompetidor.php  | T060 database/factories/PessoaCompetidorFactory.php
```

---

## Implementation Strategy

### MVP First (User Story 1)

1. Concluir Phase 1 (Setup PostgreSQL `jifms_testing` + `pt_BR`/`America/Campo_Grande`) e Phase 2 (15 Enums).
2. Concluir Phase 3 (`US1` — `campi`, `eventos`, `pessoas`, `comissao_organizadora`).
3. **PARAR e VALIDAR**: rodar `php artisan test --compact tests/Feature/Dominio/BaseInstitucionalTest.php` para comprovar a fundação ponta a ponta no PostgreSQL 16.

### Incremental Delivery

1. Setup + Enums → Base pronta.
2. `US1` → Validar `BaseInstitucionalTest.php` (MVP!).
3. `US2` → Validar `DelegacoesElegibilidadeTest.php`.
4. `US3` → Validar `ModalidadesCompetidoresTest.php`.
5. `US4` → Validar `CompeticaoConfrontosTest.php`.
6. `US5` → Validar `OcorrenciasAcessoTest.php`.
7. `US6` → Validar `CargaInicialJifms2026Test.php`.
8. Phase 9 (Polish) → `migrate:fresh --seed`, `db:seed` (2ª vez), `php artisan test --compact`, `vendor/bin/pint --dirty --format agent`.

---

## Notes

- Usar `php artisan make:... --no-interaction` para criação de migrations, models, factories, seeders e testes, conforme `CLAUDE.md`.
- Prefixo de timestamp das migrations (`2026_01_01_000001` a `000020`) garante ordem determinística das FKs compostas no PostgreSQL; se gerado via Artisan, preservar estritamente a sequência numérica da ordem de dependência.
- Cada tarefa de migration cita explicitamente os campos definidos em `specs/001-fundacao-dominio-jifms/data-model.md` sem duplicar prosa de constraints; consulte `data-model.md` durante a implementação para os valores exatos de cada `CHECK`, `UNIQUE`, índice e FK composta.
