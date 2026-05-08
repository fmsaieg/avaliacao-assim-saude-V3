<?php

declare(strict_types=1);

namespace App\Core;

use App\Controllers\CargoController;
use App\Controllers\FuncionarioController;
use App\Controllers\HomeController;
use App\Controllers\RelatorioController;

final class Router
{
    public function dispatch(string $rota): void
    {
        $metodo = $_SERVER['REQUEST_METHOD'];

        $rotas = [
            'home' => [HomeController::class, 'index'],
            'cadastro' => [HomeController::class, 'cadastro'],
            'cargos' => [CargoController::class, 'index'],
            'cargos/salvar' => [CargoController::class, 'save'],
            'cargos/excluir' => [CargoController::class, 'delete'],
            'funcionarios' => [FuncionarioController::class, 'index'],
            'funcionarios/salvar' => [FuncionarioController::class, 'save'],
            'funcionarios/excluir' => [FuncionarioController::class, 'delete'],
            'relatorio' => [RelatorioController::class, 'index'],
        ];

        if (!isset($rotas[$rota])) {
            http_response_code(404);
            echo 'Página não encontrada.';
            return;
        }

        [$classeControle, $acao] = $rotas[$rota];
        $controle = new $classeControle();

        if (str_contains($rota, '/salvar') || str_contains($rota, '/excluir')) {
            if ($metodo !== 'POST') {
                http_response_code(405);
                echo 'Método não permitido.';
                return;
            }
        }

        $controle->$acao();
    }
}
