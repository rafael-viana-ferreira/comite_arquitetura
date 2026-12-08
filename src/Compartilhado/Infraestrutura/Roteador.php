<?php

namespace App\Compartilhado\Infraestrutura;

class Roteador {

    public static function dispatch($rota)
    {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        $rotaFiltrada = '#^' . preg_replace('/\{id\}/', '(\d+)', $rota) . '$#';
        $rotaFiltrada = preg_replace('/\{[a-zA-Z_][a-zA-Z0-9_]*\}/', '([^/]+)', $rotaFiltrada);

        $params = [];

        if (preg_match($rotaFiltrada, $uri, $matches)) {
            $partes = explode('/', trim($uri, '/'));
            $ultimo = end($partes);

            if (count($partes) >= 2 && ctype_digit($ultimo)) {
                array_pop($partes);
                $params[0] = '/' . implode('/', $partes);
                $params[1] = (int) $ultimo;
            } else {
                $params[0] = $uri;
            }

            print_r($params);
        }
    }

}