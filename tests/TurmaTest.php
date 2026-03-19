<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use App\Models\Turma;
use App\Config\BancoDados;

class TurmaTest extends TestCase {
    protected function setUp(): void {
        $pdo = BancoDados::obterConexao();
        $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
        $pdo->exec("TRUNCATE TABLE turmas;");
        $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");
    }

    public function testCadastroTurmaComSucesso() {
        $turma = new Turma();
        $id = $turma->cadastrar("6º Ano B", 2024, 30);
        $this->assertGreaterThan(0, $id);
        
        $buscada = $turma->buscarPorId($id);
        $this->assertEquals("6º Ano B", $buscada['descricao']);
        $this->assertEquals(30, $buscada['vagas']);
    }

    public function testAnoInvalidoDeveLancarExcecao() {
        $turma = new Turma();
        
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage("O ano da turma deve ser igual ou superior a 2000.");
        
        $turma->cadastrar("Turma Velha", 1999, 10);
    }

    public function testVagasNegativasDeveLancarExcecao() {
        $turma = new Turma();
        
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage("A quantidade de vagas não pode ser negativa.");
        
        $turma->cadastrar("Turma Negativa", 2024, -5);
    }
}
