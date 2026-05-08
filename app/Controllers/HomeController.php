<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

final class HomeController extends Controller
{
    public function index(): void
    {
        $this->render('home', ['title' => 'Página principal']);
    }

    public function cadastro(): void
    {
        $this->render('cadastro', ['title' => 'Cadastro']);
    }
}
