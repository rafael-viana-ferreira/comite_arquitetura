<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Compartilhado\Infraestrutura\Bootstrap;

// declare(strict_types=1);

try {
    Bootstrap::contructor();
} catch (Throwable $e) {
    http_response_code(500);
    echo "erro detalhado" . $e->getMessage();
    exit;
}