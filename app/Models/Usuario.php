<?php 
declare(strict_types=1);
namespace App\Models;

use Elo\Modelo;

final class Usuario extends Modelo {
    protected array $pertenceA = ["matricula" => [Matricula::class]];
}
?>