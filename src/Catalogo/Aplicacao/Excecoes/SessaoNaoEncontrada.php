<?php

namespace App\Catalogo\Aplicacao\Excecoes;

use RuntimeException;

class SessaoNaoEncontrada extends RuntimeException
{
    public function __construct()
    {
        parent::__construct('Sessão não encontrada.');
    }
}
