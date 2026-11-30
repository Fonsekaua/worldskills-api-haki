<?php 
declare(strict_types=1);
namespace App\Models;

use Elo\Modelo;

final class Matricula extends Modelo {
    protected array $temMuitos = [
        "cursos" => [Curso::class],
        "usuarios" => [Usuario::class]
    ];
}
?>