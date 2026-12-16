
<?php

namespace App\Compartilhado\Interface\Http\Controllers;

use App\Catalogo\Aplicacao\MostrarSessao;
use App\Catalogo\Infraestrutura\EventosEmMemoria;
use App\Compartilhado\Infraestrutura\Request;
use App\Compartilhado\Infraestrutura\Response;

class SessaoController
{
    private MostrarSessao $mostrarSessao;

    public function __construct()
    {
        $eventos = new EventosEmMemoria();

        $this->mostrarSessao = new MostrarSessao($eventos);
    }

    public function mostrar(Request $request, Response $response, int $id)
    {
        $sessao = $this->mostrarSessao->executar($id);

        if ($sessao === null) {
            return $response->json([
                'mensagem' => 'Sessão não encontrada.'
            ], 404);
        }

        return $response->json([
            'sessao' => $sessao
        ], 200);
    }
}
