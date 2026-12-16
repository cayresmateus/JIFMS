# Feature Specification: Autenticação, Autorização por Contexto e Layout Base Administrativo

**Feature Branch**: `002-autenticacao-autorizacao-layout`

**Created**: 2026-12-16

**Status**: Draft

**Input**: User description: "Fase 2 — Autenticação, Autorização (Policies) e Layout Base: Login + papéis por contexto (evento/delegação/comissão) com Policies e Layout base administrativo seguindo DESIGN.md."

## Clarifications

### Session 2026-12-16

- Q: Os perfis Secretaria e Mesário devem operar em qualquer edição ativa apenas pelo perfil global da conta, ou também exigem designação explícita na Comissão Organizadora daquela edição? → A: Opção C — Todos os perfis não-administradores (Secretaria, Mesário, Chefe de Comissão, Auxiliar de Comissão e Chefe de Delegação) exigem vínculo explícito na edição para qualquer ação.
- Q: Após a delegação ser ratificada no congresso técnico (data de ratificação preenchida), o Chefe de Delegação deve passar para modo somente leitura sobre participantes, inscrições, competidores e documentos da sua delegação? → A: Opção A — Sim, após a ratificação o Chefe de Delegação mantém apenas consulta (somente leitura); ajustes excepcionais ficam restritos a Administrador e Secretaria vinculada à edição.
- Q: Na barra lateral da Fase 2, como devem aparecer os módulos cujas telas completas só serão implementadas nas Fases 3 a 6 (Campi, Edições, Delegações, Chaves e Súmulas)? → A: Opção A — Exibir apenas os itens realmente funcionais na Fase 2 (Central de Operações), mantendo o registro central de navegação preparado por permissão para ativação progressiva nas Fases 3 a 6.
- Q: Como todos os perfis não-administradores exigem vínculo explícito na edição, quais edições devem aparecer no seletor de edição ativa do cabeçalho para esses operadores? → A: Opção A — Mostrar apenas as edições em que o operador possui vínculo ativo (por comissão ou delegação), e todas as edições para o Administrador; sem vínculo em nenhuma edição, exibir aviso "Sem edição vinculada".
- Q: Qual limite de tentativas falhas e tempo de espera devemos adotar para o bloqueio temporário na tela de acesso? → A: Opção A — Até 5 tentativas falhas por minuto (por e-mail e origem), com bloqueio temporário de 1 minuto e mensagem informando o tempo restante.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Acesso Seguro à Central de Operações (Priority: P1)

Como **Operador Institucional do JIFMS** (Administrador, Secretaria, Chefe de Comissão, Auxiliar de Comissão, Mesário ou Chefe de Delegação), quero entrar no sistema com meu e-mail institucional e senha, manter minha sessão protegida durante a operação e encerrá-la com segurança quando terminar, para que apenas pessoas autorizadas acessem dados operacionais e documentos sensíveis dos estudantes-atletas.

**Why this priority**: Sem autenticação segura e controle de sessão, nenhuma tela interna pode ser exposta com proteção aos dados pessoais de menores (ECA/LGPD) e à integridade das inscrições e súmulas.

**Independent Test**: Pode ser validada isoladamente tentando acessar uma área restrita sem login (verificando redirecionamento para a tela de entrada), autenticando-se com conta ativa válida, verificando rejeição para senha inválida ou conta inativa, testando bloqueio após excesso de tentativas falhas e encerrando a sessão.

**Acceptance Scenarios**:

1. **Given** um visitante não autenticado, **When** tenta acessar a Central de Operações ou qualquer endereço administrativo, **Then** é redirecionado para a tela de acesso e, após autenticar-se com sucesso, é conduzido ao endereço inicialmente pretendido (ou à Central de Operações).
2. **Given** uma conta ativa cadastrada com e-mail e senha válidos, **When** o operador preenche suas credenciais na tela de acesso e confirma, **Then** a sessão é iniciada e o operador acessa a Central de Operações vendo seu nome e perfil operacional.
3. **Given** uma tentativa de acesso com senha incorreta, e-mail inexistente ou conta marcada como inativa, **When** o operador envia o formulário de acesso, **Then** o acesso é negado com mensagem clara em português do Brasil sem revelar se o e-mail existe ou se a conta está inativa, mantendo o campo de e-mail preenchido para correção.
4. **Given** um operador já autenticado, **When** aciona a opção de encerrar sessão na barra lateral (ou no menu móvel), **Then** a sessão é encerrada imediatamente, o operador retorna à tela de acesso e tentativas subsequentes de abrir telas internas exigem nova autenticação.
5. **Given** 5 tentativas falhas consecutivas de acesso no intervalo de 1 minuto para a mesma combinação de e-mail e origem, **When** uma 6ª tentativa é enviada antes do término do bloqueio de 1 minuto, **Then** o sistema bloqueia temporariamente novas tentativas informando ao usuário o tempo restante de espera.

---

### User Story 2 - Autorização por Papel Operacional e Contexto (Evento, Delegação e Comissão) (Priority: P1)

Como **Coordenação Geral e Encarregado de Proteção de Dados**, quero que todas as ações sobre edições, campi, delegações, participantes, documentos, competidores, chaves, confrontos e ocorrências sejam rigorosamente autorizadas combinando o papel operacional da conta com seu vínculo real a uma edição, delegação ou comissão, para impedir acessos indevidos entre campi ou fora da competência de cada função.

**Why this priority**: A segregação de responsabilidades entre os 6 perfis e o isolamento entre delegações de campi distintos são requisitos centrais do Regulamento Geral e da proteção de dados de menores (ECA/LGPD).

**Independent Test**: Pode ser validada integralmente executando cenários de permissão (permitido vs. negado) para cada um dos 6 papéis operacionais sobre todas as entidades do domínio, incluindo testes cruzados entre Campus A e Campus B, entre edições distintas e entre comissões distintas (ex.: Comissão de Desportos vs. Comissão Disciplinar).

**Acceptance Scenarios**:

1. **Given** um usuário autenticado com perfil **Administrador**, **When** executa qualquer operação de consulta ou gestão sobre campi, edições, modalidades/categorias, comissões, delegações, participantes, documentos, chaves, confrontos, ocorrências ou contas de acesso, **Then** todas as operações são autorizadas.
2. **Given** um usuário autenticado com perfil **Chefe de Delegação** vinculado à pessoa designada como Chefe de Delegação do Campus Dourados na edição JIFMS 2026, **When** a delegação ainda não foi ratificada e ele tenta consultar ou gerenciar participantes, inscrições por categoria, competidores e envio de documentos da delegação de Dourados nessa edição, **Then** as ações são autorizadas; **When** a delegação já foi ratificada, ele mantém apenas consulta sobre sua delegação (sendo bloqueado de alterá-la); e **When** tenta consultar ou alterar dados ou documentos da delegação de Campo Grande, aprovar/rejeitar documentos, alterar configurações da edição ou lançar placares de confrontos, **Then** o acesso é negado.
3. **Given** um usuário autenticado com perfil **Secretaria** vinculado à edição na `Comissão Organizadora`, **When** consulta delegações dessa edição, confere e valida documentos (aprovar/rejeitar), ratifica inscrições ou libera crachás, **Then** as ações são autorizadas; **When** tenta atuar em uma edição em que não está vinculado, criar/excluir campi, alterar parâmetros globais de edições ou julgar ocorrências disciplinares, **Then** o acesso é negado.
4. **Given** um usuário autenticado com perfil **Chefe de Comissão** designado na comissão de uma edição específica, **When** gerencia fases, grupos, confrontos e homologação de resultados naquela edição (e julga ocorrências quando vinculado à Comissão Disciplinar ou Coordenação Geral), **Then** as ações são autorizadas; **When** tenta atuar em uma edição em que não foi designado ou alterar cadastros globais de campi/contas, **Then** o acesso é negado.
5. **Given** um usuário autenticado com perfil **Auxiliar de Comissão** designado na comissão de uma edição específica, **When** consulta dados esportivos e apoia a organização de chaves e programação de confrontos naquela edição, **Then** as ações são autorizadas; **When** tenta atuar em outra edição, excluir edições, aprovar documentos da secretaria ou julgar ocorrências disciplinares, **Then** o acesso é negado.
6. **Given** um usuário autenticado com perfil **Mesário** vinculado à edição na `Comissão Organizadora`, **When** visualiza confrontos dessa edição e registra placares, parciais, W.O. e ocorrências de partida, **Then** as ações são autorizadas; **When** tenta atuar em outra edição sem vínculo, acessar documentos pessoais/acadêmicos de atletas, alterar delegações ou modificar estrutura de edições/campi, **Then** o acesso é negado.
7. **Given** qualquer usuário com perfil não-administrador (`Secretaria`, `Mesário`, `Chefe de Comissão`, `Auxiliar de Comissão` ou `Chefe de Delegação`), **When** sua conta não possui vínculo civil a uma pessoa cadastrada ou não possui designação ativa na edição/contexto solicitado, **Then** qualquer ação sobre recursos daquela edição é negada por padrão (princípio do menor privilégio).

---

### User Story 3 - Casca Administrativa Responsiva e Identidade Visual Institucional (Priority: P1)

Como **Operador do Sistema em Escritório ou Ginásio**, quero navegar por uma interface administrativa clara, responsiva e de alto contraste seguindo fielmente a identidade institucional do IFMS ("A Mesa de Arbitragem Digital"), vendo no menu apenas as seções pertinentes ao meu papel e alternando a edição ativa de forma previsível, para operar com rapidez e sem ruído visual tanto em notebook quanto em tablet ou celular.

**Why this priority**: Estabelece a estrutura visual, navegacional e de acessibilidade única que todas as telas das Fases 3 a 7 herdarão, evitando retrabalho de interface.

**Independent Test**: Pode ser validada acessando a Central de Operações com diferentes perfis em telas desktop e móveis, verificando a presença da barra lateral fixa (desktop) e da gaveta lateral recolhível (mobile/tablet), filtragem de itens de menu por permissão, destaque do item ativo, exibição do bloco do operador com ação de sair, contraste claro e funcionamento completo por teclado.

**Acceptance Scenarios**:

1. **Given** um operador autenticado em tela desktop, **When** abre qualquer página administrativa, **Then** visualiza à esquerda a barra lateral fixa de fundo claro com a identidade provisória `IF` / `JIFMS Admin`, os grupos de navegação filtrados conforme suas permissões com indicação visual clara da página ativa e, na base, o bloco do operador exibindo nome, papel ativo, contexto (campus ou comissão, quando aplicável) e botão para encerrar sessão.
2. **Given** um operador autenticado em tela móvel ou tablet, **When** acessa a interface administrativa, **Then** a barra lateral recolhe-se dando lugar a uma barra superior fixa compacta com botão para abrir a gaveta de navegação à esquerda, fechável pelo botão fechar, por clique fora da gaveta ou pela tecla Escape.
3. **Given** um operador navegando exclusivamente por teclado, **When** percorre os links de navegação, seletor de edição, controles do cabeçalho e ações da tela, **Then** existe atalho inicial para pular direto ao conteúdo principal, todo elemento interativo exibe contorno nítido de foco no verde institucional e nenhuma interação exige ponteiro do mouse.
4. **Given** um operador autenticado com qualquer um dos 6 perfis operacionais, **When** visualiza o menu lateral na Fase 2, **Then** vê exibidos apenas os itens efetivamente navegáveis nesta fase (`Central de Operações`) filtrados pelo registro central de permissões, sem links mortos nem rótulos de telas em construção, enquanto o catálogo interno de navegação já aplica as regras de visibilidade por perfil para ativação imediata nas Fases 3 a 6.
5. **Given** um operador autenticado tentando acessar diretamente o endereço de uma área não autorizada para seu perfil, **When** o sistema bloqueia a operação, **Then** apresenta uma página/aviso institucional claro em português explicando a restrição de acesso com botão direto para retornar à Central de Operações.

---

### User Story 4 - Central de Operações Inicial e Seletor de Edição Ativa (Priority: P2)

Como **Operador Autenticado**, quero que a página inicial após o login apresente a **Central de Operações** vinculada à edição ativa selecionada (iniciando por padrão na edição mais recente, como `JIFMS Campo Grande 2026`), com indicadores reais da base de dados e atalhos diretos para minha função, para entender imediatamente o estado atual do evento sem dados fictícios.

**Why this priority**: Transforma a casca administrativa em um ponto de entrada útil e auditável desde a Fase 2, preparando o seletor de edição que governará todas as telas das fases seguintes.

**Independent Test**: Pode ser validada entrando na Central de Operações com a carga inicial do JIFMS 2026, verificando os 4 cartões de indicadores reais (alinhados com dígitos tabulares), trocando a edição selecionada quando houver mais de uma edição cadastrada e confirmando que o contexto escolhido persiste durante a navegação.

**Acceptance Scenarios**:

1. **Given** a edição `JIFMS Campo Grande 2026` cadastrada como edição mais recente, **When** um operador autenticado acessa a Central de Operações pela primeira vez na sessão, **Then** a edição `JIFMS Campo Grande 2026` aparece selecionada por padrão no cabeçalho, exibindo suas datas oficiais, campus sede e os 4 indicadores resumidos calculados a partir dos dados reais do sistema (com dígitos tabulares alinhados).
2. **Given** duas edições cadastradas no sistema (por exemplo, 2025 e 2026) acessíveis ao operador (todas para Administrador; ou edições com vínculo ativo para os demais perfis), **When** o operador alterna a edição no seletor do cabeçalho, **Then** a edição escolhida fica registrada na sessão do operador e todos os indicadores e informações da Central de Operações passam a refletir exclusivamente a edição selecionada; se um operador não-administrador tentar selecionar manualmente uma edição sem vínculo ativo, a troca é recusada.
3. **Given** uma edição recém-criada ainda sem delegações inscritas ou confrontos agendados, **When** o operador visualiza a Central de Operações, **Then** os indicadores exibem zeros reais com rótulos claros e os painéis operacionais exibem estados vazios informativos (nunca números ou partidas inventadas).
4. **Given** um **Chefe de Delegação** autenticado, **When** visualiza a Central de Operações, **Then** os resumos exibidos destacam exclusivamente a situação da sua delegação (participantes, pendências documentais e categorias inscritas) sem vazar totais privados de outros campi.

---

### User Story 5 - Catálogo Base de Componentes de Interface Reutilizáveis (Priority: P2)

Como **Equipe de Desenvolvimento das Próximas Fases**, quero dispor de um conjunto padronizado e verificado de componentes visuais reutilizáveis fiéis ao `DESIGN.md` (botões, cartões, selos semânticos de estado, campos de formulário com mensagens de erro em `pt-BR`, tabelas responsivas com estado vazio, notificações temporárias e diálogos acessíveis), para que todas as telas das Fases 3 a 7 mantenham consistência visual, semântica e de acessibilidade.

**Why this priority**: Evita divergências visuais e duplicação de marcação nas dezenas de telas de cadastros, homologação, chaves e súmulas que virão nas Fases 3 a 7.

**Independent Test**: Pode ser validada verificando que a tela de acesso, a Central de Operações, a página de acesso restrito e os cenários automatizados de renderização utilizam os componentes compartilhados respeitando todas as regras nomeadas do `DESIGN.md` (orçamento de verde institucional, separação semântica de estados com texto + borda, contraste ≥ 4.5:1 e dígitos tabulares).

**Acceptance Scenarios**:

1. **Given** qualquer estado esportivo ou documental exibido na interface (`Em andamento`, `Aguardando súmula` / `Pendente`, `W.O. / Ocorrência` / `Rejeitado`, `Aprovada` / `Ratificada`, `Encerrada`, `Agendada`), **When** o selo semântico correspondente é renderizado, **Then** apresenta sempre rótulo textual explícito acompanhado de combinação visual distinta (fundo claro, borda fina e texto escuro de alto contraste), sem depender exclusivamente de cor.
2. **Given** uma ação concluída ou rejeitada em qualquer fluxo administrativo (como troca de edição, login inválido ou encerramento de sessão), **When** o sistema precisa dar retorno ao operador, **Then** exibe mensagem clara em português do Brasil em região acessível de notificação ou alerta inline.
3. **Given** qualquer tabela operacional ou lista vazia exibida na Central de Operações, **When** a largura útil do contêiner fica reduzida em telas menores, **Then** o layout adapta-se sem quebra horizontal indesejada e exibe estado vazio claro com orientação acionável quando não houver registros.

---

### Edge Cases

- **Conta desativada durante sessão ativa**: Se um administrador desativar (`ativo = falso`) a conta de um operador que já estava autenticado, a próxima requisição autenticada desse operador DEVE encerrar sua sessão imediatamente e redirecioná-lo para a tela de acesso com aviso claro.
- **Conta sem vínculo civil em perfil não-administrador**: Qualquer usuário não-administrador (`Secretaria`, `Mesário`, `Chefe de Comissão`, `Auxiliar de Comissão` ou `Chefe de Delegação`) cujo cadastro não possui vínculo a uma pessoa civil (`pessoa` ausente) ou não possui designação ativa em nenhuma edição consegue acessar a Central de Operações, mas vê no seletor o aviso "Sem edição vinculada" e tem qualquer operação contextual bloqueada.
- **Chefe de Delegação após ratificação no congresso técnico**: Uma vez preenchida a data de ratificação da delegação, o Chefe de Delegação continua podendo consultar os dados e documentos da própria delegação, mas qualquer tentativa de criação, alteração ou exclusão de participantes, inscrições, competidores ou documentos é bloqueada; eventuais ajustes excepcionais pós-ratificação permanecem permitidos apenas a Administrador e Secretaria vinculada à edição.
- **Chefe de Delegação em uma edição, mas não em outra**: Um servidor designado como Chefe de Delegação na edição 2025 NÃO herda permissão de gestão sobre a delegação do mesmo campus na edição 2026 se não estiver designado na edição 2026.
- **Membro de Comissão de Saúde ou Comunicação tentando julgar processo disciplinar**: Integrar uma comissão organizadora que não seja `Disciplinar` nem `Coordenação Geral` NÃO concede permissão para julgar ocorrências disciplinares; da mesma forma, integrar uma comissão não concede acesso a delegações privadas de outros campi fora do escopo da comissão.
- **Nenhuma edição cadastrada no banco**: Se o sistema for aberto em um ambiente sem nenhuma edição criada, a Central de Operações NÃO falha — exibe estado vazio institucional orientando o Administrador a cadastrar a primeira edição (ou informando aos demais perfis que ainda não há edição ativa).
- **Edição selecionada na sessão removida posteriormente**: Se a edição armazenada na sessão do operador deixar de existir, o sistema faz fallback automático para a edição mais recente disponível (ou para o estado sem edição ativa) sem gerar erro.
- **Acesso à tela de login por usuário já autenticado**: Um operador já autenticado que acesse diretamente o endereço de login é redirecionado automaticamente para a Central de Operações.
- **Usuário com preferência de movimento reduzido**: Animações sutis (como abertura de diálogo/gaveta ou indicador de partida ao vivo) respeitam a preferência do dispositivo por movimento reduzido.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: O sistema DEVE disponibilizar uma tela de acesso institucional em português do Brasil (`pt-BR`) com autenticação por e-mail e senha, opção opcional de manter sessão conectada e apresentação visual alinhada à identidade do `DESIGN.md` (paleta clara, monograma provisório `IF`, verde institucional restrito à ação primária e foco).
- **FR-002**: O sistema DEVE impedir o acesso a todas as rotas administrativas para visitantes não autenticados, redirecionando-os para a tela de acesso e preservando o destino originalmente solicitado para redirecionamento pós-login.
- **FR-003**: O sistema DEVE bloquear a autenticação de contas com status inativo (`ativo = falso`) e encerrar imediatamente a sessão de qualquer conta que venha a ser desativada enquanto autenticada.
- **FR-004**: O sistema DEVE limitar tentativas falhas de autenticação a no máximo **5 tentativas por minuto** (por combinação de e-mail e endereço de origem), aplicando bloqueio temporário de **1 minuto** com mensagem orientativa em português do Brasil indicando o tempo restante quando excedido, sem expor se o e-mail existe ou se a conta está inativa em falhas comuns.
- **FR-005**: O sistema DEVE permitir ao operador autenticado encerrar sua sessão com segurança a partir da navegação administrativa, invalidando a sessão atual e retornando à tela de acesso.
- **FR-006**: O sistema DEVE implementar uma camada centralizada de regras de autorização (políticas de acesso) cobrindo todas as entidades operacionais do domínio da Fase 1 (Campi, Edições, Pessoas, Comissões Organizadoras, Delegações, Participantes de Delegação, Documentos, Modalidades, Categorias, Categorias da Edição, Inscrições Delegação-Categoria, Competidores, Integrantes de Competidor, Fases, Grupos, Confrontos, Ocorrências e Contas de Acesso).
- **FR-007**: As regras de autorização DEVEM combinar o perfil global da conta (`Administrador`, `Secretaria`, `Chefe de Comissão`, `Auxiliar de Comissão`, `Mesário`, `Chefe de Delegação`) com vínculos contextuais explícitos por edição para **todos os perfis não-administradores**: `Chefe de Delegação` exige vínculo na delegação do próprio campus naquela edição, e `Secretaria`, `Mesário`, `Chefe de Comissão` e `Auxiliar de Comissão` exigem designação ativa da pessoa associada na `Comissão Organizadora` daquela edição. Somente `Administrador` possui acesso irrestrito multi-edição sem exigir vínculo contextual prévio.
- **FR-008**: Um **Chefe de Delegação** DEVE ter acesso restrito exclusivamente à delegação do seu campus na edição em que possui designação ativa como Chefe de Delegação, sendo expressamente bloqueado de consultar ou alterar participantes, inscrições, competidores ou documentos de delegações de outros campi ou de outras edições; após a ratificação da delegação no congresso técnico, o acesso do Chefe de Delegação passa a ser somente leitura, reservando ajustes excepcionais a `Administrador` e `Secretaria` vinculada à edição.
- **FR-009**: Um **Secretário (Secretaria)** designado na `Comissão Organizadora` de uma edição DEVE ter permissão, restrita àquela edição, para consultar delegações/participantes, validar documentos (aprovar/rejeitar), ratificar inscrições e liberar crachás, sendo bloqueado de atuar em outras edições sem vínculo, alterar configurações estruturais globais (campi, edições, modalidades, contas) ou julgar ocorrências disciplinares.
- **FR-010**: Um **Chefe de Comissão** e um **Auxiliar de Comissão** DEVEM ter suas permissões esportivas e operacionais restritas às edições em que constam designados na `Comissão Organizadora`, sendo o julgamento de ocorrências disciplinares restrito ao `Administrador` e a membros designados da comissão `Disciplinar` ou `Coordenação Geral` daquela edição.
- **FR-011**: Um **Mesário** designado na `Comissão Organizadora` de uma edição DEVE ter permissão, restrita àquela edição, para consultar confrontos e lançar placares, parciais, sinalização de W.O. e registro inicial de ocorrências de partida, sendo bloqueado de atuar em outras edições sem vínculo, visualizar documentos pessoais/acadêmicos de atletas ou alterar cadastros institucionais e delegações.
- **FR-012**: Toda negação de autorização em navegação web DEVE apresentar uma resposta institucional clara em português do Brasil (sem mensagens técnicas cruas), indicando a restrição e oferecendo retorno seguro à Central de Operações.
- **FR-013**: O sistema DEVE fornecer o layout base administrativo responsivo seguindo integralmente o `DESIGN.md`: barra lateral branca fixa à esquerda em desktop, barra superior compacta + gaveta lateral à esquerda em telas móveis/tablet, área principal centralizada e bloco do operador exibindo nome, papel ativo, contexto resumido e ação de sair.
- **FR-014**: A navegação lateral (desktop e móvel) DEVE ser orientada por um registro central de itens filtrados pelas permissões do perfil autenticado, exibindo na Fase 2 exclusivamente os itens já funcionais (`Central de Operações`) sem links quebrados nem rótulos "Em breve", destacando visualmente o item da página atual e mantendo a estrutura pronta para ativação progressiva dos módulos das Fases 3 a 6.
- **FR-015**: O cabeçalho operacional do layout base DEVE oferecer um seletor de edição ativa listado conforme o escopo do operador (todas as edições para `Administrador`; apenas edições com vínculo ativo por comissão ou delegação para os demais perfis), iniciando pela edição acessível mais recente (como `JIFMS Campo Grande 2026`), persistindo a edição escolhida na sessão, exibindo o estado "Sem edição vinculada" quando não houver edição acessível e realizando fallback seguro caso a edição selecionada deixe de estar disponível.
- **FR-016**: O sistema DEVE disponibilizar a página inicial **Central de Operações** alimentada exclusivamente por dados reais da edição selecionada e respeitando o escopo de visibilidade do perfil autenticado (exibindo 4 indicadores resumidos com dígitos tabulares, panorama da edição e estados vazios informativos quando não houver dados).
- **FR-017**: O sistema DEVE disponibilizar componentes visuais reutilizáveis fiéis ao `DESIGN.md` — botões (primário, secundário, compacto), cartões (superfície e indicador), selos semânticos de estado, campos de formulário com validação em `pt-BR`, tabelas responsivas com estado vazio, notificações temporárias e diálogos acessíveis — preservando o orçamento de verde institucional (< 10% da tela), contraste mínimo 4.5:1 e suporte a teclado e movimento reduzido.
- **FR-018**: A raiz pública do sistema DEVE redirecionar visitantes para a tela de acesso (ou para a Central de Operações caso já autenticados) até que o Portal Público seja construído na Fase 7.

### Key Entities

- **Sessão Operacional**: Estado autenticado do operador contendo sua conta ativa, destino pretendido no acesso e identificador da edição atualmente selecionada no cabeçalho.
- **Contexto de Autorização**: Combinação derivada do perfil operacional global da conta com os vínculos da pessoa associada nas delegações (`Chefe de Delegação` por edição/campus) e nas comissões organizadoras (comissão e papel por edição).
- **Edição Ativa**: Edição do JIFMS selecionada pelo operador no cabeçalho administrativo para filtrar indicadores e contexto operacional.
- **Item de Navegação**: Entrada do menu administrativo com rótulo em `pt-BR`, grupo funcional, destino, indicador de estado ativo e regra de visibilidade por permissão.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: 100% das rotas administrativas exigem autenticação ativa, redirecionando visitantes não autenticados em menos de 1 segundo e invalidando imediatamente sessões de contas desativadas.
- **SC-002**: 100% da matriz de permissões dos 6 perfis operacionais (`Administrador`, `Secretaria`, `Chefe de Comissão`, `Auxiliar de Comissão`, `Mesário`, `Chefe de Delegação`) — incluindo isolamento entre campi distintos, edições distintas e comissões distintas — é verificada por testes automatizados com zero vazamentos de permissão.
- **SC-003**: Um operador autenticado consegue realizar login, identificar sua função e edição ativa na Central de Operações, alternar a edição selecionada e encerrar a sessão em menos de 30 segundos, tanto em tela desktop quanto em tela móvel (`375px` de largura) sem rolagem horizontal indevida.
- **SC-004**: 100% dos itens exibidos na barra lateral para cada perfil correspondem a áreas realmente autorizadas para aquele perfil (zero links quebrados ou que conduzam a acesso negado na navegação padrão).
- **SC-005**: 100% das telas entregues (tela de acesso, Central de Operações e página de acesso restrito) cumprem integralmente as regras do `DESIGN.md`: paleta clara de alto contraste, contraste texto/fundo ≥ 4.5:1, orçamento de verde institucional abaixo de 10% da área visível, navegação completa por teclado e dígitos tabulares em todos os contadores numéricos.

## Assumptions

- **Gestão de contas sem autocadastro público**: Por ser um sistema institucional com papéis formais designados por portaria, não haverá cadastro público de novas contas (self-registration). Contas são provisionadas pela equipe administradora (inicialmente via carga oficial da Fase 1 e, a partir da Fase 3, pela gestão administrativa de usuários).
- **Recuperação de senha fora do escopo mínimo desta fase**: Fluxo completo de envio de e-mail para redefinição de senha fica fora do escopo da Fase 2 (ambiente local utiliza log de e-mail); a tela de login informa orientação institucional de contato com a Coordenação Geral/TI em caso de perda de senha.
- **Bloco do operador com perfil real (sem simulador de papéis em produção)**: Diferentemente do protótipo exploratório citado em `DESIGN.md`, o bloco do operador na barra lateral exibe o perfil real da conta autenticada e seu contexto (campus/comissão), sem permitir que operadores comuns alternem livremente de papel.
- **Links de módulos futuros na navegação**: Na Fase 2, a barra lateral exibe apenas os itens efetivamente funcionais (`Central de Operações`), enquanto o registro central de navegação mantém as regras de permissão prontas para ativação progressiva dos módulos das Fases 3 a 6 sem exibir links desabilitados ou telas de transição.
- **Identidade visual provisória**: Mantém-se o monograma provisório `IF` em verde institucional até a disponibilização dos brasões oficiais do IFMS/JIFMS no repositório, usando a família tipográfica `Inter` já presente localmente no projeto.
- **Escopo delimitado à Fase 2**: Esta especificação cobre autenticação, controle de sessão, matriz completa de autorização contextual, layout base administrativo responsivo, Central de Operações inicial e catálogo de componentes reutilizáveis. CRUDs completos de cadastros (Fase 3), formulários de inscrição/homologação (Fase 4), motor de chaveamento (Fase 5), súmula ao vivo (Fase 6) e portal público (Fase 7) serão especificados nas fases subsequentes.
