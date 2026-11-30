<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Matricula;

final class MatriculaService
{
    public function __construct() {}

    public function cadastrar(array $dados): Matricula
    {
        $Matricula = Matricula::criar($dados);
        return $Matricula;
    }

    public function verTodos(): array
    {
        $Matricula = Matricula::buscarTodos();
        return $Matricula;
    }

    public function verUm(int $id): Matricula
    {
        $Matricula = Matricula::buscar($id);
        return $Matricula;
    }

    public function atualizarUm(Matricula $Matricula, array $dados): void
    {
        $Matricula->atualizar($dados);
    }

    public function deletarUm(Matricula $Matricula): void
    {
        $Matricula->excluir();
    }
}
