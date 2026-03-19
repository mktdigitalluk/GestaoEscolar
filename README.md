# 🎓 Sistema de Gestão Escolar

Este projeto foi desenvolvido como **trabalho acadêmico**, com o objetivo de aplicar conceitos fundamentais de engenharia de software na construção de um sistema completo de gestão escolar.

---

## 📚 Sobre o Projeto

O Sistema de Gestão Escolar é uma aplicação web desenvolvida para auxiliar no gerenciamento de:

- Alunos 👨‍🎓  
- Turmas 📘  
- Matrículas 📝  
- Relatórios de chamadas 📊  

O sistema segue boas práticas de desenvolvimento e foi estruturado com foco em:

- Organização de código  
- Escalabilidade  
- Manutenção facilitada  

---

## 🧠 Objetivo do Trabalho

Este projeto tem como objetivo demonstrar na prática:

- Programação Orientada a Objetos (POO)  
- Arquitetura MVC (Model-View-Controller)  
- Modelagem de dados (DER e classes)  
- Regras de negócio aplicadas ao mundo real  

---

## 🏗️ Arquitetura

O sistema utiliza o padrão **MVC**, separando responsabilidades:

- **Model** → Regras de negócio e acesso a dados  
- **View** → Interface com o usuário  
- **Controller** → Intermediação entre Model e View  

Essa abordagem garante melhor organização e facilita evolução futura do sistema.

---

## ⚙️ Tecnologias Utilizadas

- **Backend**: PHP 8.1+  
- **Banco de Dados**: MySQL 8  
- **Frontend**: HTML5, CSS3 (Bootstrap)  
- **Gerenciador de dependências**: Composer  
- **Testes**: PHPUnit  
- **Infraestrutura**: Docker e Docker Compose  

---

## 📦 Estrutura do Sistema

```
.
├── models/
├── controllers/
├── views/
├── database/
├── iac/
├── tests/
└── README.md
```

---

## 🔗 Principais Entidades

- Aluno  
- Turma  
- Matrícula  

Essas entidades se relacionam para representar o funcionamento real de uma escola.

---

## 📋 Regras de Negócio

- CPF único para cada aluno  
- Validação de dados obrigatórios  
- Controle de vagas por turma  
- Proibição de matrícula duplicada  
- Atualização automática de vagas  

---

## ▶️ Como Executar o Projeto

### Pré-requisitos:
- Docker e Docker Compose instalados  

### Passos:

```bash
cd iac
docker-compose up -d
```

Acesse no navegador:

```
http://localhost:8080
```

---

## 🧪 Testes

```bash
docker exec -it escola-web bash
cd /var/www/html
./vendor/bin/phpunit
```

---

## ☁️ Deploy

O projeto está preparado para execução em cloud via Docker, podendo ser utilizado em:

- AWS  
- Google Cloud  
- Azure  

---

## 💡 Aprendizados

Este projeto demonstra:

- Estruturação de sistemas reais  
- Separação de responsabilidades  
- Modelagem de domínio  
- Uso de containers (Docker)  
- Testes automatizados  

---

## 🚀 Destaques

✔ Arquitetura MVC bem definida  
✔ Aplicação realista de regras de negócio  
✔ Uso de Docker para padronização de ambiente  
✔ Código organizado e escalável  

---

## 📄 Documentação Completa

A documentação detalhada do sistema pode ser encontrada aqui:

fileciteturn0file0

---

## 👨‍💻 Autor

Projeto desenvolvido como trabalho acadêmico para aplicação prática de conceitos de desenvolvimento de software.

---

## ⭐ Considerações Finais

Este projeto representa uma base sólida para evolução futura, podendo ser expandido com:

- Autenticação de usuários  
- Painel administrativo  
- Relatórios avançados  
- API REST  
- Integração com frontend moderno  

---

💡 *Construir sistemas reais começa com boas bases de arquitetura e modelagem.*
