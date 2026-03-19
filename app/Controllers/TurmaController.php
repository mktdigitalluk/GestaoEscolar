<?php

namespace App\Controllers;

use App\Models\Turma;
use App\Logger;
use Exception;

class TurmaController {
    public function index() {
        $turmaModel = new Turma();
        $turmas = $turmaModel->listarTodas();
        require_once __DIR__ . '/../Views/turmas/listar.php';
    }

    public function cadastrar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $descricao = $_POST['descricao'] ?? '';
                $ano = $_POST['ano'] ?? '';
                $vagas = $_POST['vagas'] ?? '';

                if (empty($descricao) || empty($ano) || empty($vagas)) {
                    throw new Exception("Todos os campos são obrigatórios.");
                }

                $turmaModel = new Turma();
                $id = $turmaModel->cadastrar($descricao, $ano, $vagas);

                Logger::info("Turma cadastrada - ID $id");
                header('Location: /turmas?sucesso=1');
                exit;
            } catch (Exception $e) {
                Logger::error("Erro ao cadastrar turma: " . $e->getMessage());
                $erro = $e->getMessage();
                require_once __DIR__ . '/../Views/turmas/cadastrar.php';
            }
        } else {
            require_once __DIR__ . '/../Views/turmas/cadastrar.php';
        }
    }
}
