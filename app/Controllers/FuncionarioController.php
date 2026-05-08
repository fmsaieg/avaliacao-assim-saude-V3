<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Cargo;
use App\Models\Funcionario;
use DateTime;
use PDOException;

final class FuncionarioController extends Controller
{
    private Funcionario $funcionario;
    private Cargo $cargo;

    public function __construct()
    {
        $this->funcionario = new Funcionario();
        $this->cargo = new Cargo();
    }

    public function index(): void
    {
        $termo = trim($_GET['termo'] ?? '');
        $pesquisou = array_key_exists('termo', $_GET);
        $novo = ($_GET['acao'] ?? '') === 'novo';
        $selecionado = isset($_GET['id']) ? $this->funcionario->find((int) $_GET['id']) : null;
        $funcionarioAntigo = $_SESSION['funcionario_antigo'] ?? null;
        $camposInvalidos = $_SESSION['campos_invalidos_funcionario'] ?? [];

        if ($funcionarioAntigo !== null) {
            $selecionado = $funcionarioAntigo;
            $novo = empty($funcionarioAntigo['id']);
        }

        unset($_SESSION['funcionario_antigo'], $_SESSION['campos_invalidos_funcionario']);

        $this->render('funcionarios/index', [
            'title' => 'Cadastro de funcionários',
            'funcionarios' => $pesquisou ? $this->funcionario->search($termo) : [],
            'cargos' => $this->cargo->all(),
            'selecionado' => $selecionado,
            'termo' => $termo,
            'pesquisou' => $pesquisou,
            'novo' => $novo,
            'mostrarFormulario' => $novo || $selecionado !== null,
            'camposInvalidos' => $camposInvalidos,
        ]);
    }

    public function save(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $cpf = Funcionario::somenteNumeros($_POST['cpf'] ?? '');
        $dataDeNascimento = $_POST['data_nascimento'] ?? '';
        $voltarPara = $_POST['return_to'] ?? '/?r=funcionarios&acao=novo';

        $dados = [
            'nome' => trim($_POST['nome'] ?? ''),
            'data_nascimento' => $dataDeNascimento,
            'cep' => trim($_POST['cep'] ?? ''),
            'logradouro' => trim($_POST['logradouro'] ?? ''),
            'numero' => trim($_POST['numero'] ?? ''),
            'complemento' => trim($_POST['complemento'] ?? ''),
            'bairro' => trim($_POST['bairro'] ?? ''),
            'municipio' => trim($_POST['municipio'] ?? ''),
            'uf' => strtoupper(trim($_POST['uf'] ?? '')),
            'cpf' => $cpf,
            'email' => trim($_POST['email'] ?? ''),
            'telefone' => trim($_POST['telefone'] ?? ''),
            'cargo_id' => (int) ($_POST['cargo_id'] ?? 0),
        ];

        $camposFaltando = [];

        foreach (['nome', 'data_nascimento', 'cpf', 'cargo_id'] as $campo) {
            if (empty($dados[$campo])) {
                $camposFaltando[] = $campo;
            }
        }

        if ($camposFaltando !== []) {
            $this->manterDadosFormulario($dados, $id, $camposFaltando);
            $this->flash('erro', 'Preencha todos os campos obrigatórios do funcionário.');
            $this->redirectTo($voltarPara);
        }

        if (!Funcionario::cpfValido($cpf)) {
            $this->manterDadosFormulario($dados, $id, ['cpf']);
            $this->flash('erro', 'CPF inválido. Verifique o número informado.');
            $this->redirectTo($voltarPara);
        }

        if (!$this->dataNascimentoValida($dataDeNascimento)) {
            $this->manterDadosFormulario($dados, $id, ['data_nascimento']);
            $this->flash('erro', 'Data de nascimento inválida. O funcionário deve ter pelo menos 15 anos.');
            $this->redirectTo($voltarPara);
        }

        if ($this->funcionario->cpfExiste($cpf, $id ?: null)) {
            $this->manterDadosFormulario($dados, $id, ['cpf']);
            $this->flash('erro', 'Já existe um funcionário cadastrado com este CPF.');
            $this->redirectTo($voltarPara);
        }

        try {
            if ($id > 0) {
                $this->funcionario->update($id, $dados);
                $this->flash('sucesso', 'Funcionário atualizado com sucesso.');
            } else {
                $this->funcionario->create($dados);
                $this->flash('sucesso', 'Funcionário cadastrado com sucesso.');
            }
        } catch (PDOException) {
            $this->manterDadosFormulario($dados, $id, []);
            $this->flash('erro', 'Não foi possível salvar o funcionário. Confira os dados informados.');
            $this->redirectTo($voltarPara);
        }

        $this->redirect('funcionarios');
    }

    public function delete(): void
    {
        $id = (int) ($_POST['id'] ?? 0);

        if ($id <= 0) {
            $this->flash('erro', 'Selecione um funcionário para excluir.');
            $this->redirect('funcionarios');
        }

        $this->funcionario->delete($id);
        $this->flash('sucesso', 'Funcionário excluído com sucesso.');
        $this->redirect('funcionarios');
    }

    private function manterDadosFormulario(array $dados, int $id, array $camposInvalidos): void
    {
        $dados['id'] = $id;
        $_SESSION['funcionario_antigo'] = $dados;
        $_SESSION['campos_invalidos_funcionario'] = $camposInvalidos;
    }

    private function dataNascimentoValida(string $data): bool
    {
        $dataConvertida = DateTime::createFromFormat('Y-m-d', $data);

        if (!$dataConvertida || $dataConvertida->format('Y-m-d') !== $data) {
            return false;
        }

        $hoje = new DateTime('today');
        $idadeMinima = (clone $hoje)->modify('-15 years');

        return $dataConvertida <= $idadeMinima && (int) $dataConvertida->format('Y') >= 1900;
    }
}
