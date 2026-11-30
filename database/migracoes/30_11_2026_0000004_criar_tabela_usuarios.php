<?php 
declare(strict_types=1);
use Elo\Migracao;
use Elo\Coluna;
use Elo\Tabela;
return new class extends Migracao {
    public function subir():void {
        Tabela::criar("usuarios", [
            "avatar" => Coluna::textoLongo()->nulo(),
            "nome" => Coluna::texto(255),
            "email" => Coluna::texto(300)->unico(),
            "senha_hash" => Coluna::texto(255)
        ]);

    
    }

        public function descer(): void
    {
        Tabela::apagar('usuarios');
    }
}

?>