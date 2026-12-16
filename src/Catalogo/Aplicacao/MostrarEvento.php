<?php

namespace App\Catalogo\Aplicacao;

use App\Catalogo\Dominio\Eventos;
use App\Catalogo\Aplicacao\Excecoes\EventoNaoEncontrado;

class MostrarEvento
{
    private Eventos $eventos;

    public function __construct(Eventos $eventos)
    {
        $this->eventos = $eventos;
    }

    public function executar(int $id): ResultadoMostrarEvento
    {
        $evento = $this->eventos->buscarPorId($id);

        if ($evento === null) {
            throw new EventoNaoEncontrado();
        }

        return new ResultadoMostrarEvento($evento);
    }
}
