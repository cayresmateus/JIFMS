# Quickstart & Validation Guide: Autenticação, Autorização e Layout Base

**Feature**: `002-autenticacao-autorizacao-layout` | **Date**: 2026-12-16 | **Contracts**: [routes-and-ui.md](contracts/routes-and-ui.md)

Este guia descreve como compilar os ativos visuais e validar de ponta a ponta a autenticação, a matriz completa de autorização contextual, o layout administrativo e a Central de Operações definidos em [spec.md](spec.md).

---

## 1. Pré-requisitos

- Feature `001-fundacao-dominio-jifms` aplicada e banco PostgreSQL 16 (`jifms` e `jifms_testing`) em execução (`docker compose up -d`).
- Carga inicial do JIFMS 2026 executada (`php artisan migrate:fresh --seed`) — disponibilizando o administrador padrão `admin@jifms.ifms.edu.br` / `password`.

---

## 2. Compilação de Assets (Tailwind CSS v4 + Vite)

```bash
npm run build
```

**Resultado esperado**: Manifesto Vite gerado em `public/build/` sem erros, incluindo `resources/css/app.css` e `resources/js/app.js`.

---

## 3. Validação Automatizada (Pest 5 no PostgreSQL `jifms_testing`)

Executar toda a suíte (domínio da Fase 1 + autenticação, autorização contextual e layout da Fase 2):

```bash
php artisan test --compact
```

**Suítes da Fase 2 esperadas com 100% de aprovação**:
- **Autenticação (`AutenticacaoTest`)**: redirecionamento de visitante para `/entrar` com `intended`, login válido, falha genérica para senha errada/e-mail inexistente/conta inativa, encerramento imediato de sessão para conta desativada em tempo real, rate limit de 5 tentativas/minuto com bloqueio de 1 minuto e logout invalidando a sessão.
- **Autorização Contextual (`AutorizacaoContextualTest` + `AutorizacaoEscopoDelegacaoTest`)**: cobertura dos 6 perfis sobre todas as 19 entidades (`data-model.md`), incluindo isolamento entre campi distintos, exigência de vínculo explícito na edição para todos os perfis não-administradores, bloqueio pós-ratificação para `ChefeDelegacao`, julgamento de ocorrências restrito a `Administrador`/`Disciplinar`/`Coordenação Geral`, e página `403` institucional em `pt-BR`.
- **Layout, Navegação e Central de Operações (`LayoutPainelEdicaoTest`)**: renderização da casca administrativa (`JIFMS Admin`, monograma `IF`, bloco do operador real + sair), filtragem do registro central de navegação por perfil (exibindo apenas `Central de Operações` clicável na Fase 2), seletor de edição filtrado por vínculo ativo, troca de edição persistida na sessão, recusa (`403`) ao tentar forçar edição sem vínculo, estado "Sem edição vinculada", 4 KPIs reais com dígitos tabulares e estados vazios sem dados fictícios.

---

## 4. Verificação Visual e de Acessibilidade (Manual / Navegador)

Com o servidor local ativo (`composer run dev` ou `php artisan serve`):

1. Abrir `/` como visitante → confirmar redirecionamento automático para `/entrar`.
2. Na tela `/entrar`, testar **Mostrar senha**, navegação por `Tab`, falha com senha incorreta (e-mail preservado) e login com `admin@jifms.ifms.edu.br` / `password`.
3. Na Central de Operações (`/admin`):
   - **Desktop (`>= 1280px`)**: confirmar sidebar branca fixa (`248px`), verde IFMS restrito à ação primária/item ativo/foco (< 10% da tela), edição `JIFMS Campo Grande 2026` selecionada e 4 KPIs reais (`0` delegações, `22` categorias habilitadas, `0` documentos pendentes, `0` confrontos).
   - **Mobile (`375px`)**: confirmar barra superior fixa, zero rolagem horizontal, abertura da gaveta lateral (`<dialog class="jifms-drawer">`) e fechamento por botão, tecla `Escape` e clique no backdrop.
   - **Teclado**: pressionar `Tab` no carregamento e confirmar exibição do link "Pular para o conteúdo principal" com contorno de foco verde `#1e7e34`.
4. Acionar **Sair** na barra lateral → confirmar redirecionamento para `/entrar` e bloqueio ao tentar voltar para `/admin`.

---

## 5. Portão de Formatação

```bash
vendor/bin/pint --dirty --format agent
```
