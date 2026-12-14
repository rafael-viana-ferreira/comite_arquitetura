<?php

namespace App\Compartilhado\Infraestrutura;

use App\Catalogo\Aplicacao\ListarEventos;
use App\Catalogo\Infraestrutura\EventosEmMemoria;
use App\Compartilhado\Interface\Http\Controllers\EventoController;

class Container
{
    public static function get(string $class): object
    {
        return match ($class) {
            EventoController::class => new EventoController(
                new ListarEventos(
                    new EventosEmMemoria()
                )
            ),

            default => new $class()
        };
    }
}