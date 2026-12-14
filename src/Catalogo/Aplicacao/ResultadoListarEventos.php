<?php

namespace App\Catalogo\Aplicacao;

use App\Catalogo\Dominio\Eventos;

class ResultadoListarEventos
{
    public array $eventos;

    public function __construct(array $eventos)
    {
        $this->eventos = $eventos;
    }
}