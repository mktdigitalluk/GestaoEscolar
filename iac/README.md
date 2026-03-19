# Infraestrutura como Código (IaC) para o Sistema de Gestão Escolar

Este diretório contém os arquivos necessários para provisionar o ambiente de desenvolvimento e produção do Sistema de Gestão Escolar utilizando Docker e Docker Compose.

## Como Subir o Ambiente Localmente

Para iniciar o sistema localmente com Docker, siga os passos abaixo:

1.  **Pré-requisitos**:
    *   Certifique-se de ter o [Docker](https://www.docker.com/get-started) e [Docker Compose](https://docs.docker.com/compose/install/) instalados em sua máquina.

2.  **Navegar até o Diretório IaC**:
    *   Abra seu terminal e navegue até este diretório (`iac`) dentro do projeto:
        ```bash
        cd /caminho/para/seu/projeto/iac
        ```

3.  **Iniciar os Contêineres**:
    *   Execute o comando abaixo para construir as imagens (se necessário) e iniciar os serviços de banco de dados (MySQL) e servidor web (Apache + PHP):
        ```bash
        docker-compose up -d
        ```
    *   O parâmetro `-d` executa os contêineres em modo *detached* (segundo plano).

4.  **Acessar a Aplicação**:
    *   Após os contêineres estarem em execução, a aplicação estará disponível no seu navegador através do endereço:
        ```
        http://localhost:8080
        ```

5.  **Parar os Contêineres**:
    *   Para parar os serviços e remover os contêineres, execute no mesmo diretório `iac`:
        ```bash
        docker-compose down
        ```

## Estrutura dos Arquivos IaC

*   `Dockerfile`: Define a imagem Docker para o serviço web (Apache + PHP), incluindo as extensões PHP necessárias e a configuração do Apache.
*   `docker-compose.yml`: Orquestra os serviços do Docker, definindo o banco de dados MySQL e o servidor web, suas dependências, volumes e variáveis de ambiente.

## Variáveis de Ambiente

As variáveis de ambiente para a conexão com o banco de dados são configuradas no `docker-compose.yml` e passadas para o contêiner web:

*   `DB_HOST`: Host do banco de dados (aponta para o serviço `db` dentro da rede Docker).
*   `DB_NAME`: Nome do banco de dados (`gestao_escolar`).
*   `DB_USER`: Usuário do banco de dados (`root`).
*   `DB_PASS`: Senha do banco de dados (`root`).

Para ambientes de produção, é **altamente recomendável** que essas variáveis sejam gerenciadas de forma segura e não sejam expostas diretamente no `docker-compose.yml` ou `Dockerfile`.
