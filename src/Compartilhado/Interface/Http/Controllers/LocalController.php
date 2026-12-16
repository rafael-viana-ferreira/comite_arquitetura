<?php

namespace App\Compartilhado\Interface\Http\Controllers;

use App\Catalogo\Aplicacao\ListarLocais;
use App\Catalogo\Aplicacao\MostrarLocal;
use App\Catalogo\Infraestrutura\LocaisEmMemoria;
use App\Compartilhado\Infraestrutura\Request;
use App\Compartilhado\Infraestrutura\Response;

class LocalController
{
    private ListarLocais $listarLocais;
    private MostrarLocal $mostrarLocal;

    public function __construct()
    {
        $locais = new LocaisEmMemoria();

        $this->listarLocais = new ListarLocais($locais);
        $this->mostrarLocal = new MostrarLocal($locais);
    }

    public function index(Request $request, Response $response)
    {
        $resultado = $this->listarLocais->executar();

        return $response->json([
            'locais' => $resultado->locais
        ], 200);
    }

    public function mostrar(Request $request, Response $response, int $id)
    {
        $local = $this->mostrarLocal->executar($id);

        if ($local === null) {
            return $response->json([
                'mensagem' => 'Local não encontrado.'
            ], 404);
        }

        return $response->json([
            'local' => $local
        ], 200);
    }
}
