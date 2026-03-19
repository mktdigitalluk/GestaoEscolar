# Documentação do Sistema de Gestão Escolar

## 1. Introdução

Este documento detalha o desenvolvimento e a utilização do Sistema de Gestão Escolar, uma aplicação web projetada para auxiliar escolas no gerenciamento de alunos, turmas e matrículas, além de gerar relatórios de chamadas. O sistema foi construído com foco em **Programação Orientada a Objetos (POO)** e segue o padrão de arquitetura **MVC (Model-View-Controller)**, garantindo modularidade, escalabilidade e fácil manutenção.

## 2. Tecnologias Utilizadas

O sistema foi desenvolvido utilizando as seguintes tecnologias:

*   **Backend**: PHP 8.1+
*   **Banco de Dados**: MySQL 8.0+
*   **Frontend**: HTML5, CSS3 (Bootstrap 5), JavaScript (se necessário)
*   **Gerenciamento de Dependências**: Composer
*   **Testes Automatizados**: PHPUnit
*   **Infraestrutura como Código (IaC)**: Docker e Docker Compose

## 3. Arquitetura MVC

O Sistema de Gestão Escolar adota o padrão de arquitetura **Model-View-Controller (MVC)** para separar as responsabilidades da aplicação em três componentes principais:

*   **Model**: Responsável pela lógica de negócios e interação com o banco de dados. Contém as classes que representam as entidades (Aluno, Turma, Matrícula) e suas operações.
*   **View**: Responsável pela apresentação dos dados ao usuário. Consiste em arquivos HTML com PHP embarcado para exibir informações e coletar entradas.
*   **Controller**: Atua como intermediário entre o Model e a View. Recebe as requisições do usuário, interage com o Model para processar os dados e seleciona a View apropriada para exibir a resposta.

Essa separação facilita o desenvolvimento, a manutenção e a escalabilidade do sistema, permitindo que diferentes partes da aplicação sejam trabalhadas de forma independente.

## 4. Diagrama de Classes

```mermaid
classDiagram
    class Aluno {
        +id: int
        +nome: string
        +dataNascimento: date
        +cpf: string
        +cadastrar(nome, dataNascimento, cpf): int
        +buscarPorId(id): array
        +listarTodos(): array
        -cpfExiste(cpf): bool
        -validarCpf(cpf): void
    }

    class Turma {
        +id: int
        +descricao: string
        +ano: int
        +vagas: int
        +cadastrar(descricao, ano, vagas): int
        +buscarPorId(id): array
        +listarTodas(): array
        +atualizarVagas(id, vagasRestantes): void
    }

    class Matricula {
        +id: int
        +idAluno: int
        +idTurma: int
        +dataMatricula: date
        +matricular(idAluno, idTurma, dataMatricula): int
        +jaMatriculado(idAluno, idTurma): bool
        +listarPorTurma(idTurma): array
    }

    class BancoDados {
        -static $instancia: PDO
        +static obterConexao(): PDO
    }

    class Logger {
        -static $logPath: string
        +static info(mensagem): void
        +static error(mensagem): void
        -static registrar(nivel, mensagem): void
    }

    class TratadorErros {
        +static inicializar(): void
        +static lidarComErro(errno, errstr, errfile, errline): void
        +static lidarComExcecao(exception): void
    }

    Aluno "1" -- "*" Matricula : "realiza"
    Turma "1" -- "*" Matricula : "contém"
    BancoDados <.. Aluno : "usa"
    BancoDados <.. Turma : "usa"
    BancoDados <.. Matricula : "usa"
    Logger <.. Aluno : "usa"
    Logger <.. Turma : "usa"
    Logger <.. Matricula : "usa"
    Logger <.. TratadorErros : "usa"
```

## 5. Diagrama de Entidade-Relacionamento (DER)

O diagrama abaixo ilustra a estrutura do banco de dados e os relacionamentos entre as entidades:

![Diagrama de Entidade-Relacionamento](/home/ubuntu/projeto/database/der.png)

### Modelo Lógico e Físico

Os modelos lógico e físico do banco de dados são representados pelo `script.sql` localizado em `/database/script.sql`, que define as tabelas, colunas, tipos de dados, chaves primárias e estrangeiras, e restrições de unicidade.

## 6. Regras de Negócio

As principais regras de negócio implementadas no sistema são:

*   **Cadastro de Alunos**:
    *   CPF deve ser único.
    *   Formato do CPF deve ser validado (11 dígitos numéricos).
    *   Todos os campos (nome, data de nascimento, CPF) são obrigatórios.
*   **Cadastro de Turmas**:
    *   Vagas não podem ser negativas.
    *   Ano letivo deve ser igual ou superior a 2000.
    *   Todos os campos (descrição, ano, vagas) são obrigatórios.
*   **Matrícula**:
    *   Verificar se há vagas disponíveis na turma antes de matricular.
    *   Não permitir matrícula duplicada (um aluno não pode ser matriculado duas vezes na mesma turma).
    *   Atualizar o controle de vagas da turma automaticamente após uma matrícula.
*   **Relatório de Chamadas**:
    *   Permite filtrar alunos por turma.
    *   Exibe nome e data de nascimento do aluno.
    *   Coluna "Chamada" permanece em branco para preenchimento manual.
    *   Data de nascimento formatada no padrão brasileiro (dd/mm/yyyy).
    *   Permite impressão do relatório.

## 7. Como Executar Localmente

Para executar o sistema localmente, siga os passos abaixo:

1.  **Pré-requisitos**:
    *   Docker e Docker Compose instalados.

2.  **Configuração do Ambiente**:
    *   Navegue até a pasta `iac` dentro do diretório do projeto:
        ```bash
        cd /home/ubuntu/projeto/iac
        ```
    *   Inicie os contêineres Docker (servidor web e banco de dados):
        ```bash
        docker-compose up -d
        ```

3.  **Acesso à Aplicação**:
    *   Após os contêineres estarem em execução, acesse a aplicação no seu navegador através do endereço: `http://localhost:8080`

## 8. Como Executar Testes

Os testes automatizados foram desenvolvidos com PHPUnit. Para executá-los:

1.  **Acessar o Contêiner Web**:
    *   Entre no contêiner do serviço web:
        ```bash
        docker exec -it escola-web bash
        ```

2.  **Executar Testes**:
    *   Dentro do contêiner, navegue até a raiz do projeto e execute o PHPUnit:
        ```bash
        cd /var/www/html
        ./vendor/bin/phpunit
        ```

## 9. Como Subir na Cloud (Exemplo com Docker)

O projeto foi configurado com Docker e Docker Compose, o que facilita a implantação em ambientes de nuvem que suportam contêineres (como AWS ECS, Google Cloud Run, Azure Container Instances, ou um servidor virtual com Docker instalado).

1.  **Construir Imagens Docker**:
    *   Na raiz do projeto, construa a imagem da aplicação:
        ```bash
        docker build -t gestao-escolar-web -f iac/Dockerfile .
        ```

2.  **Provisionar Banco de Dados na Nuvem**:
    *   Recomenda-se usar um serviço de banco de dados gerenciado na nuvem (ex: AWS RDS, Google Cloud SQL) para o MySQL, em vez de executar o contêiner de banco de dados diretamente em produção. Configure as variáveis de ambiente (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`) no seu ambiente de nuvem para apontar para este banco de dados.

3.  **Implantar Contêiner Web**:
    *   Envie a imagem `gestao-escolar-web` para um registro de contêiner (ex: Docker Hub, AWS ECR).
    *   Implante o contêiner em seu serviço de orquestração de contêineres preferido na nuvem, configurando as variáveis de ambiente necessárias para a conexão com o banco de dados.

## 10. Manual do Usuário

### 10.1. Como Cadastrar Aluno

1.  No menu superior, clique em "Alunos".
2.  Clique no botão "Cadastrar Novo Aluno".
3.  Preencha os campos:
    *   **Nome Completo**: Nome completo do aluno.
    *   **Data de Nascimento**: Data de nascimento do aluno.
    *   **CPF**: CPF do aluno (somente números).
4.  Clique em "Cadastrar".

### 10.2. Como Cadastrar Turma

1.  No menu superior, clique em "Turmas".
2.  Clique no botão "Cadastrar Nova Turma".
3.  Preencha os campos:
    *   **Descrição da Turma**: Ex: "1º Ano A", "2º Ano B".
    *   **Ano Letivo**: Ano em que a turma está ativa (ex: 2024).
    *   **Quantidade de Vagas**: Número de vagas disponíveis para a turma.
4.  Clique em "Cadastrar".

### 10.3. Como Realizar Matrícula

1.  No menu superior, clique em "Matrículas".
2.  Clique no botão "Realizar Nova Matrícula".
3.  Selecione o "Aluno" e a "Turma" desejados nos respectivos campos.
    *   Turmas sem vagas aparecerão desabilitadas.
4.  A "Data da Matrícula" será preenchida automaticamente com a data atual, mas pode ser alterada.
5.  Clique em "Matricular".

### 10.4. Como Gerar Relatório de Chamadas

1.  No menu superior, clique em "Relatório".
2.  Selecione a "Turma" desejada no campo de seleção.
3.  Clique em "Gerar Relatório".
4.  Será exibida uma tabela com os alunos matriculados na turma selecionada, com colunas para Nome, Data de Nascimento e uma coluna vazia para "Chamada".
5.  Para imprimir, clique no botão "Imprimir Relatório" no canto superior direito da tabela.

## 11. Referências

[1]: PHP.net. "PHP: Hypertext Preprocessor." [https://www.php.net/](https://www.php.net/)
[2]: MySQL.com. "MySQL: The world's most popular open source database." [https://www.mysql.com/](https://www.mysql.com/)
[3]: GetBootstrap.com. "Bootstrap: The most popular HTML, CSS, and JS library in the world." [https://getbootstrap.com/](https://getbootstrap.com/)
[4]: GetComposer.org. "Composer: Dependency Manager for PHP." [https://getcomposer.org/](https://getcomposer.org/)
[5]: PHPUnit.de. "PHPUnit: The PHP Testing Framework." [https://phpunit.de/](https://phpunit.de/)
[6]: Docker.com. "Docker: Accelerate how you build, share, and run applications." [https://www.docker.com/](https://www.docker.com/)
[7]: Mermaid-js.github.io. "Mermaid: Diagramming and charting tool." [https://mermaid-js.github.io/](https://mermaid-js.github.io/)
