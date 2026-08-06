# OrtoColuna Care — Avaliação de Pacientes

Plugin WordPress para captar a avaliação dos pacientes no pós-tratamento e acompanhar a
evolução ao longo dos meses.

O paciente entra com o CPF, faz o cadastro **uma única vez** e já responde o questionário.
No retorno seguinte ele informa o CPF de novo e responde apenas o próximo período pendente.
Os dados vão se acumulando e alimentam o painel do médico.

---

## Instalação

1. Copie a pasta `ortocoluna-care/` para `wp-content/plugins/`.
2. Ative **OrtoColuna Care – Avaliação de Pacientes** em *Plugins*.
3. Crie as páginas e cole os shortcodes (tabela abaixo).

Na ativação o plugin cria as tabelas, o perfil *Médico / Equipe Clínica* e um questionário
inicial já preenchido com o conteúdo dos layouts (VAS, Seção 1, Seção 2 e Macnab).

## Shortcodes

| Shortcode | Onde usar | Acesso |
|---|---|---|
| `[occ_portal_paciente]` | Página pública do paciente | Aberto (identificação por CPF) |
| `[occ_painel_medico]` | Painel de gestão, gráficos e relatório global | Login + permissão |
| `[occ_formulario_avaliacao]` | Formulário completo para a equipe preencher pelo paciente | Login + permissão |

Atributos opcionais:

- `[occ_portal_paciente titulo="Diário de Recuperação"]`
- `[occ_painel_medico por_pagina="20"]`

## Área administrativa

Menu **Avaliações** no wp-admin:

- **Pacientes** — lista dos cadastros, avaliações por período e exportação em CSV.
- **Perguntas** — adiciona, edita, reordena, ativa/desativa e remove as perguntas que
  aparecem para o paciente.
- **Configurações** — períodos de retorno, lista de procedimentos, segurança do acesso,
  consentimento e carregamento do Bootstrap.

### Perguntas

Cada pergunta tem enunciado, texto de apoio, tipo de resposta, alternativas com pontuação
e ordem. Tipos disponíveis: lista suspensa, múltipla escolha, caixas de seleção, escala
deslizante, número, texto curto, texto longo e data.

Duas perguntas podem receber um **papel especial**, que é o que liga o questionário aos
gráficos:

- **Nível de dor (VAS)** — alimenta a curva de evolução e a redução média de dor.
  Use com escala deslizante ou número.
- **Desfecho (Macnab)** — alimenta a taxa de sucesso e os rankings por procedimento.
  Use com lista suspensa ou múltipla escolha, com os valores `Excelente`, `Bom`,
  `Satisfatório` e `Insatisfatório`.

Só pode existir uma pergunta de cada papel; ao marcar uma nova, a anterior é liberada
automaticamente.

Excluir uma pergunta **não apaga o histórico**: as respostas já registradas guardam o
enunciado da época, então os relatórios antigos continuam legíveis.

### Períodos de retorno

Padrão: Pré-Procedimento, 2º, 3º, 6º e 12º Mês. Podem ser alterados livremente. O paciente
sempre vê apenas o próximo período ainda não respondido.

O identificador (`slug`) fica gravado no banco — evite alterá-lo depois que já houver
respostas, senão o período antigo deixa de ser reconhecido.

## Permissões

| Capacidade | Permite |
|---|---|
| `occ_view_reports` | Ver o painel médico, os prontuários e os relatórios |
| `occ_manage_evaluations` | Além do acima: gerenciar perguntas, configurações e excluir pacientes |

O administrador recebe as duas na ativação. O perfil **Médico / Equipe Clínica**
(`occ_medico`) recebe apenas a de leitura — use-o para a equipe que não deve mexer na
configuração.

## Sobre a segurança do acesso por CPF

O fluxo pedido usa o CPF como identificação. Vale registrar que **o CPF não é um segredo**:
quem souber o número de um paciente consegue abrir o histórico clínico dele. O plugin foi
entregue com o fluxo solicitado e com estas proteções:

- **Data de nascimento como segunda checagem** — opcional, desligada por padrão, em
  *Configurações → Acesso do paciente*. **Recomendo ligar.**
- **Limite de tentativas por IP** — bloqueia varredura de CPFs (padrão: 5 tentativas a cada
  15 minutos).
- **Validação do dígito verificador** — CPFs inventados são recusados antes de qualquer
  consulta ao banco.
- **Sessão com token** — depois da identificação o navegador guarda um token temporário; o
  CPF não volta a trafegar a cada requisição.
- **CPF mascarado** no painel médico e na exportação (`***.***.247-25`).
- **Termo de consentimento** exigido no cadastro (texto editável).

Se o acompanhamento for de dados clínicos sensíveis, considere também servir o site em
HTTPS e restringir a página do painel médico por IP ou VPN.

## Personalização visual

O plugin carrega Bootstrap 5 e Bootstrap Icons via CDN. Se o seu tema já usa Bootstrap,
desmarque as opções em *Configurações → Estilos* para evitar conflito.

Os três templates podem ser sobrescritos pelo tema, sem editar o plugin — basta criar:

```
seu-tema/ortocoluna-care/portal-paciente.php
seu-tema/ortocoluna-care/painel-medico.php
seu-tema/ortocoluna-care/formulario-avaliacao.php
```

## Ganchos para desenvolvedores

```php
// Após o cadastro de um paciente.
do_action( 'occ_paciente_cadastrado', $patient_id, $dados );

// Após o registro de uma avaliação — útil para disparar e-mail ou WhatsApp.
do_action( 'occ_avaliacao_registrada', $evaluation_id, $patient_id, $dados );

// Quais classificações Macnab contam como sucesso nos indicadores.
apply_filters( 'occ_success_outcomes', array( 'Excelente', 'Bom' ) );

// Capacidades exigidas.
apply_filters( 'occ_reports_capability', 'occ_view_reports' );
apply_filters( 'occ_manage_capability', 'occ_manage_evaluations' );
```

## Estrutura do banco

| Tabela | Conteúdo |
|---|---|
| `{prefix}occ_patients` | Cadastro do paciente (CPF único, diagnóstico, procedimento) |
| `{prefix}occ_questions` | Perguntas configuráveis, com alternativas em JSON |
| `{prefix}occ_evaluations` | Uma linha por período respondido (dor, Macnab, pontuação) |
| `{prefix}occ_answers` | Resposta a resposta, com o enunciado da época preservado |

Ao desinstalar o plugin os dados são **mantidos** por padrão. Para apagá-los, marque a
opção correspondente em *Configurações → Desinstalação* antes de excluir o plugin.

## Requisitos

WordPress 5.8+, PHP 7.4+.
