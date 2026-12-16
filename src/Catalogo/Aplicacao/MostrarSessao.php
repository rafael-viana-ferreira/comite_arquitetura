<?php

namespace App\Catalogo\Aplicacao;

use App\Catalogo\Dominio\Eventos;
use App\Catalogo\Dominio\Sessao;
use App\Catalogo\Aplicacao\Excecoes\SessaoNaoEncontrada;

class MostrarSessao
{
    private Eventos $eventos;

    public function __construct(Eventos $eventos)
    {
        $this->eventos = $eventos;
    }

    public function executar(int $id): ResultadoMostrarSessao
    {
        $sessao = $this->eventos->buscarSessaoPorId($id);

        if ($sessao === null) {
            throw new SessaoNaoEncontrada();
        }

        return new ResultadoMostrarSessao($sessao);
    }
}
