<?php

namespace App\Catalogo\Aplicacao;

use App\Catalogo\Infraestrutura\EventosEmMemoria;
use App\Catalogo\Dominio\Eventos;

class MostrarEvento
{
    private EventosEmMemoria $eventos;

    public function __construct(EventosEmMemoria $eventos)
    {
        $this->eventos = $eventos;
    }

    public function executar(int $id): ?Eventos
    {
        return $this->eventos->buscarPorId($id);
    }
}