<?php

namespace App\Catalogo\Aplicacao;

use App\Catalogo\Dominio\Eventos;

class ListarEventos
{
    private Eventos $eventos;

    public function __construct(Eventos $eventos)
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
