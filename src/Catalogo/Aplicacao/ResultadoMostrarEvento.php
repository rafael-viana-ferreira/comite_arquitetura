<?php

namespace App\Catalogo\Aplicacao;

use App\Catalogo\Dominio\Evento;

readonly class ResultadoMostrarEvento
{
    public Evento $evento;

    public function __construct(Evento $evento)
    {
        $this->evento = $evento;
    }
}