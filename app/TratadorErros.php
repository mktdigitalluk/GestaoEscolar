<?php

namespace App;

use Exception;
use Throwable;

class TratadorErros {
    public static function inicializar() {
        set_error_handler([self::class, 'lidarComErro']);
        set_exception_handler([self::class, 'lidarComExcecao']);
    }

    public static function lidarComErro($errno, $errstr, $errfile, $errline) {
        $mensagem = "Erro ($errno): $errstr em $errfile na linha $errline";
        Logger::error($mensagem);
        // Em ambiente de produção, poderíamos redirecionar para uma página amigável
        // header('Location: /app/Views/erros/padrao.php');
        // exit;
    }

    public static function lidarComExcecao(Throwable $exception) {
        $mensagem = "Exceção não capturada: " . $exception->getMessage() . 
                    " em " . $exception->getFile() . " na linha " . $exception->getLine();
        Logger::error($mensagem);
        
        // Exibe página de erro amigável se não for uma requisição de teste
        if (php_sapi_name() !== 'cli') {
            http_response_code(500);
            require_once __DIR__ . '/Views/erros/padrao.php';
            exit;
        }
    }
}
