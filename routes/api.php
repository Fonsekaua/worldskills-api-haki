<?php

declare(strict_types=1);
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
use App\Controllers\CategoriaController;
use App\Controllers\CursoController;
use App\Controllers\HomeController;
use Haki\Haki;



$app->get('/', [HomeController::class, 'index']);

$app->group("/api", function (Haki $app) {
    $app->group("/categorias", function (Haki $app) {
        $app->post('/', [CategoriaController::class, "cadastrar"]);
        $app->get('/', [CategoriaController::class, "verTodos"]);
        $app->get('/{id}', [CategoriaController::class, "verUm"]);
        $app->put('/{id}', [CategoriaController::class, "atualizarUm"]);
        $app->delete('/{id}', [CategoriaController::class, "deletarUm"]);
    });

    $app->group("/cursos", function (Haki $app) {
        $app->post('/', [CursoController::class, "cadastrar"]);
        $app->get('/', [CursoController::class, "verTodos"]);
        $app->get('/{id}', [CursoController::class, "verUm"]);
        $app->put('/{id}', [CursoController::class, "atualizarUm"]);
        $app->delete('/{id}', [CursoController::class, "deletarUm"]);
    });

    $app->group("/usuarios", function (Haki $app) {
        $app->post('/cadastrar', [CursoController::class, "cadastrar"]);
        $app->post('/login', [CursoController::class, "login"]);
        $app->get('/', [CursoController::class, "verTodos"]);
        $app->get('/{id}', [CursoController::class, "verUm"]);
        $app->put('/{id}', [CursoController::class, "atualizarUm"]);
        $app->delete('/{id}', [CursoController::class, "deletarUm"]);
    });
});
