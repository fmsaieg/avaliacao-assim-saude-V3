<?php

declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    protected function render(string $visao, array $dados = []): void
    {
        extract($dados);

        ob_start();
        require __DIR__ . '/../Views/' . $visao . '.php';
        $conteudo = ob_get_clean();

        require __DIR__ . '/../Views/layouts/main.php';
    }

    protected function redirect(string $rota): void
    {
        header('Location: /?r=' . $rota);
        exit;
    }

    protected function redirectTo(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }

    protected function flash(string $tipo, string $mensagem): void
    {
        $_SESSION['flash'] = ['type' => $tipo, 'message' => $mensagem];
    }
}
