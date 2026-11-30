<?php
declare(strict_types=1);
namespace App\Services;
use App\Models\Usuario;
final class UsuarioService {
    public function __construct() {}

    public function cadastrar(array $dados):Usuario {
        $Usuario = Usuario::criar($dados);
        return $Usuario;
    }

    public function verTodos(): Array {
        $Usuarios = Usuario::buscarTodos();
        return $Usuarios;
    }

    public function verUm(int $id): Usuario {
        $Usuario = Usuario::buscar($id);
        return $Usuario;
    }

    public function atualizarUm(Usuario $Usuario, array $dados): void {
        $Usuario->atualizar($dados);
    }

    public function deletarUm(Usuario $Usuario):void {
        $Usuario->excluir();
    }
}   

?>