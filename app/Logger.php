<?php

namespace App;

class Logger {
    private static $logPath = __DIR__ . '/../logs/sistema.log';

    public static function info($mensagem) {
        self::registrar("INFO", $mensagem);
    }

    public static function error($mensagem) {
        self::registrar("ERROR", $mensagem);
    }

    private static function registrar($nivel, $mensagem) {
        $data = date('Y-m-d H:i:s');
        $linha = "[$data] $nivel: $mensagem" . PHP_EOL;
        file_put_contents(self::$logPath, $linha, FILE_APPEND);
    }
}
