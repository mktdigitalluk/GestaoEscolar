<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\TratadorErros;

// Inicializa o tratador de erros
TratadorErros::inicializar();

// Roteamento básico
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

switch ($uri) {
    case '/':
    case '/alunos':
        $controller = new \App\Controllers\AlunoController();
        $controller->index();
        break;
    case '/alunos/cadastrar':
        $controller = new \App\Controllers\AlunoController();
        $controller->cadastrar();
        break;
    case '/turmas':
        $controller = new \App\Controllers\TurmaController();
        $controller->index();
        break;
    case '/turmas/cadastrar':
        $controller = new \App\Controllers\TurmaController();
        $controller->cadastrar();
        break;
    case '/matriculas':
        $controller = new \App\Controllers\MatriculaController();
        $controller->index();
        break;
    case '/matriculas/cadastrar':
        $controller = new \App\Controllers\MatriculaController();
        $controller->cadastrar();
        break;
    case '/relatorio':
        $controller = new \App\Controllers\MatriculaController();
        $controller->relatorio();
        break;
    default:
        http_response_code(404);
        require_once __DIR__ . '/app/Views/erros/404.php';
        break;
}
