<?php 

namespace App\Compartilhado\Infraestrutura;

class Response {
    public static function json(mixed $corpo, int $status = 200): mixed
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');

        return json_encode([
            'status' => $status,
            'versao' => '1.0.0',
            'corpo'  => $corpo,
        ], JSON_UNESCAPED_UNICODE);
    }
}