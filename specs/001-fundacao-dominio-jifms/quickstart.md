# Quickstart & Validation Guide: Fundação Operacional e Domínio JIFMS 2026

**Feature**: `001-fundacao-dominio-jifms` | **Date**: 2026-12-16 | **Data Model**: [data-model.md](data-model.md)

Este guia descreve como preparar o ambiente PostgreSQL 16 (desenvolvimento e testes) e validar de ponta a ponta todas as jornadas (`US1`–`US6`) e critérios de sucesso (`SC-001`–`SC-005`) definidos em [spec.md](spec.md).

---

## 1. Pré-requisitos

- PHP `8.5+` com extensão `pdo_pgsql` habilitada
- Composer e dependências instaladas (`vendor/`)
- Docker com o container PostgreSQL 16 (`jifms-db`) em execução na porta `127.0.0.1:5434`

Verificar ambiente:

```bash
php -v
docker compose up -d
docker ps --filter name=jifms-db
```

---

## 2. Preparação do Banco Isolado de Testes (`jifms_testing`)

Criar o banco dedicado `jifms_testing` dentro do container `jifms-db` (executado uma única vez):

```bash
docker exec jifms-db psql -U jifms -d postgres -tc "SELECT 1 FROM pg_database WHERE datname = 'jifms_testing'" | grep -q 1 || docker exec jifms-db psql -U jifms -d postgres -c "CREATE DATABASE jifms_testing OWNER jifms;"
```

**Resultado esperado**: Os bancos `jifms` (desenvolvimento) e `jifms_testing` (testes Pest via `phpunit.xml`) existem de forma independente no PostgreSQL 16.

---

## 3. Validação das Migrations e Seeders Oficiais (`SC-001`, `SC-003`)

1. Recriar o schema do zero e aplicar a carga inicial oficial do JIFMS Campo Grande 2026:

```bash
php artisan migrate:fresh --seed
```

2. Verificar idempotência da carga inicial executando os seeders uma segunda vez:

```bash
php artisan db:seed
```

3. Validar as contagens oficiais e a configuração de localização/fuso horário:

```bash
php artisan config:show app.timezone
php artisan config:show app.locale
php artisan tinker --execute 'dump(["campi" => App\Models\Campus::count(), "eventos" => App\Models\Evento::count(), "modalidades" => App\Models\Modalidade::count(), "categorias" => App\Models\Categoria::count(), "eventos_categorias" => App\Models\EventoCategoria::count(), "admins" => App\Models\User::where("perfil", App\Enums\PerfilUsuario::Administrador)->count()]);'
```

**Resultado esperado**:
- `app.timezone` = `America/Campo_Grande`
- `app.locale` = `pt_BR`
- `campi` = `10`, `eventos` = `1`, `modalidades` = `10`, `categorias` = `11`, `eventos_categorias` = `22`, `admins` = `1` (contagens idênticas após rodar `php artisan db:seed` novamente).

---

## 4. Validação da Suíte Automatizada de Integridade (`SC-002`, `SC-004`, `SC-005`)

Executar a suíte Pest contra o banco `jifms_testing`:

```bash
php artisan test --compact
```

**Cenários cobertos e esperados com 100% de aprovação**:
- **US1**: Criação de campi, edição JIFMS 2026 com parâmetros e comissões por portaria; rejeição de datas incoerentes e duplicidade na mesma comissão.
- **US2**: Delegação sede sem limite (`NULL`) vs. visitante com limite positivo; aprovação de estudante-atleta presencial com frequência `75,00%`; rejeição no PostgreSQL de EAD, FIC, matrícula inativa, frequência `74,99%` e documento sem contexto.
- **US3**: Modalidades individuais/coletivas e categoria por equipe em modalidade individual (Tênis de Mesa Equipe); rejeição no PostgreSQL de inscrição cruzada entre eventos diferentes e integrante de outra delegação em um competidor.
- **US4**: Fases ordenadas, grupos, confrontos com e sem grupo, parciais em `JSONB`, preservação de `fase_id` ao excluir grupo (`ON DELETE SET NULL (grupo_id)`); rejeição de confronto vinculado a grupo de outra fase e competidor de outra categoria.
- **US5**: Ocorrências de todos os 6 tipos, suspensão `>= 0`, vínculo 1:1 opcional `users ↔ pessoas` e rejeição de duas contas para a mesma pessoa.
- **US6**: Idempotência dos seeders oficiais e isolamento do banco `jifms_testing` (dados do banco `jifms` permanecem intactos após a execução dos testes).

---

## 5. Portão de Formatação

```bash
vendor/bin/pint --dirty --format agent
```

**Resultado esperado**: Zero divergências de estilo pendentes.
