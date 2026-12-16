<?php

namespace App\Catalogo\Aplicacao\Excecoes;

use RuntimeException;

class EventoNaoEncontrado extends RuntimeException
{
    public function __construct()
    {
        parent::__construct('Evento não encontrado.');
    }
}
