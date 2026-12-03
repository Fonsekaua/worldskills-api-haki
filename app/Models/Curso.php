<?php
declare(strict_types=1);
namespace App\Models;

use Elo\Modelo;

class Curso extends Modelo
{
    protected array $ocultos = ["criado_em","atualizado_em"];
    protected array $pertenceA = [
        "categoria" =>  [Categoria::class]
    ];
}
