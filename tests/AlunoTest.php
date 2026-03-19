<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use App\Models\Aluno;
use App\Config\BancoDados;

class AlunoTest extends TestCase {
    protected function setUp(): void {
        // Limpar tabela de alunos antes de cada teste (em ambiente de teste!)
        $pdo = BancoDados::obterConexao();
        $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
        $pdo->exec("TRUNCATE TABLE alunos;");
        $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");
    }

    public function testCadastroAlunoComSucesso() {
        $aluno = new Aluno();
        $id = $aluno->cadastrar("João Silva", "2010-05-15", "12345678901");
        $this->assertGreaterThan(0, $id);
        
        $buscado = $aluno->buscarPorId($id);
        $this->assertEquals("João Silva", $buscado['nome']);
    }

    public function testCadastroCpfDuplicadoDeveLancarExcecao() {
        $aluno = new Aluno();
        $aluno->cadastrar("João Silva", "2010-05-15", "12345678901");
        
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage("CPF já cadastrado.");
        
        $aluno->cadastrar("Maria Souza", "2011-08-20", "12345678901");
    }

    public function testValidacaoCpfInvalido() {
        $aluno = new Aluno();
        
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage("Formato de CPF inválido.");
        
        $aluno->cadastrar("Teste", "2000-01-01", "123");
    }
}
