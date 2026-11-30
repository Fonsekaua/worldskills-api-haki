<?php 
declare(strict_types=1);
use Elo\Migracao;
use Elo\Coluna;
use Elo\Tabela;
return new class extends Migracao {
    public function subir():void {
        Tabela::criar("matricula", [
            "usuario_id" => Coluna::pertenceA("usuarios"),
            "curso_id" => Coluna::pertenceA("cursos")
        ]); 

    
    }

        public function descer(): void
    {
        Tabela::apagar('matricula');
    }
}

?>