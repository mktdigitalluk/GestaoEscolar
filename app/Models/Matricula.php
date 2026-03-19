<?php

namespace App\Models;

use App\Config\BancoDados;
use PDO;
use Exception;

class Matricula {
    private $pdo;

    public function __construct() {
        $this->pdo = BancoDados::obterConexao();
    }

    public function matricular($idAluno, $idTurma, $dataMatricula) {
        $turmaModel = new Turma();
        $turma = $turmaModel->buscarPorId($idTurma);

        if (!$turma) {
            throw new Exception("Turma não encontrada.");
        }

        if ($turma['vagas'] <= 0) {
            throw new Exception("Não há vagas disponíveis nesta turma.");
        }

        if ($this->jaMatriculado($idAluno, $idTurma)) {
            throw new Exception("Aluno já matriculado nesta turma.");
        }

        try {
            $this->pdo->beginTransaction();

            // Inserir matrícula
            $sql = "INSERT INTO matriculas (id_aluno, id_turma, data_matricula) VALUES (:id_aluno, :id_turma, :data_matricula)";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':id_aluno' => $idAluno,
                ':id_turma' => $idTurma,
                ':data_matricula' => $dataMatricula
            ]);

            // Atualizar vagas da turma
            $turmaModel->atualizarVagas($idTurma, $turma['vagas'] - 1);

            $this->pdo->commit();
            return $this->pdo->lastInsertId();
        } catch (Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function jaMatriculado($idAluno, $idTurma) {
        $sql = "SELECT COUNT(*) FROM matriculas WHERE id_aluno = :id_aluno AND id_turma = :id_turma";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id_aluno' => $idAluno, ':id_turma' => $idTurma]);
        return $stmt->fetchColumn() > 0;
    }

    public function listarPorTurma($idTurma) {
        $sql = "SELECT a.nome, a.data_nascimento, m.data_matricula 
                FROM matriculas m 
                JOIN alunos a ON m.id_aluno = a.id 
                WHERE m.id_turma = :id_turma 
                ORDER BY a.nome ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id_turma' => $idTurma]);
        return $stmt->fetchAll();
    }
}
