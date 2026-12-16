<?php

namespace App\Compartilhado\Interface\Http\Controllers;

use App\Catalogo\Aplicacao\ListarEventos;
use App\Catalogo\Aplicacao\MostrarEvento;
use App\Catalogo\Infraestrutura\EventosEmMemoria;
use App\Compartilhado\Infraestrutura\Request;
use App\Compartilhado\Infraestrutura\Response;

class EventoController
{
    private ListarEventos $listarEventos;
    private MostrarEvento $mostrarEvento;

    public function __construct()
    {
        $eventos = new EventosEmMemoria();

        $this->listarEventos = new ListarEventos($eventos);
        $this->mostrarEvento = new MostrarEvento($eventos);
    }

    public function index(Request $request, Response $response)
    {
        $resultado = $this->listarEventos->executar();

        return $response->json([
            'eventos' => $resultado->eventos
        ], 200);
    }

    public function mostrar(Request $request, Response $response, int $id)
    {
        $evento = $this->mostrarEvento->executar($id);

        if ($evento === null) {
            return $response->json([
                'mensagem' => 'Evento não encontrado.'
            ], 404);
        }

        return $response->json([
            'evento' => $evento
        ], 200);
    }
}
