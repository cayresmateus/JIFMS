---
name: "JIFMS — Central de Operações"
description: "Sistema de design operacional institucional para os Jogos do Instituto Federal de Mato Grosso do Sul (JIFMS)."
colors:
  ifms-green: "#1e7e34"
  ifms-green-deep: "#166534"
  ifms-green-ink: "#14532d"
  ifms-tint: "#ecfdf3"
  ifms-tint-mid: "#dcfce7"
  ifms-tint-border: "#bbf7d0"
  canvas: "#f8fafc"
  surface: "#ffffff"
  surface-subtle: "#f1f5f9"
  border: "#e2e8f0"
  border-strong: "#cbd5e1"
  ink: "#0f172a"
  ink-secondary: "#475569"
  ink-muted: "#64748b"
  live-bg: "#dcfce7"
  live-ink: "#15803d"
  live-border: "#86efac"
  warning-bg: "#fef3c7"
  warning-ink: "#92400e"
  warning-border: "#fde68a"
  danger-bg: "#fee2e2"
  danger-ink: "#991b1b"
  danger-border: "#fecaca"
  neutral-ink: "#334155"
typography:
  metric:
    fontFamily: "'Inter', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif"
    fontSize: "1.5rem"
    fontWeight: 700
    lineHeight: 1.25
    letterSpacing: "-0.025em"
    fontFeature: "'tnum' 1"
  headline:
    fontFamily: "'Inter', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif"
    fontSize: "1.375rem"
    fontWeight: 700
    lineHeight: 1.25
    letterSpacing: "-0.025em"
  title:
    fontFamily: "'Inter', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif"
    fontSize: "0.9375rem"
    fontWeight: 600
    lineHeight: 1.4
    letterSpacing: "-0.01em"
  body:
    fontFamily: "'Inter', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif"
    fontSize: "0.875rem"
    fontWeight: 400
    lineHeight: 1.5
  nav:
    fontFamily: "'Inter', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif"
    fontSize: "0.84375rem"
    fontWeight: 500
    lineHeight: 1.4
  label:
    fontFamily: "'Inter', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif"
    fontSize: "0.75rem"
    fontWeight: 600
    lineHeight: 1.33
  code:
    fontFamily: "ui-monospace, 'SFMono-Regular', Menlo, Monaco, Consolas, monospace"
    fontSize: "0.75rem"
    fontWeight: 600
    lineHeight: 1.33
rounded:
  chip: "0.375rem"
  control: "0.5rem"
  card: "0.75rem"
  pill: "9999px"
spacing:
  xs: "0.25rem"
  sm: "0.5rem"
  md: "1rem"
  lg: "1.25rem"
  xl: "1.5rem"
  2xl: "2rem"
components:
  button-primary:
    backgroundColor: "{colors.ifms-green}"
    textColor: "{colors.surface}"
    typography: "{typography.body}"
    rounded: "{rounded.control}"
    padding: "8px 16px"
  button-primary-hover:
    backgroundColor: "{colors.ifms-green-deep}"
    textColor: "{colors.surface}"
  button-secondary:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.ink}"
    typography: "{typography.body}"
    rounded: "{rounded.control}"
    padding: "8px 14px"
  button-secondary-hover:
    backgroundColor: "{colors.canvas}"
    textColor: "{colors.ink}"
  button-compact-approve:
    backgroundColor: "{colors.ifms-green}"
    textColor: "{colors.surface}"
    typography: "{typography.label}"
    rounded: "{rounded.control}"
    padding: "4px 10px"
  nav-item:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.ink-secondary}"
    typography: "{typography.nav}"
    rounded: "{rounded.control}"
    padding: "8px 12px"
  nav-item-active:
    backgroundColor: "{colors.ifms-tint}"
    textColor: "{colors.ifms-green-deep}"
    typography: "{typography.nav}"
    rounded: "{rounded.control}"
    padding: "8px 12px"
  kpi-card:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.ink}"
    rounded: "{rounded.card}"
    padding: "16px"
  surface-card:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.ink}"
    rounded: "{rounded.card}"
    padding: "16px 20px"
  input-control:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.ink}"
    typography: "{typography.body}"
    rounded: "{rounded.control}"
    padding: "6px 12px"
  filter-tab:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.ink-secondary}"
    typography: "{typography.label}"
    rounded: "{rounded.chip}"
    padding: "6px 10px"
  filter-tab-active:
    backgroundColor: "{colors.ifms-tint}"
    textColor: "{colors.ifms-green-deep}"
    typography: "{typography.label}"
    rounded: "{rounded.chip}"
    padding: "6px 10px"
  badge-live:
    backgroundColor: "{colors.live-bg}"
    textColor: "{colors.live-ink}"
    typography: "{typography.label}"
    rounded: "{rounded.pill}"
    padding: "3px 10px"
  badge-wait:
    backgroundColor: "{colors.warning-bg}"
    textColor: "{colors.warning-ink}"
    typography: "{typography.label}"
    rounded: "{rounded.pill}"
    padding: "3px 10px"
  badge-wo:
    backgroundColor: "{colors.danger-bg}"
    textColor: "{colors.danger-ink}"
    typography: "{typography.label}"
    rounded: "{rounded.pill}"
    padding: "3px 10px"
  badge-approved:
    backgroundColor: "{colors.ifms-tint}"
    textColor: "{colors.ifms-green-deep}"
    typography: "{typography.label}"
    rounded: "{rounded.pill}"
    padding: "3px 10px"
  badge-closed:
    backgroundColor: "{colors.surface-subtle}"
    textColor: "{colors.neutral-ink}"
    typography: "{typography.label}"
    rounded: "{rounded.pill}"
    padding: "3px 10px"
  badge-scheduled:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.ink-secondary}"
    typography: "{typography.label}"
    rounded: "{rounded.pill}"
    padding: "3px 10px"
  venue-tag:
    backgroundColor: "{colors.surface-subtle}"
    textColor: "{colors.ink-secondary}"
    typography: "{typography.code}"
    rounded: "{rounded.chip}"
    padding: "2px 8px"
  dialog-modal:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.ink}"
    rounded: "{rounded.card}"
    width: "min(34rem, calc(100vw - 2rem))"
  nav-drawer:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.ink}"
    width: "min(18rem, 85vw)"
    height: "100dvh"
  toast-feedback:
    backgroundColor: "{colors.ink}"
    textColor: "{colors.surface}"
    typography: "{typography.body}"
    rounded: "{rounded.control}"
    padding: "10px 16px"
---

# Design System: JIFMS — Central de Operações

## Overview

**Creative North Star: "A Mesa de Arbitragem Digital"**

O sistema visual do JIFMS Admin trata a gestão dos Jogos do Instituto Federal de Mato Grosso do Sul como uma mesa de arbitragem de alta precisão: clara, escaneável sob luz intensa de ginásio e orientada a decisões imediatas. A interface segue o padrão consolidado de painéis administrativos de operação densa, combinando superfícies brancas estruturadas sobre um fundo neutro frio (`#f8fafc`), linhas divisórias de 1px, tipografia geométrica neutra (`Inter`) com dígitos tabulares e o verde institucional do IFMS (`#1e7e34`) reservado estritamente para ação primária, navegação ativa e foco de teclado.

Toda a arquitetura visual recusa ornamentos esportivos chamativos, temas escuros de estádio e gráficos decorativos sem função operacional. Em vez disso, cada elemento na primeira dobra responde a uma tarefa real de comissão, secretaria ou mesário: filtrar partidas por estado em um clique, conferir placares alinhados por coluna, abrir súmulas em diálogos nativos `<dialog>` sem perder o contexto da tabela e homologar inscrições diretamente na fila.

**Key Characteristics:**
- Superfície clara de alto contraste (`color-scheme: light`) otimizada para notebooks e tablets em ginásios iluminados.
- Verde institucional do IFMS usado com parcimônia como sinal único de ação principal, item ativo e foco acessível.
- Paleta semântica rigorosa que separa visualmente partidas em quadra, súmulas pendentes, W.O./ocorrências, agendadas e encerradas.
- Dados numéricos (placares, horários, contadores e quadro de medalhas) sempre renderizados com `tabular-nums`, e códigos de quadra em monoespaçada.
- Interações sobrepostas implementadas com `<dialog>` nativo (`closedby="any"`), respeitando `prefers-reduced-motion` e acessibilidade de teclado.

## Colors

Uma paleta clara de base ardósia neutra ancorada no verde institucional do IFMS, com acentos semânticos suaves e texto de alto contraste exclusivos para estados oficiais de arbitragem e secretaria.

### Primary
- **IFMS Green** (`#1e7e34` / `--color-ifms-600`): Botões primários (`Nova Súmula`, `Aprovar`, `Salvar súmula`, `Publicar boletim`), links de ação na tabela, ponto pulsante de partida ao vivo, `accent-color`, `caret-color`, anel de `focus-visible` e borda ativa dos cartões KPI.
- **IFMS Green Deep** (`#166534` / `--color-ifms-700`): Estado `:hover` de botões e links primários, texto de item ativo na navegação, abas de filtro selecionadas, texto de status `Aprovada` e rótulo ativo de KPI.
- **IFMS Green Ink** (`#14532d` / `--color-ifms-800`): Texto de avisos contextuais institucionais (como a faixa de visualização de papel operacional).
- **IFMS Tint** (`#ecfdf3` / `--color-ifms-50`): Fundo de item ativo na sidebar, aba de filtro ativa, selo `Aprovada` e faixa de contexto de papel.
- **IFMS Tint Mid** (`#dcfce7` / `--color-ifms-100`): Destaque de seleção de texto (`::selection`) e fundo base do estado `Em andamento`.
- **IFMS Tint Border** (`#bbf7d0` / `--color-ifms-200`): Borda fina do selo `Aprovada` e da faixa contextual de papel.

### Secondary
- **Live Emerald Surface / Ink / Border** (`#dcfce7` / `#15803d` / `#86efac`): Estado oficial `Em andamento` na grade de partidas, acompanhado do indicador circular pulsante `.jifms-live-dot`.
- **Warning Amber Surface / Ink / Border** (`#fef3c7` / `#92400e` / `#fde68a`): Estado `Aguard. súmula` e inscrição `Pendente`, badges numéricos de pendência na sidebar, alertas de consulta histórica e prévia de boletim, além da coluna de medalhas de ouro (`#92400e`).
- **Danger Crimson Surface / Ink / Border** (`#fee2e2` / `#991b1b` / `#fecaca`): Estado `W.O. / Ocorrência` e inscrição com `Pendência documental`, contador de ocorrências em ata e hover destrutivo de `Sinalizar pendência`.

### Neutral
- **Canvas** (`#f8fafc` / `--color-canvas`): Fundo global da aplicação, cabeçalhos fixos de tabela (`thead th`), rodapé de diálogos, bloco de perfil do operador e estado `:hover` de linhas/botões secundários.
- **Surface** (`#ffffff` / `--color-surface`): Cartões operacionais, sidebar fixa, topbar móvel, campos de formulário, diálogos e selo `Agendada`.
- **Surface Subtle** (`#f1f5f9` / `--color-surface-subtle`): Divisórias internas leves entre cabeçalhos e linhas, fundo de tags de quadra (`GIN-A`, `Q-01`), pill `Dados de demonstração`, selo `Encerrada` e trilha da barra de rolagem.
- **Border** (`#e2e8f0` / `--color-border`): Borda estrutural de 1px em cartões, sidebar, topbar, diálogos, cabeçalho da tabela e selo `Encerrada`.
- **Border Strong** (`#cbd5e1` / `--color-border-strong`): Borda de 1px em controles interativos (inputs, selects, botões secundários, hover de cartões KPI e selo `Agendada`).
- **Ink** (`#0f172a` / `--color-ink`): Títulos, nomes de confrontos, placares, valores de KPI, textos de campos e fundo de notificações toast.
- **Ink Secondary** (`#475569` / `--color-ink-secondary`): Itens de navegação inativos, horários na tabela, rótulos de formulário, texto de diálogos e rótulo do estado `Agendada`.
- **Ink Muted** (`#64748b` / `--color-ink-muted`): Metadados secundários (modalidade, número de atletas, cabeçalhos de tabela, descrições de seção e ícones inativos).
- **Neutral Ink** (`#334155` / `--color-neutral-ink`): Texto do selo `Encerrada` em partidas já homologadas.

### Named Rules
**The Institutional Green Budget Rule.** O verde IFMS (`#1e7e34` / `#166534`) só pode aparecer em ações primárias, navegação ativa, filtros selecionados, indicadores de foco e partidas ao vivo; nunca como fundo de cabeçalho de página, barra lateral inteira ou cartões decorativos. Teste de auditoria: em qualquer captura da tela, menos de 10% da área visível deve conter preenchimento verde.

**The Semantic State Separation Rule.** Todo estado esportivo ou documental deve carregar texto explícito mais combinação fixa de fundo claro, borda de 1px e tinta escura (`live`, `wait`, `wo`, `approved`, `closed`, `scheduled`), proibindo uso apenas de cor ou reutilização do vermelho de erro para ações neutras. Teste de auditoria: cada selo mantém contraste superior a 4.5:1 entre texto e fundo e permanece inequívoco em escala de cinza.

## Typography

**Display / Body / Label-Mono Fonts:** `Inter` (fonte variável local em `public/fonts/inter-latin.woff2` e `inter-latin-ext.woff2`, pesos `100–900`, `font-display: swap`, com fallback `ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif`) para toda a interface, combinada com pilha monoespaçada do sistema (`ui-monospace, 'SFMono-Regular', Menlo, Monaco, Consolas, monospace`) exclusiva para códigos de quadra/local (`GIN-A`, `Q-01`, `MESA-1`). A tipografia privilegia escaneabilidade em listas densas com antialiasing ativado e zero fontes decorativas.

### Hierarchy
- **Metric** (700, 24px / `1.5rem`, line-height 1.25, tracking `-0.025em`, `tabular-nums`): Números principais dos 4 cartões de resumo operacional.
- **Headline** (700, 22px / `1.375rem`, line-height 1.25, tracking `-0.025em`): Título principal da tela (`<h1>`, ex.: `Central de Operações`).
- **Title** (600, 15px / `0.9375rem`, line-height 1.4, tracking `-0.01em`; 700 em 16px / `1rem` nos títulos de `<dialog>`): Cabeçalhos de seções operacionais (`Partidas do dia`, `Fila de homologação`, `Pontuação geral por campus`) e marca `JIFMS Admin` na sidebar.
- **Body** (400–600, 14px / `0.875rem`, line-height 1.5): Linhas de confronto nas tabelas, campos de busca/formulário, botões de cabeçalho/modal e corpo de avisos.
- **Nav** (500–600, 13.5px / `0.84375rem`, line-height 1.4): Itens da barra lateral desktop (`14px` no drawer móvel para maior conforto de toque).
- **Label** (500–600, 12px / `0.75rem`, line-height 1.33; `11px` em contadores numéricos da sidebar): Cabeçalhos de coluna de tabela, badges de estado, abas de filtro, rótulos de KPI, legendas de apoio e ações inline.
- **Code** (600, 12px / `0.75rem`, line-height 1.33, monoespaçada): Códigos curtos de quadra e local (`GIN-A`, `GIN-B`, `Q-01`, `Q-02`, `MESA-1`) e campo `Local / Quadra` na súmula.

### Named Rules
**The Tabular Scoreboard Rule.** Todo horário, placar (`3 × 2`, `— × —`), contador de KPI, badge numérico de pendência, posição (`01–05`) e coluna de medalhas/pontos deve declarar `font-variant-numeric: tabular-nums` (`.tabular-nums`). Teste de auditoria: ao atualizar um placar de 1 dígito para 2 dígitos ou alterar contadores, nenhuma coluna adjacente desloca horizontalmente.

## Layout

A casca administrativa adota uma grade fixa-e-fluida em desktop (`>= 1024px`): barra lateral branca fixa de **248px** (`sticky top-0 h-dvh`, borda direita de 1px `#e2e8f0`, padding interno `14px × 20px`) à esquerda e área operacional fluida (`minmax(0, 1fr)`) à direita. *(Nota de refinamento de build: a largura da sidebar consolidou-se em 248px — ligeiramente acima dos 240px previstos originalmente — para acomodar rótulos em português com badges numéricos sem truncamento precoce.)*

Abaixo de `1024px`, a barra lateral recolhe-se em um `<dialog class="jifms-drawer">` ancorado à esquerda (`min(18rem, 85vw)` × `100dvh`), acionado por uma barra superior fixa de **56px** (`h-14`) que mantém acesso imediato ao menu e à ação `+ Nova Súmula`. O conteúdo principal centraliza-se em um contêiner máximo de **1360px** (`mx-auto`), com padding horizontal progressivo (`16px` em mobile, `24px` em `sm: >= 640px`, `32px` em `lg: >= 1024px`) e ritmo vertical de **24px** (`space-y-6`, `py-6`).

Dentro da página, a hierarquia segue três faixas:
1. **Cabeçalho operacional**: título + seletor de edição + data à esquerda; ações `Emitir Boletim` (secundária) e `Nova Súmula` (primária) à direita.
2. **Faixa de 4 indicadores KPI**: grade `2 colunas` em mobile/tablet e `4 colunas` a partir de `1024px` (`gap-3.5` / `14px` em mobile, `16px` em `>= 640px`).
3. **Grade operacional em duas colunas**: coluna única até `1279px` e duas colunas assimétricas `1.65fr / 1fr` a partir de `xl: >= 1280px` (`gap-5` / `20px`, `items-start`), posicionando **Partidas do dia** à esquerda e empilhando **Fila de homologação** + **Pontuação geral por campus** (`space-y-5` / `20px`) à direita.

As tabelas de partidas respondem ao próprio contêiner via CSS Container Queries (`.jifms-table-wrapper` com `container-type: inline-size`): abaixo de **580px** de largura útil (`@container (width < 580px)`), o `<thead>` oculta-se e cada linha converte-se em cartão empilhado com rótulos gerados via `td[data-label]::before`, mantendo o confronto principal sem prefixo (`.jifms-cell-primary`).

## Elevation & Depth

A profundidade nasce de contraste tonal suave (`#ffffff` sobre `#f8fafc`) e bordas contínuas de `1px` (`#e2e8f0` / `#cbd5e1`), mantendo a superfície visual plana e livre de ruído. Sombras existem apenas em dois níveis controlados: um micro-recorte em cartões e botões primários, e uma elevação difusa reservada exclusivamente para diálogos modais, gaveta móvel e notificações toast.

**Shadow Vocabulary:**
- **Card / Primary Button Micro-lift** (`0 1px 2px 0 rgb(0 0 0 / 0.05)` via `shadow-xs`; token CSS `--shadow-card: 0 1px 2px rgba(15, 23, 42, 0.04)`): Separação sutil de cartões operacionais, KPIs e botão primário sobre o canvas claro.
- **Active KPI Ring** (`0 0 0 1px #1e7e34`): Substitui elevação por contorno nítido de 2px totais (`border-color` + `box-shadow`) quando um cartão KPI está ativo (`aria-pressed="true"`).
- **Modal & Drawer Elevation** (`--shadow-dialog: 0 20px 44px rgba(15, 23, 42, 0.16), 0 4px 12px rgba(15, 23, 42, 0.08)`): Profundidade de sobreposição em `<dialog class="jifms-dialog">` e `<dialog class="jifms-drawer">`, acompanhada de `::backdrop` escuro translúcido (`rgba(15, 23, 42, 0.42)`).
- **Toast Feedback** (`0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1)` via `shadow-lg`): Destaque flutuante no canto inferior direito (`fixed bottom-4 right-4 z-40`).

### Named Rules
**The Hairline Before Shadow Rule.** Contêineres estáticos, painéis laterais e cabeçalhos de tabela devem estabelecer fronteira com borda de `1px` (`#e2e8f0` ou `#f1f5f9`), nunca com sombras espessas ou deslocamentos rígidos; elevação forte só entra quando o elemento interrompe o fluxo em camada superior (`<dialog>` ou toast). Teste de auditoria: remover todas as sombras de cartões não pode comprometer a leitura das bordas nem a separação das seções.

## Shapes

O sistema usa uma escada curta de raios de canto com coerência funcional:
- **6px** (`0.375rem` / `rounded-md`): micro-controles internos — abas inline de filtro, tags monoespaçadas de quadra (`GIN-A`), seletor compacto de edição e selo informativo `Dados de demonstração`.
- **8px** (`0.5rem` / `--radius-control` / `rounded-lg`): controles interativos — botões primários e secundários, inputs, selects, itens de navegação, botões de fechar, alertas em diálogo e toasts.
- **12px** (`0.75rem` / `--radius-card` / `rounded-xl`): superfícies contêineres — cartões de seção, cartões KPI, caixa de perfil do operador, faixas de aviso no topo da página e diálogos modais (`dialog.jifms-dialog`). A gaveta móvel (`dialog.jifms-drawer`) permanece com cantos retos (`0px`) ancorados à borda esquerda da tela.
- **Pill** (`9999px` / `rounded-full`): exclusivamente badges de estado (`.jifms-badge`), contadores numéricos da sidebar e o ponto pulsante `.jifms-live-dot` (`7px × 7px`).

A iconografia (`resources/views/admin/partials/icon.blade.php`) é 100% SVG inline de traço limpo (`viewBox="0 0 24 24"`, `fill="none"`, `stroke="currentColor"`, `stroke-linecap="round"`, `stroke-linejoin="round"`), com `stroke-width="1.75"` nos ícones de navegação e utilidade e `stroke-width="2"` nos ícones de ação (`plus`, `check`). O navegador herda a identidade via `:root` (`color-scheme: light`, `accent-color: #1e7e34`, `scrollbar-color: #94a3b8 #f1f5f9`), `caret-color: #1e7e34`, `::selection` em `#dcfce7`/`#0f172a`, e foco global `:focus-visible` de `2px solid #1e7e34` com `outline-offset: 2px`.

## Components

### Primary & Secondary Buttons
Ações diretas com rótulos em caixa de sentença, sem uppercase forçado e com ícone opcional à esquerda (`16px`).
- **Primário**: fundo `#1e7e34`, texto `#ffffff`, `8px` de raio, padding `8px 16px` (`4px 10px` na variante compacta `Aprovar` da fila de homologação; `6px 12px` no topo móvel), sombra `shadow-xs`. Hover em `#166534` (`transition-colors`), foco via anel global `2px solid #1e7e34`.
- **Secundário**: fundo `#ffffff`, borda `1px solid #cbd5e1`, texto `#0f172a` (`#475569` nos botões de cancelamento de diálogo), `8px` de raio, padding `8px 14px`. Hover em `#f8fafc` (`#f1f5f9` dentro de rodapés de diálogo).
- **Ação inline de tabela**: texto `12px` semibold `#1e7e34`, sem fundo; hover `#166534` com sublinhado (`text-underline-offset: 3px`).

### Interactive KPI Filter Cards (`.jifms-stat-btn`)
Quatro botões em grade que resumem o estado do dia e filtram imediatamente a grade de partidas (ou rolam até a fila de homologação).
- **Anatomia**: cartão branco (`#ffffff`), borda `1px solid #e2e8f0`, raio `12px`, padding `16px`, alinhamento à esquerda; rótulo (`12px`, `#64748b`), número tabular (`24px`, bold, `#0f172a`) e sublinha semântica (`12px`, `#166534` / `#92400e` / `#991b1b`).
- **Estados**: hover reforça borda para `#cbd5e1`; selecionado (`aria-pressed="true"`) aplica borda `#1e7e34`, anel `0 0 0 1px #1e7e34` e promove o rótulo para `#166534` semibold.

### Officiating Status Badges (`.jifms-badge`)
Pílulas compactas de 1 linha (`padding: 3px 10px`, `12px` semibold, `line-height: 20px`, `border: 1px solid`, `gap: 6px`, `white-space: nowrap`) que codificam estados de partida e inscrição.
- **Variantes**: `live` (`#dcfce7`/`#15803d`/`#86efac` + `.jifms-live-dot` pulsante de `7px` com animação `livePulse 2s`, desativada em `prefers-reduced-motion: reduce`), `wait` (`#fef3c7`/`#92400e`/`#fde68a`), `wo` (`#fee2e2`/`#991b1b`/`#fecaca`), `approved` (`#ecfdf3`/`#166534`/`#bbf7d0`), `closed`/neutral (`#f1f5f9`/`#334155`/`#e2e8f0`) e `scheduled` (`#ffffff`/`#475569`/`#cbd5e1`).

### Filter Tabs, Search Input & Selects
Barra de filtragem inline acoplada ao cabeçalho dos cartões operacionais, sem telas extras.
- **Abas de filtro**: raio `6px`, padding `6px 10px` (`4px 8px` na fila de homologação), `12px`; inativa com `#475569` e hover `#f8fafc`, ativa (`aria-pressed="true"`) com fundo `#ecfdf3`, texto `#166534` semibold.
- **Campos de busca, texto, número e select**: fundo `#ffffff`, borda `1px solid #cbd5e1`, raio `8px`, padding `6px 12px` (busca com ícone `16px` à esquerda e `pl-9`; inputs de diálogo com `py-2`), `14px` `#0f172a`, placeholder `#64748b`, foco com borda `#1e7e34` e anel global.

### Operational Data Table & Campus Standings (`.jifms-table`)
Tabela limpa de leitura rápida para **Partidas do dia** e **Pontuação geral por campus**, inserida em contêiner com rolagem horizontal acessível (`tabindex="0" role="region"`).
- **Anatomia**: cabeçalho `sticky top-0` sobre `#f8fafc` com borda inferior `1px solid #e2e8f0` e texto `12px` semibold `#64748b`; linhas brancas separadas por `1px solid #f1f5f9`, hover `#f8fafc` (`150ms cubic-bezier(0.16, 1, 0.3, 1)`), última linha sem borda inferior.
- **Responsividade e estado vazio**: abaixo de `580px` no contêiner, empilha células com rótulos `data-label`; quando os filtros zeram resultados, exibe painel centralizado com mensagem clara e botão secundário `Limpar filtros`.

### Sidebar Navigation, Mobile Drawer & Role Switcher
Navegação lateral persistente em desktop (`248px`) e gaveta nativa `<dialog class="jifms-drawer">` abaixo de `1024px`.
- **Identidade provisória**: monograma `IF` em quadrado verde `#1e7e34` (`32px` desktop / `28px` mobile, raio `8px`/`6px`), marcado como provisório até a inclusão dos brasões oficiais do IFMS/JIFMS.
- **Itens**: raio `8px`, padding `8px 12px`, ícone `16px` + rótulo + badge numérico opcional (`#fef3c7`/`#92400e` para pendências, `#f1f5f9`/`#475569` para boletins); item ativo com `aria-current="page"`, fundo `#ecfdf3`, texto `#166534` semibold e ícone `#1e7e34`.
- **Bloco do operador**: cartão `#f8fafc` (`border: 1px solid #e2e8f0`, raio `12px`, padding `12px`) com nome, papel ativo e `<select>` sincronizado entre desktop e mobile para alternar o perfil operacional.

### Native Modal Dialogs (`<dialog class="jifms-dialog">`) & Toast Region
Diálogos nativos para lançamento/homologação de súmula e prévia de boletim oficial, mantendo a grade visível sob o backdrop. *(Nota de refinamento de build: as súmulas abrem em diálogo modal centralizado `min(34rem, calc(100vw - 2rem))`, enquanto a navegação móvel utiliza o padrão de gaveta lateral `jifms-drawer`.)*
- **Anatomia**: fundo `#ffffff`, borda `1px solid #e2e8f0`, raio `12px`, `--shadow-dialog`, `overscroll-behavior: contain`, atributo `closedby="any"` (com fallback JS para clique fora), dividido por `1px solid #e2e8f0` em cabeçalho (`px-5 py-4`), corpo (`p-5 space-y-4`) e rodapé de ações sobre `#f8fafc` (`px-5 py-3.5`). Entrada suave (`180ms cubic-bezier(0.16, 1, 0.3, 1)`, desativada em `prefers-reduced-motion: reduce`).
- **Toast**: região `aria-live="polite"` fixa no canto inferior direito (`bottom-4 right-4`), fundo `#0f172a`, texto `#ffffff`, raio `8px`, padding `10px 16px`, remoção automática após `3200ms`.

## Do's and Don'ts

### Do:
- **Do** manter a paleta clara de alto contraste (`#f8fafc` canvas, `#ffffff` superfície, `#0f172a` texto) para legibilidade imediata em ginásios e quadras iluminadas.
- **Do** aplicar `tabular-nums` (`.tabular-nums`) em todo horário, placar, contador de KPI, posição e pontuação de medalhas, e fonte monoespaçada nos códigos de local (`GIN-A`, `Q-01`).
- **Do** reservar o verde IFMS (`#1e7e34` / `#166534`) para a ação primária da tela, estado ativo de navegação/filtro, foco de teclado e partidas ao vivo.
- **Do** usar `<dialog>` nativo com `closedby="any"`, foco previsível (`autofocus`), `overscroll-behavior: contain` e suporte a `prefers-reduced-motion: reduce` em qualquer modal ou drawer.
- **Do** incluir estado vazio acionável (com botão `Limpar filtros` / `Mostrar todas`) em toda tabela ou fila filtrável, e rótulo explícito `Dados de demonstração` enquanto dados sintéticos estiverem em exibição.
- **Do** escrever microcopy institucional direta em português do Brasil (`pt-BR`) com verbos de ação claros (`Atualizar placar`, `Homologar`, `Ver ata`, `Aprovar`).

### Don't:
- **Don't** adicionar gráficos decorativos, fundos escuros de tema esportivo, gradientes neon ou sombras espessas em cartões operacionais.
- **Don't** usar apenas cor para diferenciar estados de partida ou inscrição — todo estado precisa de rótulo textual e borda semântica de 1px.
- **Don't** aplicar o verde institucional (`#1e7e34`) como fundo integral de barras laterais, cabeçalhos de página ou blocos grandes de conteúdo.
- **Don't** usar ícones de emoji/glifo ou fontes decorativas no lugar dos SVGs de traço uniforme (`1.75px` / `2px`) e da família `Inter` servida localmente.
- **Don't** ocultar ações operacionais recorrentes atrás de múltiplos submenus quando uma ação direta na linha ou cartão (`Aprovar`, `Homologar`, `Atualizar placar`) resolve o fluxo em um clique.
- **Don't** fabricar logotipos oficiais do IFMS/JIFMS, resultados históricos reais ou fotos inexistentes; mantenha o monograma provisório `IF` até os arquivos oficiais chegarem ao repositório.
