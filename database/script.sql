-- Criação do Banco de Dados
CREATE DATABASE IF NOT EXISTS gestao_escolar CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gestao_escolar;

-- Tabela de Alunos
CREATE TABLE IF NOT EXISTS alunos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    data_nascimento DATE NOT NULL,
    cpf VARCHAR(11) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- Tabela de Turmas
CREATE TABLE IF NOT EXISTS turmas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    descricao VARCHAR(255) NOT NULL,
    ano INT NOT NULL,
    vagas INT NOT NULL
) ENGINE=InnoDB;

-- Tabela de Matrículas
CREATE TABLE IF NOT EXISTS matriculas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_aluno INT NOT NULL,
    id_turma INT NOT NULL,
    data_matricula DATE NOT NULL,
    FOREIGN KEY (id_aluno) REFERENCES alunos(id) ON DELETE CASCADE,
    FOREIGN KEY (id_turma) REFERENCES turmas(id) ON DELETE CASCADE,
    UNIQUE KEY unique_matricula (id_aluno, id_turma)
) ENGINE=InnoDB;

-- Banco de Dados para Testes
CREATE DATABASE IF NOT EXISTS gestao_escolar_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gestao_escolar_test;

CREATE TABLE IF NOT EXISTS alunos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    data_nascimento DATE NOT NULL,
    cpf VARCHAR(11) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS turmas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    descricao VARCHAR(255) NOT NULL,
    ano INT NOT NULL,
    vagas INT NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS matriculas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_aluno INT NOT NULL,
    id_turma INT NOT NULL,
    data_matricula DATE NOT NULL,
    FOREIGN KEY (id_aluno) REFERENCES alunos(id) ON DELETE CASCADE,
    FOREIGN KEY (id_turma) REFERENCES turmas(id) ON DELETE CASCADE,
    UNIQUE KEY unique_matricula (id_aluno, id_turma)
) ENGINE=InnoDB;
