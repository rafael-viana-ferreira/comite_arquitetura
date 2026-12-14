<?php

namespace App\Catalogo\Dominio;

class Eventos
{
    public int $id;
    public string $nome;
    public string $descricao;

    public function __construct(
        int $id,
        string $nome,
        string $descricao
    ) {
        $this->id = $id;
        $this->nome = $nome;
        $this->descricao = $descricao;
    }
}