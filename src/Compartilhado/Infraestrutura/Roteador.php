<?php

namespace App\Compartilhado\Infraestrutura;

use App\Compartilhado\Interface\Http\Controllers\NotFoundController;

class Roteador
{
    public static function dispatch(array $routes)
    {
        if (isset($_GET['url'])) {
            $url = $_GET['url'];
        } else {
            $requestUri = $_SERVER['REQUEST_URI'] ?? '/';
            $url = parse_url($requestUri, PHP_URL_PATH) ?: '/';
        }

        $url = '/' . trim($url, '/');

        $prefixController = 'App\\Compartilhado\\Interface\\Http\\Controllers\\';

        foreach ($routes as $route) {
            $partes = preg_split(
                '/(\{[^\/{}]+\})/',
                $route['path'],
                -1,
                PREG_SPLIT_DELIM_CAPTURE
            );

            $pattern = '';

            foreach ($partes as $parte) {
                if (preg_match('/^\{[^\/{}]+\}$/', $parte)) {
                    $pattern .= '([^/]+)';
                } else {
                    $pattern .= preg_quote($parte, '#');
                }
            }

            $pattern = '#^' . $pattern . '$#';

            if (!preg_match($pattern, $url, $matches)) {
                continue;
            }

            array_shift($matches);

            if ($route['method'] !== Request::method()) {
                echo Response::json([
                    'error' => true,
                    'success' => false,
                    'message' => 'Sorry, method not allowed.',
                ], 405);

                return;
            }

            [$controller, $action] = explode('@', $route['action']);

            $controllerClass = $prefixController . $controller;

            $controllerInstance = Container::get($controllerClass);

            $parametros = array_map(
                static function ($parametro) {
                    return ctype_digit((string) $parametro)
                        ? (int) $parametro
                        : $parametro;
                },
                $matches
            );

            $resultado = $controllerInstance->$action(
                new Request(),
                new Response(),
                ...$parametros
            );

            if ($resultado !== null) {
                echo $resultado;
            }

            return;
        }

        $notFoundController = new NotFoundController();

        $resultado = $notFoundController->index(
            new Request(),
            new Response()
        );

        if ($resultado !== null) {
            echo $resultado;
        }
    }
}
