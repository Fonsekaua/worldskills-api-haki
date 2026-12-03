<?php
declare(strict_types=1);
namespace App\Services;
use App\Models\Curso;
final class CursoService {
    public function __construct() {}

    public function cadastrar(array $dados):Curso {
        $curso = Curso::criar($dados);
        return $curso;
    }

    public function verTodos(?int $categoria_id = null): ?array {
        if(!empty($categoria_id)) {
            return Curso::buscarTodos([
                "categoria_id" => $categoria_id
            ]);
        }
        return Curso::buscarTodos();
    }

    public function verUm(int $id): Curso {
        $curso = Curso::buscar($id);
        return $curso;
    }

    public function atualizarUm(Curso $curso, array $dados): void {
        $curso->atualizar($dados);
    }

    public function deletarUm(Curso $curso):void {
        $curso->excluir();
    }
}   

?>