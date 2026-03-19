<?php

namespace App\Controllers;

use App\Models\Aluno;
use App\Logger;
use Exception;

class AlunoController {
    public function index() {
        $alunoModel = new Aluno();
        $alunos = $alunoModel->listarTodos();
        require_once __DIR__ . '/../Views/alunos/listar.php';
    }

    public function cadastrar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $nome = $_POST['nome'] ?? '';
                $dataNascimento = $_POST['data_nascimento'] ?? '';
                $cpf = $_POST['cpf'] ?? '';

                if (empty($nome) || empty($dataNascimento) || empty($cpf)) {
                    throw new Exception("Todos os campos são obrigatórios.");
                }

                $alunoModel = new Aluno();
                $id = $alunoModel->cadastrar($nome, $dataNascimento, $cpf);

                Logger::info("Aluno cadastrado - ID $id");
                header('Location: /alunos?sucesso=1');
                exit;
            } catch (Exception $e) {
                Logger::error("Erro ao cadastrar aluno: " . $e->getMessage());
                $erro = $e->getMessage();
                require_once __DIR__ . '/../Views/alunos/cadastrar.php';
            }
        } else {
            require_once __DIR__ . '/../Views/alunos/cadastrar.php';
        }
    }
}
