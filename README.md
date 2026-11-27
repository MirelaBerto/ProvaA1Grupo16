# ProvaA1Grupo16 — Cadastro de Perfumes

Sistema web em **PHP + MySQL** para gerenciar perfumes, desenvolvido para a Prova A1 da disciplina de Programação Web do curso de Ciência da Computação da UDF. O visual usa o framework **Materialize CSS** nas cores `deep-orange` (fundo) e `deep-orange-text` (texto). O relatório em PDF é gerado com **FPDF**.

![Tela de alteração](docs/alterar.png)

## Funcionalidades

- **Incluir** um perfume
- **Alterar**: escolha o perfume e edite o formulário, que já vem preenchido
- **Excluir**, com confirmação
- **Pesquisar** por nome, marca ou fragrância, ou listar todos
- **Relatório em PDF** com todos os perfumes, total cadastrado e preço médio

| Pesquisa | Relatório em PDF |
|---|---|
| ![Pesquisa](docs/pesquisa.png) | ![Relatório](docs/relatorio.png) |

## Estrutura

```text
ProvaA1Grupo16/
├── index.php                 # Menu principal
├── formIncluirPerfume.php    # Formulário de inclusão
├── incluirPerfume.php        # Grava o perfume no banco
├── formAlterarPerfume.php    # Escolhe e edita um perfume
├── alterarPerfume.php        # Grava a alteração
├── formExcluirPerfume.php    # Escolhe e confirma a exclusão
├── excluirPerfume.php        # Exclui o perfume
├── menuPesquisarPerfume.php  # Tela de pesquisa
├── pesquisarPerfume.php      # Resultado da pesquisa
├── relatorioPerfume.php      # Relatório em PDF (FPDF)
├── includes/                 # Cabeçalho, rodapé, conexão, data e funções
├── css/ e js/                # Materialize CSS 1.0.0
├── fpdf/                     # Biblioteca FPDF
└── banco/provaA1.sql         # Script da base provaA1 e da tabela Perfume
```

## Tabela `Perfume`

| Campo | Tipo |
|---|---|
| `perCodigo` | INT, chave primária, auto incremento |
| `perNome` | VARCHAR(100) |
| `perMarca` | VARCHAR(60) |
| `perFragrancia` | VARCHAR(60) |
| `perVolume` | INT (ml) |
| `perPreco` | DECIMAL(10,2) |
| `perDataFabricacao` | DATE |

## Como executar (XAMPP)

1. Copie a pasta `ProvaA1Grupo16` para `C:\xampp\htdocs\`.
2. No XAMPP, inicie o **Apache** e o **MySQL**.
3. No **phpMyAdmin** (http://localhost/phpmyadmin), abra a aba **SQL** e execute o conteúdo de `banco/provaA1.sql`.
4. Acesse http://localhost/ProvaA1Grupo16/.

A conexão usa `root` sem senha, como no padrão do XAMPP. Para mudar, edite `includes/conectarBD.php`.

## Autoras

- Maria Fernanda de Oliveira Barcelos
- Marina Santana
- Mirela Raissa Berto da Silva
- Yasmin de Souza Vieira
