<?php 
declare(strict_types=1);
use Elo\Migracao;
use Elo\Coluna;
use Elo\Tabela;
return new class extends Migracao {
    public function subir():void 
    {
        Tabela::alterar("cursos", [
            "imagem" => Coluna::textoLongo()->nulo()
        ]);

    }

    public function descer(): void
    {
        Tabela::apagar('cursos');
    }
}

?>