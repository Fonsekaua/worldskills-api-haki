<?php
declare(strict_types=1);
namespace App\Services;
use App\Models\Usuario;
final class UsuarioService {
    public function __construct() {}

    public function cadastrar(array $dados):Usuario {
        $Usuario = Usuario::criar([
            "avatar" => $dados['avatar'],
            "nome" => $dados['nome'],
            "email" => $dados['email'],
            "senha_hash" => password_hash($dados['senha'], PASSWORD_BCRYPT),
        ]);
        return $Usuario;
    }

    public function verTodos(): Array {
        $Usuarios = Usuario::buscarTodos();
        return $Usuarios;
    }

    public function verUm(int $id) : Usuario {
        $Usuario = Usuario::buscar($id);
        return $Usuario;
    }

    public function verEmail(string $email) : Usuario {
        $Usuario = Usuario::buscarPor("email",$email);
        return $Usuario;
    }

    public function atualizarUm(Usuario $Usuario, array $dados): void {
        $Usuario->atualizar([
            "avatar" => $dados['avatar'],
            "nome" => $dados['nome'],
            "email" => $dados['email'],
            "senha_hash" => isset($dados['senha']) ? password_hash($dados['senha'], PASSWORD_BCRYPT): $Usuario->senha_hash,
        ]);
    }

    public function deletarUm(Usuario $Usuario):void {
        $Usuario->excluir();
    }
}   

?>