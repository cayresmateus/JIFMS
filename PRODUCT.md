# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

- **Administradores**: gestão geral do sistema, edições, campi, modalidades, usuários e permissões.
- **Chefes de comissão**: coordenação de modalidades, validação/homologação de inscrições, chaves, tabelas e fechamento de resultados.
- **Auxiliares de comissão**: apoio operacional à gestão de chaves, programação, alocação de locais/horários e conferência de dados.
- **Secretaria**: cadastro, conferência e homologação documental de atletas, delegações e equipes, além da emissão de boletins e relatórios oficiais.
- **Mesários**: operação em quadra/local de prova para lançamento de placares, súmulas e ocorrências de partidas.
- **Público geral (estudantes, atletas, servidores e comunidade)**: audiência secundária de leitura via portal público para consultar programação, placares atualizados, boletins e resultados por campus/modalidade.

## Product Purpose

Centralizar de ponta a ponta a organização e a divulgação dos Jogos do Instituto Federal de Mato Grosso do Sul (JIFMS) — da configuração de cada edição e homologação de inscrições até o chaveamento, a operação de mesa/súmula e a publicação oficial de placares, classificações e quadro de medalhas. O sucesso significa substituir controles dispersos por uma fonte única e confiável durante todo o evento, tanto para a operação interna quanto para o acompanhamento público.

## Positioning

Sistema dedicado às rotinas institucionais dos Jogos Escolares do IFMS (múltiplos campi, papéis formais de comissão, secretaria e mesários, modalidades individuais e coletivas, pontuação geral por campus e boletins oficiais), unindo operação administrativa/de quadra e transparência pública em uma única aplicação Laravel.

## Operating Context

- Aplicação web institucional executada em Laravel 13 com Blade, Tailwind CSS v4 e Vite (`composer run dev` / `php artisan dev`).
- Operação em fases distintas do evento: pré-evento (edições, campi, modalidades, inscrições e homologação pela secretaria/comissão), geração de grupos/chaves/alocação de quadras e operação ao vivo durante os jogos (mesários lançando placares e ocorrências enquanto o portal público publica boletins e resultados).
- Perfis com responsabilidades segregadas (administradores, chefes de comissão, auxiliares de comissão, secretaria e mesários) operando sobre o mesmo calendário e base de resultados.

## Capabilities and Constraints

- **Fluxos confirmados**:
  - Cadastro de edições, campi, modalidades (individuais e coletivas) e inscrição/homologação de atletas e equipes.
  - Geração e gerenciamento de grupos, chaveamentos, calendário de partidas e alocação de quadras/locais.
  - Lançamento de placares, classificações, súmulas/ocorrências e quadro geral de medalhas/pontuação por campus.
  - Portal público com programação, placares atualizados, boletins e resultados por campus/modalidade.
- **Idioma**: português do Brasil (`pt-BR`) em toda a interface e comunicação.
- **Decisões em aberto**:
  - Regulamento específico de pontuação geral por campus e critérios de desempate por modalidade ainda não documentados no repositório.
  - Requisitos específicos de operação offline/conectividade instável em quadra e nível formal de conformidade de acessibilidade (ex.: WCAG AA / eMAG) ainda não formalizados.
  - Permissões granulares por papel (administrador, chefe de comissão, auxiliar de comissão, secretaria e mesário) a detalhar nas especificações.

## Brand Commitments

- **Nome**: JIFMS — Jogos do Instituto Federal de Mato Grosso do Sul.
- **Identidade**: alinhamento obrigatório à identidade institucional do IFMS e dos JIFMS.
- **Idioma e tom**: português (`pt-BR`) com comunicação institucional clara e objetiva.
- **Preferência visual durável (Padrão de Mercado)**: adotar convenções administrativas consolidadas sem ornamentos desnecessários, com régua de acabamento equivalente a **Filament / Laravel Nova + Stripe Dashboard** (tabelas limpas, ações diretas e alta precisão operacional), ancorada no verde institucional do IFMS.

## Evidence on Hand

- Repositório inicial Laravel 13 + Tailwind CSS v4 sem modelos de domínio, rotas de negócio ou telas implementadas além de `resources/views/welcome.blade.php`.
- **Ausências (não fabricar)**: ainda não há logotipos/brasões oficiais do IFMS/JIFMS, regulamento oficial, fotos reais dos jogos, nomes reais de atletas/resultados históricos ou boletins no repositório.

## Product Principles

- **Fonte única da verdade esportiva**: inscrições, chaves, súmulas, placares, boletins e quadro de medalhas derivam sempre dos mesmos dados oficiais.
- **Clareza por papel operacional**: cada perfil (administrador, chefe de comissão, auxiliar, secretaria e mesário) vê rapidamente as ações da sua responsabilidade, sem ruído de outras funções.
- **Confiança institucional e transparência**: dados oficiais, horários, locais e resultados devem ser inequívocos tanto para quem opera a mesa quanto para a comunidade no portal público.
- **Fluxo completo do pré-evento ao pódio**: a arquitetura cobre todo o ciclo de uma edição dos JIFMS sem exigir planilhas paralelas.
