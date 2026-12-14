<?php 

namespace App\Compartilhado\Infraestrutura;

use App\Compartilhado\Interface\Http\Controllers\NotFoundController;
use App\Compartilhado\Infraestrutura\Request;
use App\Compartilhado\Infraestrutura\Response;
use App\Compartilhado\Infraestrutura\Container;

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
        $routeFound = false;

        foreach ($routes as $route) {
           
            $pattern = '#^' . preg_replace('/\{arquivo\}/', '([\w\d\s\.\-_]+)', $route['path']) . '$#';

            if (preg_match($pattern, $url, $matches)) {
                array_shift($matches);

                $routeFound = true;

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
                $controllerInstance->$action(new Request(), new Response(), $matches);
                return;
            }
        }
        // @phpstan-ignore booleanNot.alwaysTrue
        if (!$routeFound) {
            $notFoundController = new NotFoundController();
            $notFoundController->index(new Request(), new Response());
        }
    }
}