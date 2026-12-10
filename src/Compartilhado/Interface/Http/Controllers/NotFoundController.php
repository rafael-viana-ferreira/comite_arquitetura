<?php

namespace App\Compartilhado\Interface\Http\Controllers;

use App\Compartilhado\Infraestrutura\Request;
use App\Compartilhado\Infraestrutura\Response;

class NotFoundController
{
    public function index(Request $request, Response $response): void
    {
        echo $response->json([
            'error' => true,
            'message' => 'Rota não encontrada',
        ], 404);
    }
}