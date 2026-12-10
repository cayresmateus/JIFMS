---
version: 1
slug: "resources-views-admin-dashboard-blade-php"
primary_target: "resources/views/admin/dashboard.blade.php"
related_targets: ["resources/views/layouts/admin.blade.php","resources/css/app.css"]
---

# Surface Brief: Central de Operações (Admin JIFMS)

- **Scope**: `resources/views/admin/dashboard.blade.php`, `resources/views/layouts/admin.blade.php`, `resources/css/app.css` (rota `/admin`, com `/` redirecionando ou vinculando à operação inicial)
- **Mode**: `operate`
- **Audience**: administradores, chefes de comissão, auxiliares de comissão, secretaria e mesários operando em notebooks e tablets (inclusive em ginásios iluminados) durante uma edição dos JIFMS.
- **Job**: acompanhar imediatamente o andamento da edição ativa (partidas em andamento, súmulas pendentes, ocorrências/W.O., fila de homologação de inscrições e resumo de pontuação por campus) e executar ações diretas sem excesso de cliques ou gráficos decorativos.
- **Proof & Constraints**: dados demonstrativos rotulados como dados de demonstração (sem assets/logotipos oficiais ainda no repositório); todos os estados de partida (`agendada`, `em andamento`, `aguardando súmula`, `encerrada`, `W.O./ocorrência`) e inscrição (`pendente`, `aprovada`, `com pendência documental`) visíveis, filtráveis e responsivos para notebook e tablet; régua de acabamento Filament / Laravel Nova + Stripe Dashboard.

## Direction contract

- **THESIS:** Um painel administrativo clássico de precisão operacional (Filament / Laravel Nova + Stripe Dashboard) ancorado no verde institucional do IFMS (`#1E7E34` / `#166534`), recusando gráficos decorativos vazios e dashboards esportivos escuros chamativos em favor de tabelas limpas, filtros imediatos e ações diretas sobre partidas e homologações.
- **OWN-WORLD:** Superfície clara neutra (`#F8FAFC`) com barra lateral branca estruturada (`#FFFFFF`, borda `#E2E8F0`), tipografia limpa (`Inter` com `tabular-nums` em placares, horários e contadores), verde institucional do IFMS exclusivo para ação primária, navegação ativa e foco, e paleta semântica rigorosa para estados de partida e homologação (`em andamento`, `aguardando súmula`, `W.O./ocorrência`, `encerrada`, `pendente`, `aprovada`).
- **STORY:** Ao abrir `/admin`, o operador identifica em segundos qual edição está ativa, quantas partidas estão em quadra ou aguardando súmula, filtra a grade do dia por estado/campus/busca, abre um painel lateral nativo (`<dialog>`) para registrar ou homologar uma súmula/ocorrência sem perder o contexto da tabela, e aprova ou sinaliza pendência na fila de inscrições da secretaria.
- **FIRST VIEWPORT:** Layout de duas colunas em desktop (barra lateral fixa de 240px colapsável em drawer no tablet/mobile + área operacional principal): cabeçalho com título da tela, contexto da edição ativa e ações primárias (`Boletim Nº 05` e `+ Nova Súmula`), seguido de faixa compacta de 4 indicadores clicáveis (filtram a operação), e abaixo grade operacional em duas colunas com **Partidas do dia** (tabela com filtros inline, placar tabular, badge de estado e ação direta) à esquerda e **Fila de homologação** + **Quadro geral por campus** à direita — fiel ao esboço escolhido `.impeccable/mocks/decision/canon.html`.
- **FORM:** Padrão de Mercado (`canon`, saída padrão escolhida pelo usuário a partir de `.impeccable/mocks/decision/canon.html`), seed:8af03e594bdc2705.
- **FINISH:** "unreviewed and undocumented is unfinished; this build ends with the finish review, the verdict, DESIGN.md, and every shipping raster carrying its provenance"

## Open decisions

- Dados de demonstração sintéticos (JIFMS 2026 · Etapa Estadual) serão substituídos por modelos Eloquent, autenticação e permissões por papel quando as features forem especificadas via Spec Kit.
- Logotipo/brasão oficial do IFMS/JIFMS será inserido assim que os arquivos oficiais forem adicionados ao repositório.
