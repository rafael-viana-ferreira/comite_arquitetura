<?php

namespace App\Catalogo\Aplicacao;

use App\Catalogo\Infraestrutura\EventosEmMemoria;

class ListarEventos
{
    private EventosEmMemoria $eventos;

    public function __construct(EventosEmMemoria $eventos)
    {
        $this->eventos = $eventos;
    }

    public function executar(): ResultadoListarEventos
    {
        return new ResultadoListarEventos(
            $this->eventos->listar()
        );
    }
}