# Data Model: Fundação Operacional e Domínio JIFMS 2026

**Feature**: `001-fundacao-dominio-jifms` | **Date**: 2026-12-16 | **Spec**: [spec.md](spec.md)

---

## 1. Visão Geral das Entidades e Dependências

```mermaid
erDiagram
    campi ||--o{ eventos : "sedia"
    campi ||--o{ delegacoes : "participa"
    eventos ||--o{ comissao_organizadora : "designa"
    eventos ||--o{ delegacoes : "possui"
    eventos ||--o{ eventos_categorias : "habilita"
    eventos ||--o{ ocorrencias : "registra"
    pessoas ||--o| users : "acessa"
    pessoas ||--o{ comissao_organizadora : "integra"
    pessoas ||--o{ pessoas_delegacoes : "vincula"
    pessoas ||--o{ documentos : "envia"
    delegacoes ||--o{ pessoas_delegacoes : "compoe"
    delegacoes ||--o{ documentos : "anexa"
    pessoas_delegacoes ||--o{ documentos : "comprova"
    modalidades ||--o{ categorias : "subdivide"
    categorias ||--o{ eventos_categorias : "configura"
    delegacoes ||--o{ delegacoes_categorias : "inscreve"
    eventos_categorias ||--o{ delegacoes_categorias : "recebe"
    delegacoes_categorias ||--o{ competidores : "gera"
    competidores ||--o{ pessoas_competidores : "escala"
    pessoas_delegacoes ||--o{ pessoas_competidores : "atua"
    eventos_categorias ||--o{ fases_competicao : "organiza"
    fases_competicao ||--o{ grupos : "agrupa"
    fases_competicao ||--o{ confrontos : "agenda"
    grupos ||--o{ grupos_competidores : "classifica"
    competidores ||--o{ grupos_competidores : "disputa"
    grupos |o--o{ confrontos : "contexto"
    confrontos ||--o{ confrontos_competidores : "registra"
    competidores ||--o{ confrontos_competidores : "enfrenta"
```

---

## 2. Catálogo dos 15 PHP Backed Enums (`app/Enums/`)

Todos os Enums são `enum <Nome>: string` com chaves em `TitleCase`, método `label(): string` em `pt-BR` e método estático `values(): array` usado pelas constraints `CHECK` das migrations.

| # | Enum (`app/Enums/`) | Chaves (`TitleCase`) → Valores no Banco (`UPPER_SNAKE_CASE`) |
|---|---|---|
| 1 | `PerfilUsuario` | `Administrador` (`ADMINISTRADOR`), `Secretaria` (`SECRETARIA`), `ChefeComissao` (`CHEFE_COMISSAO`), `AuxiliarComissao` (`AUXILIAR_COMISSAO`), `Mesario` (`MESARIO`), `ChefeDelegacao` (`CHEFE_DELEGACAO`) |
| 2 | `EtapaEvento` | `Intracampus` (`INTRACAMPUS`), `Estadual` (`ESTADUAL`), `Regional` (`REGIONAL`), `Nacional` (`NACIONAL`) |
| 3 | `TipoComissao` | `CoordenacaoGeral` (`COORDENACAO_GERAL`), `Desportos` (`DESPORTOS`), `Disciplinar` (`DISCIPLINAR`), `RecursosMateriais` (`RECURSOS_MATERIAIS`), `ComunicacaoMarketing` (`COMUNICACAO_MARKETING`), `CerimonialCultura` (`CERIMONIAL_CULTURA`), `InfraestruturaLogistica` (`INFRAESTRUTURA_LOGISTICA`), `Saude` (`SAUDE`) |
| 4 | `PapelComissao` | `Presidente` (`PRESIDENTE`), `Membro` (`MEMBRO`), `AssessorTerceirizado` (`ASSESSOR_TERCEIRIZADO`) |
| 5 | `TipoParticipacaoDelegacao` | `EstudanteAtleta` (`ESTUDANTE_ATLETA`), `ChefeDelegacao` (`CHEFE_DELEGACAO`), `ServidorEdFisica` (`SERVIDOR_ED_FISICA`), `ServidorOutro` (`SERVIDOR_OUTRO`), `DocenteExterno` (`DOCENTE_EXTERNO`) |
| 6 | `ModalidadeEnsino` | `Presencial` (`PRESENCIAL`), `Ead` (`EAD`), `Fic` (`FIC`) |
| 7 | `NivelCurso` | `TecnicoIntegrado` (`TECNICO_INTEGRADO`), `TecnicoIntegradoEja` (`TECNICO_INTEGRADO_EJA`), `TecnicoConcomitante` (`TECNICO_CONCOMITANTE`), `TecnicoSubsequente` (`TECNICO_SUBSEQUENTE`), `Superior` (`SUPERIOR`), `PosGraduacao` (`POS_GRADUACAO`) |
| 8 | `StatusInscricao` | `Pendente` (`PENDENTE`), `Ratificada` (`RATIFICADA`), `Irregular` (`IRREGULAR`), `Excluida` (`EXCLUIDA`), `Substituida` (`SUBSTITUIDA`) |
| 9 | `TipoDocumento` | `RgOuEquivalente` (`RG_OU_EQUIVALENTE`), `Foto3x4` (`FOTO_3X4`), `BoletimFrequencia` (`BOLETIM_FREQUENCIA`), `ComprovanteMatricula` (`COMPROVANTE_MATRICULA`), `DeclaracaoRegularidadeAnexoI` (`DECLARACAO_REGULARIDADE_ANEXO_I`), `AutorizacaoDirgeServidor` (`AUTORIZACAO_DIRGE_SERVIDOR`), `ComprovanteVinculoProjeto` (`COMPROVANTE_VINCULO_PROJETO`), `TermoUnicoResponsaveis` (`TERMO_UNICO_RESPONSAVEIS`), `DeclaracaoSubstituicaoExclusao` (`DECLARACAO_SUBSTITUICAO_EXCLUSAO`), `DeclaracaoRealocacao` (`DECLARACAO_REALOCACAO`) |
| 10 | `StatusDocumento` | `Enviado` (`ENVIADO`), `Aprovado` (`APROVADO`), `Rejeitado` (`REJEITADO`) |
| 11 | `GeneroNaipe` | `Masculino` (`MASCULINO`), `Feminino` (`FEMININO`), `Misto` (`MISTO`) |
| 12 | `FuncaoCompetidor` | `Titular` (`TITULAR`), `Suplente` (`SUPLENTE`), `Tecnico` (`TECNICO`) |
| 13 | `TipoFase` | `RodizioSimples` (`RODIZIO_SIMPLES`), `FaseGrupos` (`FASE_GRUPOS`), `JogoExtra` (`JOGO_EXTRA`), `QuartasFinal` (`QUARTAS_FINAL`), `Semifinal` (`SEMIFINAL`), `Final` (`FINAL`), `ProvaUnica` (`PROVA_UNICA`) |
| 14 | `StatusConfronto` | `Agendado` (`AGENDADO`), `EmAndamento` (`EM_ANDAMENTO`), `Encerrado` (`ENCERRADO`), `Wo` (`WO`), `Cancelado` (`CANCELADO`) |
| 15 | `TipoOcorrencia` | `Expulsao` (`EXPULSAO`), `PenalidadeDisciplinar` (`PENALIDADE_DISCIPLINAR`), `Protesto` (`PROTESTO`), `InscricaoIrregular` (`INSCRICAO_IRREGULAR`), `AusenciaResponsavel` (`AUSENCIA_RESPONSAVEL`), `WoIniciativaEquipe` (`WO_INICIATIVA_EQUIPE`) |

---

## 3. Especificação das Tabelas e Models (Ordem de Dependência das Migrations)

Todas as tabelas de domínio usam `id` (`BIGSERIAL PRIMARY KEY`) e `timestampsTz()` (`created_at`, `updated_at` em `TIMESTAMPTZ`), além dos campos temporais específicos do regulamento.

### Grupo 1 — Base Institucional, Pessoas, Acesso e Comissão Organizadora

#### 1.1 `campi` — Model `App\Models\Campus` (`#[Table('campi')]`)
- **Colunas**:
  - `id` (`BIGSERIAL PK`)
  - `sigla` (`VARCHAR(20) NOT NULL UNIQUE`)
  - `nome` (`VARCHAR(150) NOT NULL`)
  - `cidade` (`VARCHAR(100) NOT NULL`)
  - `instituicao` (`VARCHAR(100) NOT NULL DEFAULT 'IFMS'`)
  - `ativo` (`BOOLEAN NOT NULL DEFAULT TRUE`)
  - `created_at`, `updated_at` (`TIMESTAMPTZ`)
- **Relacionamentos**: `eventosSediados(): HasMany(Evento, 'campus_sede_id')`, `delegacoes(): HasMany(Delegacao, 'campus_id')`.

#### 1.2 `eventos` — Model `App\Models\Evento` (`#[Table('eventos')]`)
- **Colunas**:
  - `id` (`BIGSERIAL PK`)
  - `nome` (`VARCHAR(200) NOT NULL`)
  - `ano` (`SMALLINT NOT NULL`)
  - `etapa` (`VARCHAR(30) NOT NULL DEFAULT 'ESTADUAL'`) → cast `EtapaEvento`
  - `campus_sede_id` (`BIGINT NOT NULL REFERENCES campi(id) ON DELETE RESTRICT`)
  - `data_inicio_evento` (`DATE NOT NULL`)
  - `data_fim_evento` (`DATE NOT NULL`)
  - `data_inicio_inscricao` (`TIMESTAMPTZ NOT NULL`)
  - `data_fim_inscricao` (`TIMESTAMPTZ NOT NULL`)
  - `data_limite_realocacao` (`TIMESTAMPTZ NOT NULL`)
  - `ano_nascimento_minimo` (`SMALLINT NOT NULL`)
  - `limite_cat_individual` (`SMALLINT NOT NULL DEFAULT 2`)
  - `limite_cat_coletiva` (`SMALLINT NOT NULL DEFAULT 2`)
  - `limite_atletas_delegacao` (`SMALLINT NOT NULL DEFAULT 30`)
  - `min_servidores_delegacao` (`SMALLINT NOT NULL DEFAULT 2`)
  - `prazo_max_boletim_dias` (`SMALLINT NOT NULL DEFAULT 30`)
  - `created_at`, `updated_at` (`TIMESTAMPTZ`)
- **CHECK Constraints**:
  - `chk_eventos_ano`: `ano >= 2000`
  - `chk_eventos_etapa`: `etapa IN ('INTRACAMPUS', 'ESTADUAL', 'REGIONAL', 'NACIONAL')`
  - `chk_eventos_limites`: `limite_cat_individual > 0 AND limite_cat_coletiva > 0 AND limite_atletas_delegacao > 0 AND min_servidores_delegacao >= 0 AND prazo_max_boletim_dias > 0`
  - `chk_eventos_datas`: `data_fim_evento >= data_inicio_evento AND data_fim_inscricao >= data_inicio_inscricao AND data_limite_realocacao >= data_fim_inscricao`
- **Relacionamentos**: `campusSede(): BelongsTo(Campus, 'campus_sede_id')`, `membrosComissao(): HasMany(ComissaoOrganizadora)`, `delegacoes(): HasMany(Delegacao)`, `eventosCategorias(): HasMany(EventoCategoria)`, `ocorrencias(): HasMany(Ocorrencia)`.

#### 1.3 `pessoas` — Model `App\Models\Pessoa` (`#[Table('pessoas')]`)
- **Colunas**:
  - `id` (`BIGSERIAL PK`)
  - `nome_completo` (`VARCHAR(200) NOT NULL`)
  - `cpf` (`CHAR(11) NOT NULL UNIQUE`)
  - `rg` (`VARCHAR(30) NULL`)
  - `data_nascimento` (`DATE NOT NULL`)
  - `email` (`VARCHAR(180) NULL`)
  - `telefone` (`VARCHAR(30) NULL`)
  - `created_at`, `updated_at` (`TIMESTAMPTZ`)
- **CHECK Constraints**:
  - `chk_pessoas_cpf_digitos`: `cpf ~ '^[0-9]{11}$'`
- **Relacionamentos**: `usuario(): HasOne(User, 'pessoa_id')`, `participacoesComissao(): HasMany(ComissaoOrganizadora)`, `participacoesDelegacoes(): HasMany(PessoaDelegacao)`, `documentos(): HasMany(Documento)`.

#### 1.4 Alteração em `users` — Model `App\Models\User`
- **Novas colunas**:
  - `pessoa_id` (`BIGINT NULL UNIQUE REFERENCES pessoas(id) ON DELETE SET NULL`)
  - `perfil` (`VARCHAR(40) NOT NULL DEFAULT 'MESARIO'`) → cast `PerfilUsuario`
  - `ativo` (`BOOLEAN NOT NULL DEFAULT TRUE`)
- **CHECK Constraints**:
  - `chk_users_perfil`: `perfil IN ('ADMINISTRADOR', 'SECRETARIA', 'CHEFE_COMISSAO', 'AUXILIAR_COMISSAO', 'MESARIO', 'CHEFE_DELEGACAO')`
- **Relacionamentos**: `pessoa(): BelongsTo(Pessoa, 'pessoa_id')`.

#### 1.5 `comissao_organizadora` — Model `App\Models\ComissaoOrganizadora` (`#[Table('comissao_organizadora')]`)
- **Colunas**:
  - `id` (`BIGSERIAL PK`)
  - `evento_id` (`BIGINT NOT NULL REFERENCES eventos(id) ON DELETE CASCADE`)
  - `pessoa_id` (`BIGINT NOT NULL REFERENCES pessoas(id) ON DELETE RESTRICT`)
  - `comissao` (`VARCHAR(40) NOT NULL`) → cast `TipoComissao`
  - `papel` (`VARCHAR(30) NOT NULL DEFAULT 'MEMBRO'`) → cast `PapelComissao`
  - `numero_portaria` (`VARCHAR(60) NULL`)
  - `created_at`, `updated_at` (`TIMESTAMPTZ`)
- **UNIQUE**: `(evento_id, pessoa_id, comissao)`.
- **CHECK Constraints**: `chk_comissao_tipo` (`TipoComissao`), `chk_comissao_papel` (`PapelComissao`).
- **Relacionamentos**: `evento(): BelongsTo(Evento)`, `pessoa(): BelongsTo(Pessoa)`.

---

### Grupo 2 — Delegações, Participantes e Documentos

#### 2.1 `delegacoes` — Model `App\Models\Delegacao` (`#[Table('delegacoes')]`)
- **Colunas**:
  - `id` (`BIGSERIAL PK`)
  - `evento_id` (`BIGINT NOT NULL REFERENCES eventos(id) ON DELETE CASCADE`)
  - `campus_id` (`BIGINT NOT NULL REFERENCES campi(id) ON DELETE RESTRICT`)
  - `limite_atletas` (`SMALLINT NULL`) — `NULL` indica ilimitado (campus sede)
  - `ratificada_em` (`TIMESTAMPTZ NULL`)
  - `created_at`, `updated_at` (`TIMESTAMPTZ`)
- **UNIQUE**: `(evento_id, campus_id)`, `(id, evento_id)`.
- **CHECK**: `chk_delegacoes_limite`: `limite_atletas IS NULL OR limite_atletas > 0`.
- **Índice**: `idx_delegacoes_evento` em `(evento_id)`.
- **Relacionamentos**: `evento(): BelongsTo(Evento)`, `campus(): BelongsTo(Campus)`, `participantes(): HasMany(PessoaDelegacao)`, `documentos(): HasMany(Documento)`, `inscricoesCategorias(): HasMany(DelegacaoCategoria)`, `competidores(): HasMany(Competidor)`.

#### 2.2 `pessoas_delegacoes` — Model `App\Models\PessoaDelegacao` (`#[Table('pessoas_delegacoes')]`)
- **Colunas**:
  - `id` (`BIGSERIAL PK`)
  - `delegacao_id` (`BIGINT NOT NULL REFERENCES delegacoes(id) ON DELETE CASCADE`)
  - `pessoa_id` (`BIGINT NOT NULL REFERENCES pessoas(id) ON DELETE RESTRICT`)
  - `tipo_participacao` (`VARCHAR(30) NOT NULL`) → cast `TipoParticipacaoDelegacao`
  - `status_inscricao` (`VARCHAR(20) NOT NULL DEFAULT 'PENDENTE'`) → cast `StatusInscricao`
  - `cracha_liberado` (`BOOLEAN NOT NULL DEFAULT FALSE`)
  - `matricula` (`VARCHAR(40) NULL`)
  - `curso` (`VARCHAR(150) NULL`)
  - `nivel_curso` (`VARCHAR(40) NULL`) → cast `NivelCurso`
  - `modalidade_ensino` (`VARCHAR(20) NULL`) → cast `ModalidadeEnsino`
  - `periodo_semestre` (`VARCHAR(40) NULL`)
  - `matricula_ativa` (`BOOLEAN NULL`)
  - `percentual_frequencia` (`NUMERIC(5,2) NULL`)
  - `siape` (`VARCHAR(20) NULL`)
  - `projeto_vinculo` (`VARCHAR(200) NULL`)
  - `inscrito_em` (`TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP`)
  - `created_at`, `updated_at` (`TIMESTAMPTZ`)
- **UNIQUE**: `(delegacao_id, pessoa_id)`, `(id, delegacao_id)`.
- **CHECK Constraints**:
  - `chk_pd_tipo_participacao`, `chk_pd_status_inscricao`, `chk_pd_nivel_curso` (`IS NULL OR IN (...)`), `chk_pd_modalidade_ensino` (`IS NULL OR IN (...)`)
  - `chk_pd_frequencia_faixa`: `percentual_frequencia IS NULL OR (percentual_frequencia >= 0 AND percentual_frequencia <= 100)`
  - `chk_elegibilidade_estudante`: `tipo_participacao <> 'ESTUDANTE_ATLETA' OR (matricula IS NOT NULL AND curso IS NOT NULL AND nivel_curso IS NOT NULL AND modalidade_ensino = 'PRESENCIAL' AND matricula_ativa IS TRUE AND percentual_frequencia >= 75.00)`
- **Índice**: `idx_pessoas_deleg_delegacao` em `(delegacao_id, tipo_participacao)`.
- **Relacionamentos**: `delegacao(): BelongsTo(Delegacao)`, `pessoa(): BelongsTo(Pessoa)`, `documentos(): HasMany(Documento)`, `participacoesCompetidores(): HasMany(PessoaCompetidor)`, `ocorrencias(): HasMany(Ocorrencia)`.

#### 2.3 `documentos` — Model `App\Models\Documento` (`#[Table('documentos')]`)
- **Colunas**:
  - `id` (`BIGSERIAL PK`)
  - `tipo` (`VARCHAR(50) NOT NULL`) → cast `TipoDocumento`
  - `arquivo_url` (`TEXT NOT NULL`)
  - `data_emissao` (`DATE NULL`)
  - `status_validacao` (`VARCHAR(20) NOT NULL DEFAULT 'ENVIADO'`) → cast `StatusDocumento`
  - `observacao_validacao` (`TEXT NULL`)
  - `enviado_em` (`TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP`)
  - `pessoa_id` (`BIGINT NULL REFERENCES pessoas(id) ON DELETE CASCADE`)
  - `pessoa_delegacao_id` (`BIGINT NULL REFERENCES pessoas_delegacoes(id) ON DELETE CASCADE`)
  - `delegacao_id` (`BIGINT NULL REFERENCES delegacoes(id) ON DELETE CASCADE`)
  - `created_at`, `updated_at` (`TIMESTAMPTZ`)
- **CHECK Constraints**:
  - `chk_documentos_tipo`, `chk_documentos_status`
  - `chk_documento_tem_contexto`: `pessoa_id IS NOT NULL OR pessoa_delegacao_id IS NOT NULL OR delegacao_id IS NOT NULL`
- **Índices**: `idx_documentos_pessoa_deleg` em `(pessoa_delegacao_id, tipo)`, `idx_documentos_delegacao` em `(delegacao_id, tipo)`.
- **Relacionamentos**: `pessoa(): BelongsTo(Pessoa)`, `pessoaDelegacao(): BelongsTo(PessoaDelegacao)`, `delegacao(): BelongsTo(Delegacao)`.

---

### Grupo 3 — Modalidades, Categorias, Inscrições e Competidores

#### 3.1 `modalidades` — Model `App\Models\Modalidade` (`#[Table('modalidades')]`)
- **Colunas**: `id`, `nome` (`VARCHAR(100) NOT NULL UNIQUE`), `is_individual` (`BOOLEAN NOT NULL`), `timestampsTz()`.
- **Relacionamentos**: `categorias(): HasMany(Categoria)`.

#### 3.2 `categorias` — Model `App\Models\Categoria` (`#[Table('categorias')]`)
- **Colunas**: `id`, `modalidade_id` (`BIGINT NOT NULL REFERENCES modalidades(id) ON DELETE RESTRICT`), `nome` (`VARCHAR(120) NOT NULL`), `por_equipe` (`BOOLEAN NOT NULL DEFAULT FALSE`), `timestampsTz()`.
- **UNIQUE**: `(modalidade_id, nome)`.
- **Relacionamentos**: `modalidade(): BelongsTo(Modalidade)`, `eventosCategorias(): HasMany(EventoCategoria)`.

#### 3.3 `eventos_categorias` — Model `App\Models\EventoCategoria` (`#[Table('eventos_categorias')]`)
- **Colunas**:
  - `id` (`BIGSERIAL PK`)
  - `evento_id` (`BIGINT NOT NULL REFERENCES eventos(id) ON DELETE CASCADE`)
  - `categoria_id` (`BIGINT NOT NULL REFERENCES categorias(id) ON DELETE RESTRICT`)
  - `genero` (`VARCHAR(20) NOT NULL`) → cast `GeneroNaipe`
  - `max_inscritos_delegacao` (`SMALLINT NOT NULL`)
  - `min_atletas_jogo` (`SMALLINT NOT NULL DEFAULT 1`)
  - `num_suplentes` (`SMALLINT NOT NULL DEFAULT 0`)
  - `min_delegacoes` (`SMALLINT NOT NULL DEFAULT 3`)
  - `placar_wo_vencedor` (`SMALLINT NOT NULL DEFAULT 1`)
  - `placar_wo_perdedor` (`SMALLINT NOT NULL DEFAULT 0`)
  - `created_at`, `updated_at` (`TIMESTAMPTZ`)
- **UNIQUE**: `(evento_id, categoria_id, genero)`, `(id, evento_id)`.
- **CHECK**: `chk_ec_genero`, `chk_ec_limites` (`max_inscritos_delegacao > 0 AND min_atletas_jogo > 0 AND num_suplentes >= 0 AND min_delegacoes >= 1`).
- **Índice**: `idx_eventos_cat_evento` em `(evento_id)`.
- **Relacionamentos**: `evento(): BelongsTo(Evento)`, `categoria(): BelongsTo(Categoria)`, `delegacoesCategorias(): HasMany(DelegacaoCategoria)`, `competidores(): HasMany(Competidor)`, `fases(): HasMany(FaseCompeticao)`.

#### 3.4 `delegacoes_categorias` — Model `App\Models\DelegacaoCategoria` (`#[Table('delegacoes_categorias')]`)
- **Colunas**: `id`, `evento_id`, `delegacao_id`, `evento_categoria_id`, `status` (`VARCHAR(20) NOT NULL DEFAULT 'PENDENTE'` → `StatusInscricao`), `inscrita_em` (`TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP`), `timestampsTz()`.
- **UNIQUE**: `(delegacao_id, evento_categoria_id)`, `(id, delegacao_id, evento_categoria_id)`.
- **FKs Compostas**:
  - `fk_dc_delegacao`: `(delegacao_id, evento_id) REFERENCES delegacoes(id, evento_id) ON DELETE CASCADE`
  - `fk_dc_evento_categoria`: `(evento_categoria_id, evento_id) REFERENCES eventos_categorias(id, evento_id) ON DELETE CASCADE`
- **CHECK**: `chk_dc_status` (`StatusInscricao`).
- **Relacionamentos**: `evento(): BelongsTo(Evento)`, `delegacao(): BelongsTo(Delegacao)`, `eventoCategoria(): BelongsTo(EventoCategoria)`, `competidores(): HasMany(Competidor)`.

#### 3.5 `competidores` — Model `App\Models\Competidor` (`#[Table('competidores')]`)
- **Colunas**: `id`, `delegacao_categoria_id`, `delegacao_id`, `evento_categoria_id`, `nome_exibicao` (`VARCHAR(150) NOT NULL`), `colocacao_final` (`SMALLINT NULL`), `desclassificado` (`BOOLEAN NOT NULL DEFAULT FALSE`), `timestampsTz()`.
- **UNIQUE**: `(id, evento_categoria_id)`, `(id, delegacao_id)`.
- **FK Composta**:
  - `fk_comp_dc`: `(delegacao_categoria_id, delegacao_id, evento_categoria_id) REFERENCES delegacoes_categorias(id, delegacao_id, evento_categoria_id) ON DELETE CASCADE`
- **CHECK**: `chk_comp_colocacao`: `colocacao_final IS NULL OR colocacao_final > 0`.
- **Índice**: `idx_competidores_ev_cat` em `(evento_categoria_id)`.
- **Relacionamentos**: `delegacaoCategoria(): BelongsTo(DelegacaoCategoria)`, `delegacao(): BelongsTo(Delegacao)`, `eventoCategoria(): BelongsTo(EventoCategoria)`, `integrantes(): HasMany(PessoaCompetidor)`, `participacoesGrupos(): HasMany(GrupoCompetidor)`, `resultadosConfrontos(): HasMany(ConfrontoCompetidor)`, `ocorrencias(): HasMany(Ocorrencia)`.

#### 3.6 `pessoas_competidores` — Model `App\Models\PessoaCompetidor` (`#[Table('pessoas_competidores')]`)
- **Colunas**: `id`, `competidor_id`, `delegacao_id`, `pessoa_delegacao_id`, `funcao` (`VARCHAR(20) NOT NULL DEFAULT 'TITULAR'` → `FuncaoCompetidor`), `numero_camisa` (`SMALLINT NULL`), `timestampsTz()`.
- **UNIQUE**: `(competidor_id, pessoa_delegacao_id)`.
- **FKs Compostas**:
  - `fk_pc_competidor`: `(competidor_id, delegacao_id) REFERENCES competidores(id, delegacao_id) ON DELETE CASCADE`
  - `fk_pc_pessoa_delegacao`: `(pessoa_delegacao_id, delegacao_id) REFERENCES pessoas_delegacoes(id, delegacao_id) ON DELETE CASCADE`
- **CHECK**: `chk_pc_funcao` (`FuncaoCompetidor`), `chk_pc_numero_camisa` (`numero_camisa IS NULL OR numero_camisa > 0`).
- **Relacionamentos**: `competidor(): BelongsTo(Competidor)`, `delegacao(): BelongsTo(Delegacao)`, `pessoaDelegacao(): BelongsTo(PessoaDelegacao)`.

---

### Grupo 4 — Fases, Grupos, Confrontos e Ocorrências

#### 4.1 `fases_competicao` — Model `App\Models\FaseCompeticao` (`#[Table('fases_competicao')]`)
- **Colunas**: `id`, `evento_categoria_id` (`REFERENCES eventos_categorias(id) ON DELETE CASCADE`), `nome` (`VARCHAR(100) NOT NULL`), `tipo` (`VARCHAR(30) NOT NULL` → `TipoFase`), `ordem` (`SMALLINT NOT NULL`), `timestampsTz()`.
- **UNIQUE**: `(evento_categoria_id, ordem)`, `(id, evento_categoria_id)`.
- **CHECK**: `chk_fases_tipo` (`TipoFase`), `chk_fases_ordem` (`ordem > 0`).
- **Relacionamentos**: `eventoCategoria(): BelongsTo(EventoCategoria)`, `grupos(): HasMany(Grupo, 'fase_id')`, `confrontos(): HasMany(Confronto, 'fase_id')`.

#### 4.2 `grupos` — Model `App\Models\Grupo` (`#[Table('grupos')]`)
- **Colunas**: `id`, `fase_id`, `evento_categoria_id`, `nome` (`VARCHAR(50) NOT NULL`), `timestampsTz()`.
- **UNIQUE**: `(fase_id, nome)`, `(id, fase_id)`, `(id, evento_categoria_id)`.
- **FK Composta**: `fk_grupo_fase`: `(fase_id, evento_categoria_id) REFERENCES fases_competicao(id, evento_categoria_id) ON DELETE CASCADE`.
- **Relacionamentos**: `fase(): BelongsTo(FaseCompeticao, 'fase_id')`, `eventoCategoria(): BelongsTo(EventoCategoria)`, `participacoes(): HasMany(GrupoCompetidor)`, `confrontos(): HasMany(Confronto)`.

#### 4.3 `grupos_competidores` — Model `App\Models\GrupoCompetidor` (`#[Table('grupos_competidores')]`)
- **Colunas**: `id`, `grupo_id`, `evento_categoria_id`, `competidor_id`, `pontos` (`NUMERIC(8,2) NOT NULL DEFAULT 0`), `indice_tecnico` (`NUMERIC(10,4) NULL`), `classificacao` (`SMALLINT NULL`), `timestampsTz()`.
- **UNIQUE**: `(grupo_id, competidor_id)`.
- **FKs Compostas**:
  - `fk_gc_grupo`: `(grupo_id, evento_categoria_id) REFERENCES grupos(id, evento_categoria_id) ON DELETE CASCADE`
  - `fk_gc_competidor`: `(competidor_id, evento_categoria_id) REFERENCES competidores(id, evento_categoria_id) ON DELETE CASCADE`
- **CHECK**: `chk_gc_classificacao` (`classificacao IS NULL OR classificacao > 0`).
- **Relacionamentos**: `grupo(): BelongsTo(Grupo)`, `eventoCategoria(): BelongsTo(EventoCategoria)`, `competidor(): BelongsTo(Competidor)`.

#### 4.4 `confrontos` — Model `App\Models\Confronto` (`#[Table('confrontos')]`)
- **Colunas**: `id`, `fase_id`, `evento_categoria_id`, `grupo_id` (`BIGINT NULL`), `numero_rodada` (`SMALLINT NULL`), `data_hora_prevista` (`TIMESTAMPTZ NULL`), `data_hora_inicio` (`TIMESTAMPTZ NULL`), `data_hora_fim` (`TIMESTAMPTZ NULL`), `local_disputa` (`VARCHAR(150) NULL`), `status` (`VARCHAR(20) NOT NULL DEFAULT 'AGENDADO'` → `StatusConfronto`), `observacoes_sumula` (`TEXT NULL`), `timestampsTz()`.
- **UNIQUE**: `(id, evento_categoria_id)`.
- **FKs Compostas**:
  - `fk_conf_fase`: `(fase_id, evento_categoria_id) REFERENCES fases_competicao(id, evento_categoria_id) ON DELETE CASCADE`
  - `fk_conf_grupo_mesma_fase`: `FOREIGN KEY (grupo_id, fase_id) REFERENCES grupos(id, fase_id) ON DELETE SET NULL (grupo_id)` *(sintaxe PostgreSQL 15+ preservando `fase_id NOT NULL`)*
- **CHECK**: `chk_conf_status` (`StatusConfronto`), `chk_conf_rodada` (`numero_rodada IS NULL OR numero_rodada > 0`).
- **Índice**: `idx_confrontos_fase_grupo` em `(fase_id, grupo_id)`.
- **Relacionamentos**: `fase(): BelongsTo(FaseCompeticao, 'fase_id')`, `eventoCategoria(): BelongsTo(EventoCategoria)`, `grupo(): BelongsTo(Grupo)`, `resultados(): HasMany(ConfrontoCompetidor)`, `ocorrencias(): HasMany(Ocorrencia)`.

#### 4.5 `confrontos_competidores` — Model `App\Models\ConfrontoCompetidor` (`#[Table('confrontos_competidores')]`)
- **Colunas**: `id`, `confronto_id`, `evento_categoria_id`, `competidor_id`, `placar` (`NUMERIC(10,2) NULL`), `parciais_json` (`JSONB NULL` → cast `array`), `wo` (`BOOLEAN NOT NULL DEFAULT FALSE`), `vencedor` (`BOOLEAN NULL`), `ordem_posicao` (`SMALLINT NULL`), `timestampsTz()`.
- **UNIQUE**: `(confronto_id, competidor_id)`.
- **FKs Compostas**:
  - `fk_cc_confronto`: `(confronto_id, evento_categoria_id) REFERENCES confrontos(id, evento_categoria_id) ON DELETE CASCADE`
  - `fk_cc_competidor`: `(competidor_id, evento_categoria_id) REFERENCES competidores(id, evento_categoria_id) ON DELETE CASCADE`
- **Relacionamentos**: `confronto(): BelongsTo(Confronto)`, `eventoCategoria(): BelongsTo(EventoCategoria)`, `competidor(): BelongsTo(Competidor)`.

#### 4.6 `ocorrencias` — Model `App\Models\Ocorrencia` (`#[Table('ocorrencias')]`)
- **Colunas**:
  - `id` (`BIGSERIAL PK`)
  - `evento_id` (`BIGINT NOT NULL REFERENCES eventos(id) ON DELETE CASCADE`)
  - `confronto_id` (`BIGINT NULL REFERENCES confrontos(id) ON DELETE SET NULL`)
  - `competidor_id` (`BIGINT NULL REFERENCES competidores(id) ON DELETE SET NULL`)
  - `pessoa_delegacao_id` (`BIGINT NULL REFERENCES pessoas_delegacoes(id) ON DELETE SET NULL`)
  - `autor_registro_id` (`BIGINT NULL REFERENCES pessoas(id) ON DELETE SET NULL`)
  - `tipo` (`VARCHAR(40) NOT NULL`) → cast `TipoOcorrencia`
  - `descricao` (`TEXT NOT NULL`)
  - `registrada_em` (`TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP`)
  - `jogos_suspensao` (`SMALLINT NOT NULL DEFAULT 0`)
  - `decisao_comissao` (`TEXT NULL`)
  - `julgada_em` (`TIMESTAMPTZ NULL`)
  - `created_at`, `updated_at` (`TIMESTAMPTZ`)
- **CHECK**: `chk_ocorrencias_tipo` (`TipoOcorrencia`), `chk_ocorrencias_suspensao` (`jogos_suspensao >= 0`).
- **Índice**: `idx_ocorrencias_evento_tipo` em `(evento_id, tipo)`.
- **Relacionamentos**: `evento(): BelongsTo(Evento)`, `confronto(): BelongsTo(Confronto)`, `competidor(): BelongsTo(Competidor)`, `pessoaDelegacao(): BelongsTo(PessoaDelegacao)`, `autorRegistro(): BelongsTo(Pessoa, 'autor_registro_id')`.

---

## 4. Transições de Estado Previstas

- **Inscrição (`StatusInscricao`)**: `PENDENTE` → `RATIFICADA` (congresso técnico) | `IRREGULAR` (desclassificação Art. 24) | `EXCLUIDA` | `SUBSTITUIDA` (Art. 13 § 1º).
- **Documento (`StatusDocumento`)**: `ENVIADO` → `APROVADO` | `REJEITADO` (permite reenvio/novo registro `ENVIADO`).
- **Confronto (`StatusConfronto`)**: `AGENDADO` → `EM_ANDAMENTO` → `ENCERRADO` | `WO` (tolerância 15 min) | `CANCELADO`.

---

## 5. Matriz de Carga Inicial Oficial (Seeders JIFMS 2026)

### 5.1 Campi Oficiais do IFMS (`CampusSeeder` — 10 registros)

| Sigla | Nome | Cidade | Instituição |
|---|---|---|---|
| `AQ` | Campus Aquidauana | Aquidauana | IFMS |
| `CG` | Campus Campo Grande | Campo Grande | IFMS |
| `CB` | Campus Corumbá | Corumbá | IFMS |
| `CX` | Campus Coxim | Coxim | IFMS |
| `DR` | Campus Dourados | Dourados | IFMS |
| `JD` | Campus Jardim | Jardim | IFMS |
| `NV` | Campus Naviraí | Naviraí | IFMS |
| `NA` | Campus Nova Andradina | Nova Andradina | IFMS |
| `PP` | Campus Ponta Porã | Ponta Porã | IFMS |
| `TL` | Campus Três Lagoas | Três Lagoas | IFMS |

### 5.2 Modalidades, Categorias e `eventos_categorias` do JIFMS Campo Grande 2026 (22 registros: Masculino e Feminino)

| Modalidade | Individual? | Categoria | Por Equipe? | Máx. Inscritos / Delegação (Art. 12) | Mín. Atletas Jogo | Mín. Delegações | Placar W.O. (Art. 17 § 5º-A) |
|---|---|---|---|---:|---:|---:|---|
| Atletismo | Sim | Geral | Não | 20 | 1 | 1 | 1 x 0 |
| Vôlei de Praia | Sim | Dupla | Sim | 2 | 2 | 3 | 2 x 0 |
| Tênis de Mesa | Sim | Individual | Não | 2 | 1 | 1 | 1 x 0 |
| Tênis de Mesa | Sim | Equipe | Sim | 3 | 2 | 3 | 1 x 0 |
| Judô | Sim | Geral | Não | 9 | 1 | 1 | 1 x 0 |
| Xadrez | Sim | Geral | Não | 4 | 1 | 1 | 1 x 0 |
| Natação | Sim | Geral | Não | 10 | 1 | 1 | 1 x 0 |
| Basquetebol | Não | Principal | Sim | 10 | 5 | 3 | 20 x 0 |
| Futsal | Não | Principal | Sim | 10 | 5 | 3 | 1 x 0 |
| Handebol | Não | Principal | Sim | 12 | 7 | 3 | 1 x 0 |
| Voleibol | Não | Principal | Sim | 11 | 6 | 3 | 2 x 0 |

### 5.3 Edição JIFMS Campo Grande 2026 (`EventoJifms2026Seeder`)

- **Nome**: `JIFMS Campo Grande 2026`
- **Ano**: `2026` | **Etapa**: `ESTADUAL` | **Campus Sede**: `CG`
- **Evento**: `2026-05-26` a `2026-05-30`
- **Inscrições**: `2026-05-01 00:00:00-04:00` a `2026-05-08 23:59:59-04:00`
- **Limite de realocação**: `2026-05-22 23:59:59-04:00`
- **Parâmetros**: `ano_nascimento_minimo = 2007`, `limite_cat_individual = 2`, `limite_cat_coletiva = 2`, `limite_atletas_delegacao = 30`, `min_servidores_delegacao = 2`, `prazo_max_boletim_dias = 30`.
