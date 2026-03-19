<?php

namespace App\Config;

use PDO;
use PDOException;
use App\TratadorErros;

class BancoDados {
    private static $instancia = null;

    public static function obterConexao() {
        if (self::$instancia === null) {
            try {
                $host = getenv('DB_HOST') ?: 'localhost';
                $db = getenv('DB_NAME') ?: 'gestao_escolar';
                $usuario = getenv('DB_USER') ?: 'root';
                $senha = getenv('DB_PASS') ?: '';

                self::$instancia = new PDO(
                    "mysql:host=$host;dbname=$db;charset=utf8mb4",
                    $usuario,
                    $senha,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false,
                    ]
                );
            } catch (PDOException $e) {
                // Como TratadorErros ainda não existe, vamos usar uma abordagem básica por enquanto
                error_log("Erro de conexão: " . $e->getMessage());
                die("Erro ao conectar ao banco de dados.");
            }
        }
        return self::$instancia;
    }
}
