<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Requests\AtualizarUsuarioRequest;
use App\Requests\CadastrarUsuarioRequest;

use App\Services\UsuarioService;
use Haki\Http\Response;

final class UsuarioController
{
    public function __construct(readonly private UsuarioService $service) {}

    public function cadastrar(CadastrarUsuarioRequest $req, Response $res): Response
    {
        $data = $req->validated();
        $email = $this->service->verEmail($data['email']);
        if ($email != null) {
            return $res->json([
                "status" => 422,
                "erro" => "Email ja cadastrado",
                "detalhes" => [
                    "campo" => "email",
                    "mensagem" => "O Email informado (email) já consta em nosso banco de dados"
                ]

            ], 422);
        }

        $Usuario = $this->service->cadastrar($data);

        return $res->json([
            "mensagem" => "Usuario criado com sucesso!",
            "usuario" => $Usuario
        ], 201);
    }

    public function verTodos(Response $res): Response
    {

        return $res->json([
            "mensagem" => "Lista de Usuarios",
            "usuarios" => $this->service->verTodos()
        ], 200);
    }

    public function verUm(int $id, Response $res): Response
    {
        $Usuario = $this->service->verUm($id);

        if ($Usuario == null) {
            return $res->json([
                "status" => 404,
                "erro" => "Usuario não encontrado",
                "detalhes" => [
                    "campo" => "id",
                    "mensagem" => "O Usuario informado (id) não consta em nosso banco de dados"
                ]

            ], 404);
        }

        return $res->json([
            "status" => 200,
            "mensagem" => "Usuario encontrado",
            "usuario" => $Usuario,
        ], 200);
    }

    public function atualizarUm(int $id, AtualizarUsuarioRequest $req, Response $res): Response
    {
        $Usuario = $this->service->verUm($id);

        if ($Usuario == null) {
            return $res->json([
                "status" => 404,
                "erro" => "Usuario não encontrado",
                "detalhes" => [
                    "campo" => "id",
                    "mensagem" => "O Usuario informado (id) não consta em nosso banco de dados"
                ]

            ], 404);
        }
        $dados = $req->validated();

        $this->service->atualizarUm($Usuario, $dados);

        return $res->json([
            "mensagem" => "Usuario atualizado com sucesso!"
        ], 200);
    }


    public function deletarUm(int $id, Response $res): Response
    {
        $Usuario = $this->service->verUm($id);

        if ($Usuario == null) {
            return $res->json([
                "status" => 404,
                "erro" => "Usuario não encontrado",
                "detalhes" => [
                    "campo" => "id",
                    "mensagem" => "O Usuario informado (id) não consta em nosso banco de dados"
                ]

            ], 404);
        }


        $this->service->deletarUm($Usuario);

        return $res->status(204);
    }
}
