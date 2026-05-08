<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Cargo;
use App\Models\Funcionario;

final class RelatorioController extends Controller
{
    public function index(): void
    {
        $nome = trim($_GET['nome'] ?? '');
        $cargoSelecionado = (int) ($_GET['cargo_id'] ?? 0);

        $this->render('relatorios/index', [
            'title' => 'Relatório de funcionários',
            'funcionarios' => (new Funcionario())->report($nome, $cargoSelecionado ?: null),
            'cargos' => (new Cargo())->all(),
            'nome' => $nome,
            'cargoSelecionado' => $cargoSelecionado,
        ]);
    }
}
