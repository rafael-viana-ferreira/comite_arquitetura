<?php

namespace App\Catalogo\Dominio;

class Setor
{
    public int $id;
    public string $nome;
    public int $capacidade;
    public int $precoCentavos;

    public function __construct(
        int $id,
        string $nome,
        int $capacidade,
        int $precoCentavos
    ) {
        $this->id = $id;
        $this->nome = $nome;
        $this->capacidade = $capacidade;
        $this->precoCentavos = $precoCentavos;
    }
}
