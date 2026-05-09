<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Cargo;
use PDOException;

final class CargoController extends Controller
{
    private Cargo $cargo;

    public function __construct()
    {
        $this->cargo = new Cargo();
    }

    public function index(): void
    {
        $termo = trim($_GET['nome'] ?? '');
        $pesquisou = array_key_exists('nome', $_GET);
        $novo = ($_GET['acao'] ?? '') === 'novo';
        $selecionado = isset($_GET['id']) ? $this->cargo->find((int) $_GET['id']) : null;

        $this->render('cargos/index', [
            'title' => 'Cadastro de cargos',
            'cargos' => $pesquisou ? $this->cargo->search($termo) : [],
            'selecionado' => $selecionado,
            'termo' => $termo,
            'pesquisou' => $pesquisou,
            'novo' => $novo,
            'mostrarFormulario' => $novo || $selecionado !== null,
        ]);
    }

    public function save(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $nome = trim($_POST['nome'] ?? '');
        $salarioInformado = trim($_POST['salario'] ?? '');
        $salarioNormalizado = preg_replace('/[^\d,]/', '', $salarioInformado) ?? '';
        $salario = str_replace(',', '.', $salarioNormalizado);

        $salarioInteiro = explode(',', $salarioNormalizado)[0] ?? '';

        if ($nome === '' || strlen($nome) > 30 || strlen($salarioInteiro) > 6 || !preg_match('/^\d{1,6}(,\d{1,2})?$/', $salarioNormalizado) || !is_numeric($salario) || (float) $salario <= 0) {
            $this->flash('erro', 'Informe nome com até 30 caracteres e salário válido com até 6 dígitos e 2 casas decimais.');
            $this->redirect('cargos');
        }

        $dados = ['nome' => $nome, 'salario' => (float) $salario];

        if ($id > 0) {
            $this->cargo->update($id, $dados);
            $this->flash('sucesso', 'Cargo atualizado com sucesso.');
        } else {
            $this->cargo->create($dados);
            $this->flash('sucesso', 'Cargo cadastrado com sucesso.');
        }

        $this->redirect('cargos');
    }

    public function delete(): void
    {
        $id = (int) ($_POST['id'] ?? 0);

        if ($id <= 0) {
            $this->flash('erro', 'Selecione um cargo para excluir.');
            $this->redirect('cargos');
        }

        try {
            $this->cargo->delete($id);
            $this->flash('sucesso', 'Cargo excluído com sucesso.');
        } catch (PDOException) {
            $this->flash('erro', 'Não é possível excluir um cargo vinculado a funcionários.');
        }

        $this->redirect('cargos');
    }
}
