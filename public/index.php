<?php

declare(strict_types=1);

session_start();

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';

    if (str_starts_with($class, $prefix)) {
        $path = __DIR__ . '/../app/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';

        if (file_exists($path)) {
            require_once $path;
        }
    }
});

use App\Core\Router;

$roteador = new Router();
$roteador->dispatch($_GET['r'] ?? 'home');
