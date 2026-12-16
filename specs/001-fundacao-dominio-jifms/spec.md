# Feature Specification: Fundação Operacional e Domínio do Sistema JIFMS 2026

**Feature Branch**: `001-fundacao-dominio-jifms`

**Created**: 2026-12-16

**Status**: Draft

**Input**: User description: "Planejamento e especificação da Fase 0 (ambiente operacional em pt-BR, fuso horário oficial e verificação automatizada isolada com paridade integral de regras) e da Fase 1 (núcleo de dados e regras estruturais do Sistema dos Jogos do IFMS — JIFMS Campo Grande 2026, cobrindo campi, edições, comissões organizadoras, pessoas, delegações, elegibilidade, documentação, modalidades, categorias, competidores, fases, grupos, confrontos, ocorrências disciplinares, vínculo de contas de acesso a perfis operacionais e carga inicial oficial do Regulamento Geral JIFMS 2026)."

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Base Institucional e Configuração da Edição JIFMS 2026 (Priority: P1)

Como **Administrador do Sistema**, quero registrar os campi participantes (do IFMS e de instituições parceiras para etapas regionais), configurar todos os parâmetros e janelas oficiais de uma edição dos Jogos (como o JIFMS Campo Grande 2026) e designar os integrantes das 8 comissões organizadoras por portaria, para que todas as etapas seguintes do evento operem a partir de uma configuração única e auditável.

**Why this priority**: Sem a estrutura institucional de campi, edição, prazos e comissões organizadoras, nenhuma delegação, inscrição ou tabela esportiva pode existir com rastreabilidade.

**Independent Test**: Pode ser validada integralmente cadastrando os campi, criando a edição JIFMS Campo Grande 2026 com seu campus sede, datas e limites do regulamento, vinculando membros às 8 comissões por portaria e verificando que datas incoerentes ou duplicidades são rejeitadas.

**Acceptance Scenarios**:

1. **Given** os campi institucionais cadastrados com sigla única, **When** um administrador cria uma edição vinculada a um campus sede com datas de evento, inscrição e realocação válidas e parâmetros do regulamento (ano mínimo de nascimento 2007, limite padrão de 30 atletas por delegação, mínimo de 2 servidores, até 2 modalidades coletivas e 2 individuais por atleta, prazo máximo de 30 dias para boletim), **Then** a edição é armazenada com todos os parâmetros configuráveis disponíveis para consulta.
2. **Given** uma edição cadastrada, **When** um administrador tenta definir data de encerramento anterior à data de início do evento, fim de inscrições anterior ao início das inscrições ou limite de realocação anterior ao fim das inscrições, **Then** o registro é rejeitado com violação de coerência temporal.
3. **Given** uma edição e pessoas cadastradas, **When** membros são designados às 8 comissões oficiais (Coordenação Geral, Desportos, Disciplinar, Recursos Materiais, Comunicação e Marketing, Cerimonial e Cultura, Infraestrutura e Logística, Saúde) com papel (Presidente, Membro ou Assessor Terceirizado) e número de portaria, **Then** cada pessoa pode atuar em uma ou mais comissões distintas sem duplicidade na mesma comissão da mesma edição.

---

### User Story 2 - Pessoas, Delegações, Elegibilidade e Documentação (Priority: P1)

Como **Secretaria ou Chefe de Delegação**, quero manter o cadastro civil único de pessoas (por CPF), formar a delegação de cada campus em uma edição (respeitando limite de 30 atletas para campi visitantes e limite ilimitado para o campus sede), vincular estudantes-atletas, servidores e docentes externos com garantia estrita dos critérios de elegibilidade do regulamento e gerenciar os documentos comprobatórios por contexto (pessoal, inscrição individual ou delegação) para liberar crachás com segurança.

**Why this priority**: A homologação de delegações e a garantia de elegibilidade (ensino presencial, matrícula ativa, frequência mínima de 75%, vedação a EAD e FIC) são o núcleo de conformidade jurídica e esportiva do pré-evento.

**Independent Test**: Pode ser validada cadastrando pessoas, criando delegações para o campus sede (sem teto numérico) e para um campus visitante (teto de 30 atletas), vinculando participantes válidos e inválidos (EAD, FIC, frequência abaixo de 75%, matrícula inativa) e anexando documentos nos três contextos permitidos.

**Acceptance Scenarios**:

1. **Given** uma edição configurada com campus sede e demais campi, **When** são criadas delegações para a edição, **Then** cada campus possui no máximo uma delegação por edição, sendo permitido deixar o limite de atletas sem teto (ilimitado) para o campus sede e definido como número positivo (ex.: 30) para campi visitantes.
2. **Given** uma pessoa e uma delegação existentes, **When** ela é vinculada como Estudante-Atleta informando matrícula, curso, nível do curso, ensino Presencial, matrícula ativa e frequência igual ou superior a 75%, **Then** o vínculo é aceito com situação inicial Pendente e crachá inicialmente não liberado.
3. **Given** uma tentativa de vincular uma pessoa como Estudante-Atleta, **When** o ensino informado for EAD ou FIC, ou a matrícula estiver inativa, ou a frequência for inferior a 75%, ou faltar matrícula, curso ou nível do curso, **Then** o vínculo é rejeitado automaticamente.
4. **Given** um participante vinculado como Chefe de Delegação, Servidor de Educação Física, Outro Servidor ou Docente Externo, **When** os dados funcionais correspondentes (identificação funcional ou vínculo com projeto) são registrados, **Then** o vínculo é aceito sem exigir dados acadêmicos de estudante.
5. **Given** documentos comprobatórios enviados (RG ou equivalente, foto 3x4, boletim de frequência com data de emissão, comprovante de matrícula, declaração do Anexo I, autorização da direção-geral, comprovante de vínculo com projeto, termo único de responsáveis, declaração de substituição/exclusão ou declaração de realocação), **When** o documento está associado a pelo menos um contexto (pessoa, inscrição na delegação ou delegação), **Then** o documento é registrado com situação inicial Enviado; se não houver nenhum contexto vinculado, o registro é rejeitado.

---

### User Story 3 - Catálogo Esportivo, Inscrições por Categoria e Competidores (Priority: P1)

Como **Chefe de Comissão de Desportos**, quero estruturar as modalidades individuais e coletivas, suas categorias (incluindo disputas por equipe dentro de modalidades individuais, como Tênis de Mesa Equipe), configurar os limites regulamentares por edição e naipe (Masculino, Feminino ou Misto) e registrar as inscrições das delegações e seus respectivos competidores (equipes, atletas individuais ou duplas) com integrantes estritamente pertencentes à mesma delegação e edição.

**Why this priority**: Unificar o modelo de competidores permite representar igualmente modalidades coletivas (1 equipe por delegação) e individuais/duplas (múltiplos atletas/duplas da mesma delegação) sem duplicar estruturas de chaveamento ou resultados.

**Independent Test**: Pode ser validada configurando modalidades e categorias por edição/naipe, inscrevendo delegações, criando competidores coletivos e individuais com titulares, suplentes, técnicos e numeração de camisa, e verificando que cruzamentos indevidos entre delegações ou edições distintas são bloqueados.

**Acceptance Scenarios**:

1. **Given** modalidades cadastradas como individuais ou coletivas e suas categorias (sinalizando se a disputa é por equipe), **When** cada categoria é habilitada para uma edição e naipe, **Then** armazena os limites oficiais do regulamento (máximo de inscritos por delegação, mínimo de atletas para evitar W.O., quantidade de suplentes, mínimo de delegações para ocorrer disputa e placar padrão de W.O.).
2. **Given** uma delegação e uma categoria habilitada pertencentes à mesma edição, **When** a delegação se inscreve na categoria e registra um ou mais competidores (ex.: 1 equipe de Futsal ou 2 atletas de Tênis de Mesa Individual), **Then** os integrantes são vinculados aos competidores com função (Titular, Suplente ou Técnico) e número de camisa opcional, desde que pertençam à mesma delegação.
3. **Given** uma delegação de uma edição A e uma categoria habilitada na edição B, **When** tenta-se registrar inscrição cruzada entre edições diferentes, **Then** a operação é bloqueada.
4. **Given** um competidor pertencente à Delegação do Campus A e um participante vinculado à Delegação do Campus B, **When** tenta-se adicionar o participante do Campus B ao competidor do Campus A, **Then** a operação é bloqueada.

---

### User Story 4 - Estrutura de Competição: Fases, Grupos e Confrontos (Priority: P2)

Como **Auxiliar de Comissão ou Mesário**, quero organizar a competição de cada categoria da edição em fases ordenadas (rodízio simples, fase de grupos, jogo extra, quartas de final, semifinal, final ou prova única), distribuir competidores em chaves/grupos com pontuação e índice técnico e registrar confrontos (vinculados a uma fase obrigatória e a um grupo opcional da mesma fase) com horários, local, placar, parciais, sinalização de W.O., vencedor e classificação final.

**Why this priority**: Garante que a camada de dados sustente integralmente todas as formas de disputa do Art. 17 do regulamento (de 3 a 10+ participantes, coletivas e provas individuais) desde o início, sem exigir reestruturação futura do banco.

**Independent Test**: Pode ser validada criando fases em ordem sequencial para uma categoria da edição, associando chaves e competidores, registrando confrontos com e sem grupo (ex.: fase de grupos vs. semifinal), lançando placares, parciais de sets e W.O., e confirmando o bloqueio de confrontos com grupo de outra fase ou competidores de outra categoria.

**Acceptance Scenarios**:

1. **Given** uma categoria habilitada na edição, **When** são criadas fases sequenciais (ex.: Fase de Grupos ordem 1, Jogo Extra ordem 2, Semifinal ordem 3, Final ordem 4) e chaves na Fase de Grupos, **Then** os competidores daquela categoria podem ser alocados às chaves com registro de pontos, índice técnico e classificação no grupo.
2. **Given** fases e chaves criadas, **When** um confronto é registrado na Fase de Grupos vinculado à Chave A da mesma fase, ou na Semifinal sem chave vinculada, **Then** o confronto é aceito com situação inicial Agendado e aceita horários previsto, de início e de encerramento, local e observações de súmula.
3. **Given** um confronto registrado na Semifinal, **When** tenta-se vinculá-lo a uma chave que pertence à Fase de Grupos, **Then** a operação é bloqueada.
4. **Given** um confronto válido e competidores da mesma categoria da edição, **When** são lançados placares, parciais detalhadas (como pontuação por set no voleibol), sinalização de W.O., indicação de vencedor ou ordem de chegada em prova individual, **Then** os resultados são armazenados; tentativas de incluir competidor de outra categoria são bloqueadas.

---

### User Story 5 - Ocorrências Disciplinares, Protestos e Vínculo de Contas de Acesso (Priority: P2)

Como **Comissão Disciplinar e Administrador**, quero registrar ocorrências ligadas à edição (expulsões com quantidade de jogos de suspensão, penalidades disciplinares, protestos com marcação de horário para conferência do prazo de 1 hora após o término do confronto, inscrições irregulares, ausências de responsável e W.O. por iniciativa da equipe) e manter contas de acesso identificadas por perfil operacional com vínculo opcional e exclusivo a uma pessoa cadastrada.

**Why this priority**: Fecha o ciclo completo de integridade regulatória (Títulos VIII e IX) e prepara a ponte de autorização necessária para as próximas fases de interface e segurança.

**Independent Test**: Pode ser validada registrando ocorrências de todos os tipos previstos com decisão da comissão e suspensão, além de criar contas de acesso para os seis perfis operacionais (tanto conta técnica sem vínculo civil quanto conta vinculada a uma pessoa única, bloqueando duplicidade de conta para a mesma pessoa).

**Acceptance Scenarios**:

1. **Given** uma edição e opcionalmente um confronto, competidor, participante de delegação e autor do registro, **When** uma ocorrência é registrada com tipo permitido (Expulsão, Penalidade Disciplinar, Protesto, Inscrição Irregular, Ausência de Responsável ou W.O. por Iniciativa da Equipe), descrição, horário de registro e número de jogos de suspensão não negativo, **Then** a ocorrência é persistida e pode receber decisão e horário de julgamento da comissão.
2. **Given** os seis perfis operacionais do sistema (Administrador, Secretaria, Chefe de Comissão, Auxiliar de Comissão, Mesário e Chefe de Delegação), **When** uma conta de acesso é criada sem vínculo a uma pessoa civil (ex.: conta administrativa técnica) ou vinculada a uma pessoa cadastrada, **Then** a conta é salva com perfil válido e indicador de conta ativa.
3. **Given** uma pessoa já vinculada a uma conta de acesso, **When** tenta-se vincular uma segunda conta à mesma pessoa, **Then** a operação é rejeitada.

---

### User Story 6 - Carga Inicial Oficial JIFMS 2026 e Prontidão Operacional (Priority: P3)

Como **Equipe de Implantação e Coordenação Geral**, quero inicializar o ambiente com os dados oficiais do Regulamento Geral JIFMS 2026 (os 10 campi do IFMS, a edição JIFMS Campo Grande 2026 com datas e parâmetros exatos, todas as modalidades e categorias com limites por naipe e placares de W.O. do Art. 12 e Art. 17, além de uma conta administrativa inicial) de forma repetível e sem duplicações, em ambiente configurado para português do Brasil e fuso horário de Mato Grosso do Sul.

**Why this priority**: Permite validar imediatamente todo o domínio com dados reais do evento de 2026 e garante que qualquer membro da equipe ou ambiente de verificação reproduza o mesmo ponto de partida sem trabalho manual.

**Independent Test**: Pode ser validada executando a carga inicial duas vezes consecutivas em um ambiente limpo e confirmando que existem exatamente os 10 campi do IFMS, a edição JIFMS Campo Grande 2026 com datas corretas, todas as modalidades/categorias com seus limites oficiais e nenhuma duplicação de registros.

**Acceptance Scenarios**:

1. **Given** um ambiente recém-inicializado, **When** a carga inicial oficial é executada, **Then** estão presentes os 10 campi do IFMS (Aquidauana, Campo Grande, Corumbá, Coxim, Dourados, Jardim, Naviraí, Nova Andradina, Ponta Porã e Três Lagoas), a edição JIFMS Campo Grande 2026 sediada em Campo Grande (evento de 26/05/2026 a 30/05/2026, inscrições de 01/05/2026 a 08/05/2026, realocação até 22/05/2026 23h59, ano mínimo de nascimento 2007), todas as modalidades individuais e coletivas com seus limites oficiais por naipe e placares de W.O., e uma conta inicial de Administrador.
2. **Given** um ambiente que já recebeu a carga inicial oficial, **When** a carga inicial é executada novamente, **Then** o processo conclui sem erros e mantém exatamente a mesma contagem de registros, sem criar duplicatas.
3. **Given** o ambiente de verificação automatizada configurado com paridade integral ao ambiente oficial, **When** a suíte de verificação é executada, **Then** todos os cenários de dados válidos e de bloqueio de violações de integridade são executados em ambiente isolado sem alterar os dados do ambiente de trabalho.

---

### Edge Cases

- **Estudante-atleta com frequência limítrofe**: Frequência de `75,00%` DEVE ser aceita; frequência de `74,99%` ou negativa ou acima de `100,00%` DEVE ser rejeitada.
- **Estudante-atleta em curso EAD ou FIC**: Mesmo com matrícula ativa e `100%` de frequência, DEVE ser rejeitado por vedação expressa do Art. 14, § 2º.
- **Campus sede versus campi visitantes**: Delegação do campus sede admite ausência de limite máximo de atletas (ilimitado); qualquer limite informado diferente de ilimitado DEVE ser estritamente maior que zero.
- **Modalidade individual com categoria por equipe**: Tênis de Mesa é uma modalidade classificada como Individual (Art. 12, § 1º), mas possui tanto a categoria Individual (limite 2 por naipe) quanto a categoria Equipe (sinalizada como disputa por equipe, limite 3 por naipe).
- **Confronto sem grupo vs. com grupo**: Confrontos em fases eliminatórias (Semifinal, Final, Jogo Extra) ou rodízio sem chaves não possuem grupo vinculado; confrontos com grupo informado DEVEM obrigatoriamente referenciar um grupo pertencente à mesma fase.
- **Remoção de grupo após confronto criado**: Caso um grupo seja removido, o confronto preservado não deve ficar com referência quebrada (desvincula o grupo mantendo o vínculo obrigatório com a fase).
- **Documento órfão**: Nenhum documento pode ser persistido sem vínculo a pelo menos um dos três contextos (pessoa, inscrição individual na delegação ou delegação).
- **Exclusão de pessoa vinculada a conta de acesso**: Caso um cadastro de pessoa seja removido (quando permitido), a conta de acesso associada não deve ficar com vínculo corrompido.
- **Protesto fora do prazo**: O confronto armazena a data/hora exata de encerramento e a ocorrência armazena a data/hora de registro, ambos com fuso horário, garantindo base exata para verificação posterior do prazo regulamentar de 1 hora (Art. 25).
- **Números de camisa e jogos de suspensão**: Número de camisa, quando informado, DEVE ser positivo (`> 0`); número de jogos de suspensão DEVE ser maior ou igual a zero (`>= 0`).

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: O sistema DEVE operar em português do Brasil (`pt-BR`) e adotar o fuso horário oficial de Mato Grosso do Sul (`America/Campo_Grande`) como referência para datas e janelas regulamentares.
- **FR-002**: O sistema DEVE dispor de ambiente de verificação automatizada isolado do ambiente de trabalho, porém executando sob o mesmo conjunto completo de regras de integridade estrutural do ambiente oficial.
- **FR-003**: O sistema DEVE armazenar campi com sigla única, nome, cidade, instituição (padrão `IFMS`, aceitando instituições convidadas como `IFMT`, `IFB`, `IFG` e `IF Goiano` para a etapa regional JIF-CO) e indicador de atividade.
- **FR-004**: O sistema DEVE armazenar edições de eventos com nome, ano (`>= 2000`), etapa permitida (`Intracampus`, `Estadual`, `Regional`, `Nacional`), campus sede, janelas de datas coerentes (início/fim do evento, início/fim das inscrições e limite de realocação) e parâmetros regulamentares configuráveis (ano de nascimento mínimo, limite de categorias individuais e coletivas por atleta, limite padrão de atletas por delegação, mínimo de servidores por delegação e prazo máximo de emissão do boletim em dias).
- **FR-005**: O sistema DEVE armazenar pessoas com nome completo, CPF único de 11 dígitos, RG opcional, data de nascimento, e-mail e telefone opcionais.
- **FR-006**: O sistema DEVE registrar membros das 8 comissões organizadoras por edição (Coordenação Geral, Desportos, Disciplinar, Recursos Materiais, Comunicação e Marketing, Cerimonial e Cultura, Infraestrutura e Logística, Saúde), com papel (`Presidente`, `Membro`, `Assessor Terceirizado`) e número de portaria, impedindo duplicidade da mesma pessoa na mesma comissão da mesma edição.
- **FR-007**: O sistema DEVE armazenar delegações por edição e campus (única por par edição/campus), suportando limite máximo de atletas positivo ou ausente/ilimitado (para campus sede) e registro de data/hora de ratificação no congresso técnico.
- **FR-008**: O sistema DEVE armazenar vínculos de pessoas em delegações (únicos por par delegação/pessoa), classificando o tipo de participação (`Estudante-Atleta`, `Chefe de Delegação`, `Servidor de Educação Física`, `Outro Servidor`, `Docente Externo`), situação da inscrição (`Pendente`, `Ratificada`, `Irregular`, `Excluída`, `Substituída`) e liberação de crachá.
- **FR-009**: O sistema DEVE exigir estruturalmente que todo vínculo do tipo `Estudante-Atleta` possua matrícula, curso, nível de curso válido, modalidade de ensino `Presencial` (vedando `EAD` e `FIC`), matrícula ativa verdadeira e percentual de frequência entre `75,00%` e `100,00%`.
- **FR-010**: O sistema DEVE armazenar documentos comprobatórios tipificados nos 10 tipos do regulamento, com endereço do arquivo, data de emissão opcional, situação de validação (`Enviado`, `Aprovado`, `Rejeitado`) e observação, exigindo vínculo a pelo menos um contexto (pessoa, inscrição na delegação ou delegação).
- **FR-011**: O sistema DEVE manter o catálogo de modalidades (com nome único e classificação Individual vs. Coletiva) e suas categorias (únicas por modalidade, com indicador de disputa por equipe).
- **FR-012**: O sistema DEVE permitir habilitar categorias por edição e naipe (`Masculino`, `Feminino`, `Misto`), registrando máximo de inscritos por delegação, mínimo de atletas em jogo, número de suplentes, mínimo de delegações para ocorrer competição (padrão 3) e placar padrão de W.O. (vencedor e perdedor).
- **FR-013**: O sistema DEVE registrar a inscrição de uma delegação em uma categoria habilitada garantindo obrigatoriamente que ambas pertençam à mesma edição.
- **FR-014**: O sistema DEVE registrar competidores (equipes, atletas individuais ou duplas) vinculados a uma inscrição delegação-categoria, com nome de exibição, colocação final opcional e indicador de desclassificação, garantindo pertencimento à mesma delegação e à mesma categoria da edição.
- **FR-015**: O sistema DEVE vincular integrantes (participantes da delegação) a competidores com função (`Titular`, `Suplente`, `Técnico`) e número de camisa positivo opcional, garantindo obrigatoriamente que o integrante pertença à mesma delegação do competidor e sem duplicidade no mesmo competidor.
- **FR-016**: O sistema DEVE suportar fases de competição ordenadas por categoria da edição (`Rodízio Simples`, `Fase de Grupos`, `Jogo Extra`, `Quartas de Final`, `Semifinal`, `Final`, `Prova Única`), chaves/grupos pertencentes à fase e à categoria da edição, e alocação de competidores em chaves com pontos, índice técnico e classificação, garantindo que chave e competidor pertençam à mesma categoria da edição.
- **FR-017**: O sistema DEVE registrar confrontos vinculados obrigatoriamente a uma fase da categoria da edição e opcionalmente a um grupo que pertença obrigatoriamente à mesma fase, contendo rodada, horários (previsto, início, fim), local, situação (`Agendado`, `Em Andamento`, `Encerrado`, `W.O.`, `Cancelado`) e observações de súmula, bem como os resultados por competidor (placar, parciais estruturadas, sinalização de W.O., vencedor e ordem de posição) garantindo que confronto e competidor pertençam à mesma categoria da edição.
- **FR-018**: O sistema DEVE registrar ocorrências disciplinares e protestos ligados à edição (e opcionalmente a confronto, competidor, participante de delegação e autor do registro), classificados nos 6 tipos regulamentares (`Expulsão`, `Penalidade Disciplinar`, `Protesto`, `Inscrição Irregular`, `Ausência de Responsável`, `W.O. por Iniciativa da Equipe`), com descrição, data/hora de registro, jogos de suspensão (`>= 0`), decisão e data/hora de julgamento.
- **FR-019**: O sistema DEVE estender as contas de acesso para suportar perfil operacional obrigatório entre os 6 papéis definidos (`Administrador`, `Secretaria`, `Chefe de Comissão`, `Auxiliar de Comissão`, `Mesário`, `Chefe de Delegação`), indicador de conta ativa e vínculo opcional e exclusivo a uma pessoa cadastrada.
- **FR-020**: O sistema DEVE fornecer carga inicial idempotente com os 10 campi do IFMS, a edição JIFMS Campo Grande 2026, todas as modalidades e categorias oficiais com os limites por naipe do Art. 12 e placares de W.O. do Art. 17 § 5º-A, além de uma conta inicial de Administrador para operação local.

### Key Entities

- **Campus**: Unidade institucional participante ou sede de uma edição (sigla única, nome, cidade, instituição, status ativo).
- **Evento**: Edição específica dos jogos (nome, ano, etapa, campus sede, janelas oficiais de datas e parâmetros regulamentares configuráveis).
- **Pessoa**: Cadastro civil único reutilizável entre edições (nome completo, CPF único, RG, data de nascimento, e-mail, telefone).
- **Usuário (Conta de Acesso)**: Credencial de autenticação no sistema com perfil operacional global, status ativo e vínculo opcional 1:1 com uma Pessoa.
- **Comissão Organizadora**: Designação por portaria de uma Pessoa para uma das 8 comissões de um Evento com papel definido.
- **Delegação**: Representação oficial de um Campus em um Evento (limite de atletas configurável ou ilimitado para o campus sede, data de ratificação).
- **Participante da Delegação**: Vínculo de uma Pessoa a uma Delegação com papel (estudante-atleta, chefe de delegação, servidores, docente externo), situação de inscrição, liberação de crachá e dados acadêmicos ou funcionais.
- **Documento**: Comprovante digital enviado e sujeito à validação, vinculado obrigatoriamente a uma Pessoa, a um Participante da Delegação ou a uma Delegação.
- **Modalidade**: Esporte oficial do regulamento, classificado como individual ou coletivo.
- **Categoria**: Subdivisão de uma Modalidade (ex.: Principal, Individual, Equipe, provas específicas), indicando se a disputa ocorre por equipe.
- **Categoria do Evento**: Habilitação de uma Categoria em um Evento e naipe específico, com limites de inscrição, mínimo para jogo, suplentes, mínimo de delegações e placar de W.O.
- **Inscrição Delegação-Categoria**: Confirmação de participação de uma Delegação em uma Categoria do Evento, com situação e data de inscrição.
- **Competidor**: Unidade competitiva efetiva em uma Categoria do Evento (1 equipe em modalidades coletivas; 1 atleta ou dupla em modalidades individuais), com nome de exibição, colocação final e sinalização de desclassificação.
- **Integrante do Competidor**: Associação de um Participante da Delegação a um Competidor com função (Titular, Suplente, Técnico) e número de camisa.
- **Fase de Competição**: Etapa competitiva ordenada de uma Categoria do Evento (rodízio, grupos, jogo extra, eliminatórias ou prova única).
- **Grupo (Chave)**: Subdivisão de competidores pertencente a uma Fase de Competição.
- **Participação em Grupo**: Posição de um Competidor em um Grupo com pontuação, índice técnico e classificação.
- **Confronto**: Partida ou bateria pertencente a uma Fase (e opcionalmente a um Grupo da mesma fase), com programação, horários reais, local, situação e observações de súmula.
- **Resultado de Confronto**: Desempenho de um Competidor em um Confronto (placar, parciais detalhadas, W.O., vencedor, ordem de posição).
- **Ocorrência**: Registro disciplinar, administrativo ou protesto vinculado a um Evento (e opcionalmente a confronto, competidor, participante e autor), com suspensão e decisão da comissão.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: 100% das 20 entidades de domínio (18 entidades esportivas/regulamentares + contas de acesso + catálogos fechados de valores) são inicializadas de forma limpa e reproduzível em ambiente novo sem erros manuais.
- **SC-002**: 100% das tentativas automatizadas de violar regras estruturais críticas (estudante EAD/FIC, frequência inferior a 75%, matrícula inativa, cruzamento de delegações/edições diferentes, confronto vinculado a grupo de outra fase, documento sem contexto, duplicidade de conta para a mesma pessoa e datas incoerentes) são rejeitadas automaticamente.
- **SC-003**: A carga inicial oficial do JIFMS Campo Grande 2026 produz exatamente os 10 campi do IFMS, 1 edição estadual sediada em Campo Grande com as janelas oficiais de maio/2026 e 100% das modalidades, limites por naipe (Art. 12) e placares de W.O. (Art. 17 § 5º-A), mantendo contagem inalterada após execuções repetidas (idempotência de 100%).
- **SC-004**: 100% dos cenários de verificação automatizada executam em ambiente isolado sem modificar ou contaminar o ambiente operacional principal.
- **SC-005**: Todas as 6 jornadas de usuário (US1 a US6) possuem cobertura de verificação automatizada aprovada integralmente, permitindo avançar diretamente para as próximas fases (autenticação/telas e fluxos de inscrição) sem alterações estruturais bloqueantes no domínio.

## Assumptions

- **Escopo delimitado à Fase 0 + Fase 1**: Esta especificação cobre a prontidão operacional do ambiente (localização `pt-BR`, fuso `America/Campo_Grande`, isolamento de verificação), a estrutura completa do domínio com suas regras estruturais de integridade, o vínculo de contas de acesso aos perfis operacionais e a carga inicial oficial do JIFMS 2026. Telas de login, painéis administrativos, formulários de inscrição, motor de geração automática de chaves, interface de mesários e portal público serão especificados nas fases seguintes (Fases 2 a 7).
- **Regras dinâmicas multi-registro nas próximas fases**: Validações que dependem de contagens agregadas em tempo de inscrição — como teto de 30 atletas por delegação, mínimo de 2 servidores, idade máxima de 19 anos (nascidos a partir de 2007), limite de 2 modalidades coletivas e 2 individuais por atleta, janela de 30 dias do boletim e janela de 1 hora para protesto — têm todos os campos e vínculos necessários garantidos nesta fase e terão sua lógica de fluxo/bloqueio implementada na camada de regras da Fase 4 (Inscrições) e Fase 6 (Operação ao Vivo).
- **Catálogo de modalidades do Art. 12**: A carga inicial contemplará as 10 modalidades oficiais do Regulamento Geral JIFMS 2026 — Individuais: Atletismo (20), Vôlei de Praia (2), Tênis de Mesa Individual (2) e Equipe (3), Judô (9), Xadrez (4), Natação (10); Coletivas: Basquetebol (10, W.O. 20x0), Futsal (10, W.O. 1x0), Handebol (12, W.O. 1x0) e Voleibol (11, W.O. 2x0) — nos naipes Masculino e Feminino.
- **Instituição padrão**: Os 10 campi oficiais do IFMS são carregados por padrão; instituições parceiras da etapa regional JIF-CO (`IFMT`, `IFB`, `IFG`, `IF Goiano`) são suportadas pelo cadastro sem necessidade de carga inicial obrigatória para a etapa estadual.
- **Autenticação base pré-existente**: A entidade de contas de acesso reaproveita a base de contas existente no projeto, acrescentando perfil operacional, status ativo e vínculo opcional à pessoa civil.
