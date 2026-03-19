<?php

namespace App\Models;

use App\Config\BancoDados;
use PDO;
use Exception;

class Turma {
    private $pdo;

    public function __construct() {
        $this->pdo = BancoDados::obterConexao();
    }

    public function cadastrar($descricao, $ano, $vagas) {
        if ($ano < 2000) {
            throw new Exception("O ano da turma deve ser igual ou superior a 2000.");
        }
        if ($vagas < 0) {
            throw new Exception("A quantidade de vagas não pode ser negativa.");
        }

        $sql = "INSERT INTO turmas (descricao, ano, vagas) VALUES (:descricao, :ano, :vagas)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':descricao' => $descricao,
            ':ano' => $ano,
            ':vagas' => $vagas
        ]);

        return $this->pdo->lastInsertId();
    }

    public function buscarPorId($id) {
        $sql = "SELECT * FROM turmas WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function listarTodas() {
        $sql = "SELECT * FROM turmas ORDER BY ano DESC, descricao ASC";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function atualizarVagas($id, $vagasRestantes) {
        $sql = "UPDATE turmas SET vagas = :vagas WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':vagas' => $vagasRestantes,
            ':id' => $id
        ]);
    }
}
