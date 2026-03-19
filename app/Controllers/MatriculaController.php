<?php

namespace App\Controllers;

use App\Models\Matricula;
use App\Models\Aluno;
use App\Models\Turma;
use App\Logger;
use Exception;

class MatriculaController {
    public function index() {
        $turmaModel = new Turma();
        $turmas = $turmaModel->listarTodas();
        require_once __DIR__ . '/../Views/matriculas/listar.php';
    }

    public function cadastrar() {
        $alunoModel = new Aluno();
        $turmaModel = new Turma();
        $alunos = $alunoModel->listarTodos();
        $turmas = $turmaModel->listarTodas();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $idAluno = $_POST['id_aluno'] ?? '';
                $idTurma = $_POST['id_turma'] ?? '';
                $dataMatricula = $_POST['data_matricula'] ?? date('Y-m-d');

                if (empty($idAluno) || empty($idTurma)) {
                    throw new Exception("Todos os campos são obrigatórios.");
                }

                $matriculaModel = new Matricula();
                $id = $matriculaModel->matricular($idAluno, $idTurma, $dataMatricula);

                Logger::info("Matrícula realizada - ID $id");
                header('Location: /matriculas?sucesso=1');
                exit;
            } catch (Exception $e) {
                if ($e->getMessage() === "Não há vagas disponíveis nesta turma.") {
                    Logger::error("Tentativa de matrícula sem vagas - Turma ID " . ($_POST['id_turma'] ?? ''));
                } else {
                    Logger::error("Erro ao realizar matrícula: " . $e->getMessage());
                }
                $erro = $e->getMessage();
                require_once __DIR__ . '/../Views/matriculas/cadastrar.php';
            }
        } else {
            require_once __DIR__ . '/../Views/matriculas/cadastrar.php';
        }
    }

    public function relatorio() {
        $idTurma = $_GET['id_turma'] ?? null;
        $turmaModel = new Turma();
        $turmas = $turmaModel->listarTodas();
        
        $alunos = [];
        $turmaSelecionada = null;

        if ($idTurma) {
            $matriculaModel = new Matricula();
            $alunos = $matriculaModel->listarPorTurma($idTurma);
            $turmaSelecionada = $turmaModel->buscarPorId($idTurma);
        }

        require_once __DIR__ . '/../Views/matriculas/relatorio.php';
    }
}
