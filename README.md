# Pão Nosso — Sistema de Cadastro de Produtos

Aplicação web desenvolvida em **PHP, MySQL e PDO** para cadastrar e administrar os produtos de uma padaria. O sistema permite visualizar os produtos registrados, adicionar novos itens, editar informações e excluir cadastros.

O projeto foi finalizado e publicado em uma hospedagem com suporte a PHP e MySQL.

<p align="center">
  <a href="https://paonosso.rf.gd/salvo.php"><strong>🌐 Acessar o sistema publicado</strong></a>
  &nbsp;·&nbsp;
  <a href="https://github.com/kayolindo58/estoque-padaria"><strong>💻 Repositório no GitHub</strong></a>
</p>

---

## Sobre o projeto

O **Pão Nosso** é um projeto de desenvolvimento web com foco na construção de um CRUD (*Create, Read, Update, Delete*) utilizando PHP e banco de dados relacional.

A aplicação foi pensada como um pequeno sistema administrativo para uma padaria. A partir de uma interface web, o usuário consegue manter um catálogo de produtos com nome e preço, enquanto as operações de cadastro, consulta, edição e exclusão são processadas no servidor e persistidas no MySQL.

O projeto também aplica conceitos importantes de backend, como conexão com banco de dados por PDO, consultas preparadas, validação de entradas, controle de requisições HTTP e proteção contra saída HTML não escapada.

## Funcionalidades

- **Listagem de produtos:** consulta os registros armazenados no banco e exibe nome e preço.
- **Cadastro de produtos:** formulário para inserir um novo produto.
- **Edição de produtos:** carrega um registro pelo identificador e permite atualizar nome e preço.
- **Exclusão de produtos:** remove um registro após confirmação do usuário.
- **Persistência de dados:** mantém os cadastros no MySQL, mesmo após encerrar a sessão ou acessar o sistema novamente.
- **Validação no backend:** verifica campos obrigatórios, tamanho do nome e formato e valor do preço.
- **Formatação monetária:** apresenta os preços no padrão brasileiro, com vírgula decimal.
- **Interface responsiva:** layout adaptável a diferentes tamanhos de tela.

## Demonstração

A aplicação está disponível publicamente:

**[https://paonosso.rf.gd/salvo.php](https://paonosso.rf.gd/salvo.php)**

A página publicada permite consultar os produtos cadastrados e acessar os formulários de inclusão e edição. As operações são executadas pelo backend PHP e refletem os dados persistidos no banco de dados da hospedagem.

## Tecnologias utilizadas

| Tecnologia | Utilização |
|---|---|
| PHP | Lógica de backend, validação e processamento das operações |
| MySQL | Armazenamento dos produtos |
| PDO | Conexão com o banco e execução de consultas parametrizadas |
| SQL | Criação do banco de dados e da tabela |
| HTML5 | Estrutura das páginas e formulários |
| CSS3 | Estilização e adaptação da interface |
| Git e GitHub | Versionamento e hospedagem do código-fonte |

## Fluxo da aplicação

O sistema segue o fluxo básico de um CRUD:

1. **Read — Consulta:** `salvo.php` consulta os produtos no banco e apresenta a listagem.
2. **Create — Cadastro:** `novo.php` apresenta o formulário e `salvar.php` valida e grava o novo produto.
3. **Update — Atualização:** `editar.php` carrega os dados do produto selecionado e `atualizar.php` processa as alterações.
4. **Delete — Exclusão:** `excluir.php` recebe a solicitação de exclusão, valida o identificador e remove o registro.

Após cadastrar ou editar um produto, o sistema redireciona o usuário para a listagem atualizada.

## Estrutura do projeto

```text
estoque-padaria/
├── README.md
├── index.php
├── salvo.php
├── novo.php
├── salvar.php
├── editar.php
├── atualizar.php
├── excluir.php
├── conexao.php
└── index.sql
```

### Responsabilidade dos arquivos

| Arquivo | Responsabilidade |
|---|---|
| `index.php` | Redireciona a entrada principal para a listagem de produtos. |
| `salvo.php` | Consulta os produtos no banco e renderiza a tabela com as ações disponíveis. |
| `novo.php` | Exibe o formulário de cadastro de um produto. |
| `salvar.php` | Recebe, valida e insere um novo produto no banco de dados. |
| `editar.php` | Busca um produto pelo ID e apresenta o formulário preenchido para edição. |
| `atualizar.php` | Valida e atualiza os dados de um produto existente. |
| `excluir.php` | Processa a exclusão de um produto. |
| `conexao.php` | Cria a conexão PDO com o MySQL e configura o modo de erro e retorno dos resultados. |
| `index.sql` | Cria o banco de dados e a tabela utilizados pela aplicação. |

## Banco de dados

O projeto utiliza o banco de dados `loja_pdo` e a tabela `produtos`.

| Campo | Tipo | Descrição |
|---|---|---|
| `id` | INT, AUTO_INCREMENT | Identificador único e chave primária. |
| `nome` | VARCHAR(100) | Nome do produto. |
| `preco` | DECIMAL(10,2) | Preço do produto. |

A estrutura é criada pelo arquivo `index.sql`, que utiliza o mecanismo InnoDB e o conjunto de caracteres `utf8mb4`.

> **Escopo atual:** apesar do nome do repositório, a versão implementada administra o cadastro de produtos e seus preços. Ainda não há controle de quantidade, entradas e saídas, fornecedores, validade ou alertas de estoque mínimo.

## Como executar localmente

### Pré-requisitos

- PHP instalado e disponível no terminal.
- MySQL ou MariaDB.
- Extensão PDO MySQL habilitada no PHP.
- Servidor local, como XAMPP, WAMP ou ambiente equivalente.

### 1. Clonar o repositório

```bash
git clone https://github.com/kayolindo58/estoque-padaria.git
cd estoque-padaria
```

### 2. Criar o banco de dados

Execute o conteúdo de `index.sql` no MySQL ou pelo phpMyAdmin. O script cria o banco `loja_pdo` e a tabela `produtos`.

### 3. Configurar a conexão

Ajuste as credenciais em `conexao.php` para corresponder ao seu ambiente local:

```php
$servername = "localhost";
$username = "seu_usuario";
$password = "sua_senha";
$dbname = "loja_pdo";
```

Não utilize credenciais de produção em um ambiente público ou em repositórios compartilhados.

### 4. Iniciar o servidor PHP

Na pasta do projeto, execute:

```bash
php -S localhost:8000
```

Acesse no navegador:

```text
http://localhost:8000/
```

A página inicial redireciona para `salvo.php`.

## Conceitos aplicados

- **CRUD:** implementação das quatro operações fundamentais de manipulação de registros.
- **PDO:** abstração de acesso ao banco de dados e execução de comandos SQL.
- **Prepared statements:** consultas parametrizadas para inserir, consultar, atualizar e excluir registros.
- **Validação no servidor:** os dados são verificados no PHP, independentemente das restrições dos campos HTML.
- **Tratamento de erros:** respostas HTTP apropriadas para métodos não permitidos, dados inválidos, registros inexistentes e falhas internas.
- **Escapamento de saída:** uso de `htmlspecialchars()` na renderização de conteúdo textual.
- **Sessões e CSRF:** geração e validação de token CSRF no fluxo de exclusão.
- **Redirecionamento após operações:** retorno à listagem depois de cadastrar ou atualizar um registro.

## Possíveis evoluções

O projeto pode evoluir de um cadastro simples para um sistema de controle de estoque mais completo:

- [ ] Adicionar quantidade disponível por produto.
- [ ] Registrar entradas e saídas de mercadorias.
- [ ] Exibir o histórico de movimentações.
- [ ] Implementar alertas de estoque mínimo.
- [ ] Adicionar categorias e fornecedores.
- [ ] Implementar autenticação e níveis de acesso.
- [ ] Reforçar a proteção CSRF em todos os formulários que alteram dados.
- [ ] Criar testes automatizados para as operações do CRUD.

---

**Projeto finalizado** — desenvolvido para consolidar conhecimentos de PHP, MySQL, PDO, SQL, formulários e operações CRUD em uma aplicação web publicada.
