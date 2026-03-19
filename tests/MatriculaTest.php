<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use App\Models\Matricula;
use App\Models\Aluno;
use App\Models\Turma;
use App\Config\BancoDados;

class MatriculaTest extends TestCase {
    protected function setUp(): void {
        $pdo = BancoDados::obterConexao();
        $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
        $pdo->exec("TRUNCATE TABLE matriculas;");
        $pdo->exec("TRUNCATE TABLE alunos;");
        $pdo->exec("TRUNCATE TABLE turmas;");
        $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");
    }

    public function testMatriculaComSucesso() {
        $alunoModel = new Aluno();
        $idAluno = $alunoModel->cadastrar("João Silva", "2010-05-15", "12345678901");
        
        $turmaModel = new Turma();
        $idTurma = $turmaModel->cadastrar("1º Ano A", 2024, 30);
        
        $matriculaModel = new Matricula();
        $idMatricula = $matriculaModel->matricular($idAluno, $idTurma, "2024-01-10");
        
        $this->assertGreaterThan(0, $idMatricula);
        
        // Verificar se as vagas diminuíram
        $turmaAtualizada = $turmaModel->buscarPorId($idTurma);
        $this->assertEquals(29, $turmaAtualizada['vagas']);
    }

    public function testMatriculaSemVagasDeveLancarExcecao() {
        $alunoModel = new Aluno();
        $idAluno = $alunoModel->cadastrar("João Silva", "2010-05-15", "12345678901");
        
        $turmaModel = new Turma();
        $idTurma = $turmaModel->cadastrar("Turma Cheia", 2024, 0);
        
        $matriculaModel = new Matricula();
        
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage("Não há vagas disponíveis nesta turma.");
        
        $matriculaModel->matricular($idAluno, $idTurma, "2024-01-10");
    }

    public function testMatriculaDuplicadaDeveLancarExcecao() {
        $alunoModel = new Aluno();
        $idAluno = $alunoModel->cadastrar("João Silva", "2010-05-15", "12345678901");
        
        $turmaModel = new Turma();
        $idTurma = $turmaModel->cadastrar("1º Ano A", 2024, 30);
        
        $matriculaModel = new Matricula();
        $matriculaModel->matricular($idAluno, $idTurma, "2024-01-10");
        
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage("Aluno já matriculado nesta turma.");
        
        $matriculaModel->matricular($idAluno, $idTurma, "2024-01-15");
    }
}
