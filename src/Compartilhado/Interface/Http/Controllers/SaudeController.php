<?php

namespace App\Compartilhado\Interface\Http\Controllers;

use App\Compartilhado\Infraestrutura\Request;
use App\Compartilhado\Infraestrutura\Response;

class SaudeController
{
    public function index(Request $request, Response $response): void
    {
        echo $response->json([
            'error' => false,
            'message' => 'Rota Saude Acessada',
        ], 200);
    }
}