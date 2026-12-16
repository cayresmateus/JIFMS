# Research & Technical Decisions: Fundação Operacional e Domínio JIFMS 2026

**Feature**: `001-fundacao-dominio-jifms` | **Date**: 2026-12-16

Este documento consolida todas as decisões técnicas da Fase 0 e Fase 1, eliminando ambiguidades antes da geração do modelo de dados e das tarefas de implementação.

---

## 1. Motor de Banco de Dados nos Testes (`jifms_testing` no PostgreSQL 16)

- **Decision**: Substituir a configuração padrão `sqlite :memory:` de `phpunit.xml` por um banco PostgreSQL 16 dedicado (`jifms_testing`) no mesmo container Docker já ativo (`jifms-db`, `127.0.0.1:5434`), habilitando `RefreshDatabase` em `tests/Pest.php` para `tests/Feature`.
- **Rationale**: O domínio do JIFMS depende de recursos específicos e semântica rigorosa do PostgreSQL (`TIMESTAMPTZ`, `JSONB`, `CHECK` constraints complexas como `chk_elegibilidade_estudante` e chaves estrangeiras compostas). Rodar testes contra PostgreSQL garante 100% de paridade entre testes automatizados e produção, em conformidade com o Princípio III da Constituição.
- **Alternatives considered**:
  - *SQLite em memória*: Rejeitado porque exige gambiarras em migrations (condicionais por driver), não valida `JSONB`/`TIMESTAMPTZ` nativamente e mascara incompatibilidades de `CHECK` e `ON DELETE SET NULL` em FKs compostas.
  - *Segundo container PostgreSQL separado para testes*: Desnecessário no momento; um segundo database (`jifms_testing`) dentro de `jifms-db` isola totalmente os dados de desenvolvimento (`jifms`) sem consumo adicional de memória/portas.

---

## 2. Representação de Domínios Fechados (`VARCHAR + CHECK` + PHP Backed Enums)

- **Decision**: Persistir todos os 15 domínios fechados como colunas `VARCHAR(50)` protegidas por constraints `CHECK (coluna IN (...))` no PostgreSQL, pareadas com PHP 8.5 `string` Backed Enums em `app/Enums/` (chaves em `TitleCase`, valores em `UPPER_SNAKE_CASE`, método `label(): string` em `pt-BR` e `values(): array`).
- **Rationale**:
  - Garante integridade estrita no PostgreSQL (valores fora do domínio são rejeitados mesmo via SQL direto).
  - Evita as limitações operacionais de `CREATE TYPE ... AS ENUM` no PostgreSQL (dificuldade de remover/renomear valores em migrations reversíveis e restrições transacionais em `ALTER TYPE ... ADD VALUE`).
  - Permite que cada migration gere a lista do `CHECK` diretamente a partir de `Enum::values()`, mantendo código PHP e restrição SQL em fonte única.
- **Alternatives considered**:
  - *Tipos `CREATE TYPE ... AS ENUM` nativos do PostgreSQL*: Avaliado; oferece validação equivalente, mas torna evolução futura de migrations e `down()` significativamente mais frágeis no Laravel.
  - *`VARCHAR` sem `CHECK` (validação apenas na aplicação)*: Rejeitado por violar o Princípio III da Constituição (integridade forte no banco).

---

## 3. Chaves Estrangeiras Compostas e Constraints `CHECK` em Migrations Laravel 13

- **Decision**: Usar o `Blueprint` nativo do Laravel para chaves primárias, índices únicos compostos (`$table->unique(['id', 'evento_id'])`) e FKs compostas (`$table->foreign(['delegacao_id', 'evento_id'], 'fk_dc_delegacao')->references(['id', 'evento_id'])->on('delegacoes')->cascadeOnDelete()`), complementado por `DB::statement('ALTER TABLE ... ADD CONSTRAINT ... CHECK (...)')` para as constraints de domínio e elegibilidade no PostgreSQL.
- **Rationale**: O Laravel 13 suporta plenamente colunas múltiplas em `unique()` e `foreign()->references()` via `Blueprint`, mantendo as migrations legíveis e idiomáticas. Para `CHECK` constraints multi-coluna (como `chk_elegibilidade_estudante`, `chk_documento_tem_contexto` e coerência de datas em `eventos`), `DB::statement` gera exatamente o DDL PostgreSQL auditável e determinístico.
- **Atenção especial em `confrontos.fk_conf_grupo_mesma_fase`**:
  - No PostgreSQL 15+, uma FK composta `FOREIGN KEY (grupo_id, fase_id) REFERENCES grupos(id, fase_id)` com `ON DELETE SET NULL` exige cuidado: `ON DELETE SET NULL` sem lista de colunas tentaria zerar **ambas** as colunas (`grupo_id` e `fase_id`), falhando porque `fase_id` é `NOT NULL`!
  - **Solução exata no PostgreSQL 15+ / 16**: usar a sintaxe padrão do PostgreSQL 15+ `ON DELETE SET NULL (grupo_id)` — que anula exclusivamente `grupo_id` ao excluir um grupo, preservando `fase_id NOT NULL` intacto!
- **Alternatives considered**:
  - *`ON DELETE RESTRICT` em `fk_conf_grupo_mesma_fase`*: Impediria remover uma chave/grupo mantendo os confrontos na fase (contrariando o edge case da Spec 001).
  - *Triggers PL/pgSQL para todas as regras*: Complexidade desnecessária para invariantes que `CHECK` e FKs compostas já resolvem declarativamente.

---

## 4. Convenções de Models Laravel 13 e Vocabulário em Português

- **Decision**: Adotar atributos nativos do Laravel 13 nos Models de domínio (`#[Table('...')]`, `#[Fillable([...])]`, `#[Hidden([...])]`), `casts()` retornando os Backed Enums, `date`/`immutable_datetime`, `decimal:2`/`decimal:4` e `array` (para `parciais_json`), e nomes de tabelas/Models/relacionamentos em português do domínio (`Campus`, `Evento`, `Pessoa`, `ComissaoOrganizadora`, `Delegacao`, `PessoaDelegacao`, `Documento`, `Modalidade`, `Categoria`, `EventoCategoria`, `DelegacaoCategoria`, `Competidor`, `PessoaCompetidor`, `FaseCompeticao`, `Grupo`, `GrupoCompetidor`, `Confronto`, `ConfrontoCompetidor`, `Ocorrencia`), mantendo `User` e `users` em inglês.
- **Rationale**:
  - Como os nomes das tabelas estão em português irregular para o pluralizador inglês do Laravel (ex.: `Campus` → `campi`, `Delegacao` → `delegacoes`, `Ocorrencia` → `ocorrencias`), declarar `#[Table('...')]` em **todos** os 18 Models de domínio elimina qualquer ambiguidade de pluralização.
  - Verificado diretamente em `vendor/laravel/framework/src/Illuminate/Database/Eloquent/Attributes/Table.php` que o Laravel 13.17 instalado suporta `#[Table('nome_tabela')]`, `#[Fillable([...])]` e `#[Hidden([...])]`.
- **Alternatives considered**:
  - *Propriedades `protected $table` / `protected $fillable` clássicas*: Funciona, mas diverge da convenção já presente em `app/Models/User.php` neste repositório Laravel 13.

---

## 5. Vínculo `users ↔ pessoas` e Perfis Operacionais

- **Decision**: Adicionar na tabela `users` (via migration incremental dedicada):
  - `pessoa_id BIGINT NULL UNIQUE REFERENCES pessoas(id) ON DELETE SET NULL`
  - `perfil VARCHAR(40) NOT NULL DEFAULT 'MESARIO'` com `CHECK (perfil IN ('ADMINISTRADOR', 'SECRETARIA', 'CHEFE_COMISSAO', 'AUXILIAR_COMISSAO', 'MESARIO', 'CHEFE_DELEGACAO'))`
  - `ativo BOOLEAN NOT NULL DEFAULT TRUE`
- **Rationale**:
  - Permite criar o administrador técnico inicial sem obrigatoriedade de cadastro civil (`pessoa_id = NULL`).
  - Garante exclusividade 1:1 (uma pessoa cadastrada vincula-se a no máximo uma conta de acesso) e integridade segura caso a pessoa seja removida (`ON DELETE SET NULL`).
  - Prepara o terreno para Policies contextuais na Fase 2, cruzando `users.perfil` com `comissao_organizadora` (por `evento_id`/`comissao`/`papel`) e `pessoas_delegacoes` (por `delegacao_id` com `tipo_participacao = 'CHEFE_DELEGACAO'`).
- **Alternatives considered**:
  - *Pacote `spatie/laravel-permission` na Fase 1*: Introduziria nova dependência externa e 5 tabelas genéricas antes mesmo de existirem telas ou permissões granulares (contrariando a restrição de dependências mínimas da Constituição).
  - *Unificar `users` e `pessoas` na mesma tabela*: Rejeitado porque estudantes-atletas não precisam de login e pessoas participam de múltiplas edições.

---

## 6. Localização (`pt_BR`), Fuso Horário (`America/Campo_Grande`) e Timestamps

- **Decision**: Configurar `config/app.php`, `.env` e `.env.example` com `APP_NAME="JIFMS"`, `timezone = env('APP_TIMEZONE', 'America/Campo_Grande')`, `locale = pt_BR`, `fallback_locale = pt_BR` e `faker_locale = pt_BR`. Utilizar `timestampsTz()` nas tabelas de domínio, preservando todos os carimbos temporais específicos do regulamento (`inscrito_em`, `ratificada_em`, `enviado_em`, `inscrita_em`, `registrada_em`, `julgada_em`, `data_hora_prevista`, `data_hora_inicio`, `data_hora_fim`) também em `TIMESTAMPTZ`.
- **Rationale**: Mato Grosso do Sul opera em `UTC-4` (`America/Campo_Grande`, sem horário de verão). Datas limite do regulamento — como realocação até `22/05/2026 23:59:59-04:00` e prazo de protesto de 1 hora após `data_hora_fim` — exigem precisão de fuso horário sem ambiguidades.
- **Alternatives considered**:
  - *Manter `UTC` em `config/app.php`*: Geraria discrepância constante de 4 horas em datas/prazos exibidos e inseridos pela coordenação local em Campo Grande.

---

## 7. Seeders Idempotentes da Edição Oficial JIFMS Campo Grande 2026

- **Decision**: Estruturar 4 seeders idempotentes (`updateOrCreate` / `firstOrCreate`) orquestrados por `DatabaseSeeder`:
  1. `CampusSeeder`: Os 10 campi oficiais do IFMS (`AQ`, `CG`, `CB`, `CX`, `DR`, `JD`, `NV`, `NA`, `PP`, `TL`).
  2. `ModalidadeCategoriaSeeder`: As 10 modalidades oficiais (6 individuais + 4 coletivas) e suas 11 categorias (com `Tênis de Mesa` possuindo `Individual` com `por_equipe = false` e `Equipe` com `por_equipe = true`).
  3. `EventoJifms2026Seeder`: Edição **JIFMS Campo Grande 2026** (sede `CG`, etapa `ESTADUAL`, evento `2026-05-26` a `2026-05-30`, inscrições `2026-05-01 00:00:00-04:00` a `2026-05-08 23:59:59-04:00`, realocação até `2026-05-22 23:59:59-04:00`, `ano_nascimento_minimo = 2007`) + 22 registros em `eventos_categorias` (11 categorias × naipes `MASCULINO` e `FEMININO`) com limites exatos do Art. 12 e placares de W.O. do Art. 17 § 5º-A.
  4. `UsuarioAdminSeeder`: Conta inicial de Administrador (`admin@jifms.ifms.edu.br`, `perfil = ADMINISTRADOR`, `ativo = true`, `pessoa_id = null`), criada via `firstOrCreate` por e-mail.
- **Rationale**: Garante que `php artisan db:seed` possa ser executado repetidamente em desenvolvimento ou homologação sem duplicar registros e sempre refletindo os números exatos do Regulamento Geral.
- **Alternatives considered**:
  - *Inserts diretos com `create()`*: Falhariam por violação de `UNIQUE` na segunda execução, violando o requisito `FR-020` e `SC-003`.
