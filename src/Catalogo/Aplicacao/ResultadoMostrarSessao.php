<?php

namespace App\Catalogo\Aplicacao;

use App\Catalogo\Dominio\Sessao;

readonly class ResultadoMostrarSessao
{
    public Sessao $sessao;

    public function __construct(Sessao $sessao)
    {
        $this->sessao = $sessao;
    }
}
