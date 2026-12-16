<?php

namespace App\Catalogo\Dominio;

class StatusDaSessao
{
    public string $valor;

    public function __construct(string $valor)
    {
        $this->valor = $valor;
    }
}
