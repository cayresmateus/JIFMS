# JIFMS Constitution

## Core Principles

### I. Fidelidade ao Regulamento Geral (Fonte Única da Verdade)

Toda entidade de domínio, prazo, limite de inscrição, forma de disputa, critério de elegibilidade, placar de W.O. e ocorrência disciplinar DEVE refletir fielmente o **Regulamento Geral dos Jogos do Instituto Federal de Mato Grosso do Sul (JIFMS)**, iniciando pela edição JIFMS Campo Grande 2026.

- Inscrições, delegações, chaves, confrontos, súmulas, boletins e quadros de medalhas DEVEM derivar de uma única base oficial, eliminando controles paralelos em planilhas.
- Parâmetros que variam por edição (datas de evento/inscrição/realocação, ano de nascimento mínimo, limite de atletas por delegação, mínimo de servidores, prazo de boletim e limites/placares de W.O. por categoria) DEVEM ser configuráveis por evento, evitando valores fixos espalhados pelo código.

**Justificativa**: O sistema opera sob regras institucionais formais que mudam de edição para edição e exigem rastreabilidade auditável entre secretaria, comissões, mesários e comunidade.

### II. Vocabulário Ubíquo em Português do Domínio

O domínio esportivo e institucional do JIFMS DEVE usar **português** de forma consistente em nomes de tabelas, colunas, Models, Enums, rotas de negócio e testes descritivos (`campi`, `eventos`, `delegacoes`, `competidores`, `confrontos`, `ocorrencias`, `Evento`, `Delegacao`, `Confronto`, `Ocorrencia`), preservando o vocabulário oficial do regulamento.

- O núcleo de infraestrutura padrão do Laravel (`users`, `password_reset_tokens`, `sessions`, `cache`, `jobs`, `User`) DEVE permanecer em inglês conforme convenção do framework.
- Toda interface de usuário, mensagens de validação, rótulos de enum (`label()`), relatórios e comunicação oficial DEVEM ser em português do Brasil (`pt-BR`), operando no fuso horário oficial de Mato Grosso do Sul (`America/Campo_Grande`).

**Justificativa**: Elimina traduções artificiais de termos regulamentares (como *campus/campi*, *naipe*, *súmula*, *crachá*, *congresso técnico*, *rodízio simples*) e alinha código, banco de dados e equipe institucional.

### III. Integridade Forte em PostgreSQL (Paridade Produção e Teste)

**PostgreSQL 16** é o único motor de banco de dados suportado pelo projeto — tanto em execução quanto na suíte de testes automatizados (via banco dedicado `jifms_testing`). SQLite em memória NÃO DEVE ser usado para validar migrations ou regras de domínio.

- Restrições estruturais e invariantes críticos DEVEM ser garantidos diretamente no banco de dados por meio de `CHECK` constraints e chaves estrangeiras compostas que assegurem pertencimento ao mesmo contexto (`evento_id`, `delegacao_id`, `evento_categoria_id` e `fase_id`).
- Domínios fechados DEVEM ser persistidos como colunas `VARCHAR` protegidas por `CHECK (coluna IN (...))` no PostgreSQL e pareadas com PHP Backed Enums, combinando integridade rígida no banco com evolução segura de migrations sem bloqueios de `ALTER TYPE`.
- Dados semiestruturados de súmula (como parciais de sets em voleibol) DEVEM usar `JSONB`, e registros temporais com janela regulatória DEVEM usar `TIMESTAMPTZ`.

**Justificativa**: Garante que violações graves (estudante EAD/FIC, frequência inferior a 75%, atleta vinculado a delegação alheia ou confronto em grupo de outra fase) sejam impossíveis mesmo fora da camada de interface, com 100% de paridade entre teste e produção.

### IV. Separação entre Identidade Civil e Credencial de Acesso

Dados civis de participantes DEVEM residir em `pessoas` (com CPF único) e credenciais de autenticação em `users`, conectados por `users.pessoa_id` opcional e único (`nullable`, `unique`).

- Contas técnicas de administração podem existir sem vínculo civil (`pessoa_id = NULL`), enquanto servidores, chefes de delegação e membros de comissão vinculam sua conta à respectiva pessoa cadastrada.
- O controle de acesso DEVE combinar um perfil operacional global em `users.perfil` (`Administrador`, `Secretaria`, `ChefeComissao`, `AuxiliarComissao`, `Mesario`, `ChefeDelegacao`) com escopos contextuais por edição, delegação e comissão registrados em `comissao_organizadora` e `pessoas_delegacoes`.
- Toda ação sensível DEVE ser autorizada via `Policies` ou `Gates` explícitos, respeitando o princípio do menor privilégio.

**Justificativa**: A maioria das pessoas no sistema (estudantes-atletas) não precisa de login administrativo, mas pode possuir histórico multi-edição; separar identidade civil de acesso simplifica o cadastro e protege dados pessoais.

### V. Qualidade Verificável e Convenções Laravel 13

Todo código da aplicação DEVE seguir estritamente as convenções do **Laravel 13**, **PHP 8.5** e as diretrizes definidas em `CLAUDE.md`:

- Uso obrigatório de declarações explícitas de tipo em parâmetros e retornos, chaves em todas as estruturas de controle, promoção de propriedades no construtor e atributos nativos do Laravel 13 em Models (`#[Table]`, `#[Fillable]`, `#[Hidden]`).
- Chaves de PHP Backed Enums DEVEM usar `TitleCase` com valores estáveis em `UPPER_SNAKE_CASE` correspondentes às constraints do PostgreSQL.
- Todo Model de domínio DEVE ser acompanhado por `Factory` expressiva e, quando aplicável ao regulamento, `Seeder` idempotente.
- Testes automatizados com **Pest 5** DEVEM cobrir tanto os fluxos felizes quanto as tentativas de violação das constraints do banco e regras de elegibilidade.
- Todo código PHP modificado DEVE passar por formatação com **Laravel Pint** (`vendor/bin/pint --dirty --format agent`) antes de ser considerado concluído.

**Justificativa**: Mantém base de código previsível, fácil de auditar e livre de regressões ao longo de todas as fases do sistema.

### VI. Desenvolvimento Orientado a Especificação (Spec-First)

Nenhuma funcionalidade ou camada de domínio DEVE ser implementada sem especificação validada (`spec.md`), plano técnico (`plan.md`) e lista de tarefas rastreáveis (`tasks.md`) sob `specs/`.

- Especificações DEVEM descrever **o quê** e **por quê** em linguagem de negócio, com cenários de aceite independentemente testáveis e critérios de sucesso mensuráveis e agnósticos de tecnologia.
- Decisões arquiteturais e detalhes de stack pertencem exclusivamente à Constituição e aos planos técnicos, nunca às especificações de requisitos.

**Justificativa**: Evita retrabalho estrutural e garante alinhamento contínuo entre as regras do Regulamento Geral e o software entregue.

## Restrições Tecnológicas, Segurança e Padrão Visual

- **Stack oficial**: PHP 8.5, Laravel 13, PostgreSQL 16 (Docker `compose.yaml`), Blade, Tailwind CSS v4, Vite, Pest 5 e Laravel Pint. Novas dependências externas NÃO DEVEM ser adicionadas sem justificativa explícita e aprovação.
- **Proteção de dados de menores (ECA / LGPD)**: Estudantes-atletas possuem até 19 anos (incluindo menores de idade). CPF, RG, fotos 3x4, boletins de frequência e termos de responsáveis DEVEM ser tratados como dados restritos, nunca expostos no portal público e sempre protegidos por autorização por perfil e contexto.
- **Identidade visual e UX**: A interface DEVE seguir integralmente `PRODUCT.md` e `DESIGN.md`, ancorada na identidade institucional do IFMS, com clareza por papel operacional e padrão administrativo limpo e direto.

## Fluxo de Desenvolvimento e Portões de Qualidade

1. **Especificação**: Criar e validar `specs/<NNN-nome>/spec.md` + `checklists/requirements.md` sem marcadores `[NEEDS CLARIFICATION]` pendentes.
2. **Planejamento e Tarefas**: Gerar plano técnico e tarefas ordenadas por dependência, verificando conformidade com esta Constituição.
3. **Implementação incremental**: Executar tarefas via comandos Artisan (`php artisan make:... --no-interaction`), mantendo migrations reversíveis, seeders idempotentes e cobertura de testes Pest no PostgreSQL.
4. **Portão de saída obrigatório**: Antes de finalizar qualquer entrega de código, DEVEM passar sem erros:
   - `php artisan migrate:fresh --seed` (integridade do schema e seeders no PostgreSQL);
   - `php artisan test --compact` (todos os testes Pest aprovados contra `jifms_testing`);
   - `vendor/bin/pint --dirty --format agent` (conformidade de estilo).

## Governance

- Esta Constituição prevalece sobre convenções informais ou decisões pontuais de implementação.
- Emendas exigem justificativa documentada, atualização de versão semântica (`MAJOR` para remoção/redefinição incompatível de princípio; `MINOR` para novo princípio ou expansão relevante; `PATCH` para esclarecimentos editoriais) e revisão de impacto sobre especificações e planos ativos.
- Toda revisão de plano técnico ou pull request DEVE verificar aderência aos seis Princípios Fundamentais e aos Portões de Qualidade.

**Version**: 1.0.0 | **Ratified**: 2026-12-16 | **Last Amended**: 2026-12-16
