<?php

namespace App\Models;

use App\Config\BancoDados;
use PDO;
use Exception;

class Aluno {
    private $pdo;
    private $id;
    private $nome;
    private $dataNascimento;
    private $cpf;

    public function __construct() {
        $this->pdo = BancoDados::obterConexao();
    }

    public function cadastrar($nome, $dataNascimento, $cpf) {
        $this->validarCpf($cpf);
        
        if ($this->cpfExiste($cpf)) {
            throw new Exception("CPF já cadastrado.");
        }

        $sql = "INSERT INTO alunos (nome, data_nascimento, cpf) VALUES (:nome, :data_nascimento, :cpf)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':nome' => $nome,
            ':data_nascimento' => $dataNascimento,
            ':cpf' => $cpf
        ]);

        return $this->pdo->lastInsertId();
    }

    public function buscarPorId($id) {
        $sql = "SELECT * FROM alunos WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function listarTodos() {
        $sql = "SELECT * FROM alunos ORDER BY nome ASC";
        return $this->pdo->query($sql)->fetchAll();
    }

    private function cpfExiste($cpf) {
        $sql = "SELECT COUNT(*) FROM alunos WHERE cpf = :cpf";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':cpf' => $cpf]);
        return $stmt->fetchColumn() > 0;
    }

    private function validarCpf($cpf) {
        if (strlen($cpf) != 11 || !is_numeric($cpf)) {
            throw new Exception("Formato de CPF inválido. Deve conter 11 dígitos numéricos.");
        }
        // Adicionar validação de algoritmo de CPF aqui se necessário
    }
}
