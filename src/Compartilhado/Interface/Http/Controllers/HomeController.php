<?php

namespace App\Compartilhado\Interface\Http\Controllers;

use App\Compartilhado\Infraestrutura\Request;
use App\Compartilhado\Infraestrutura\Response;

class HomeController
{
    public function index(Request $request, Response $response): void
    {
        echo $response->json([
            'error' => false,
            'message' => 'Rota Homeeee Acessada',
        ], 200);
    }
}