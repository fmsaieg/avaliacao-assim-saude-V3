<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

final class Funcionario
{
    private PDO $banco;

    public function __construct()
    {
        $this->banco = Database::getConnection();
    }

    public function search(string $termo = ''): array
    {
        $numeros = self::somenteNumeros($termo);
        $sql = 'SELECT f.*, c.nome AS cargo_nome, c.salario
                FROM funcionarios f
                INNER JOIN cargos c ON c.id = f.cargo_id
                WHERE f.nome LIKE :termo';
        $parametros = ['termo' => '%' . $termo . '%'];

        if ($numeros !== '') {
            $sql .= ' OR f.cpf LIKE :cpf';
            $parametros['cpf'] = '%' . $numeros . '%';
        }

        $sql .= ' ORDER BY f.nome';

        $consulta = $this->banco->prepare($sql);
        $consulta->execute($parametros);

        return $consulta->fetchAll();
    }

    public function report(string $nome = '', ?int $cargoSelecionado = null): array
    {
        $sql = 'SELECT f.nome, f.telefone, c.nome AS cargo_nome, c.salario
                FROM funcionarios f
                INNER JOIN cargos c ON c.id = f.cargo_id
                WHERE f.nome LIKE :nome';
        $parametros = ['nome' => '%' . $nome . '%'];

        if ($cargoSelecionado !== null) {
            $sql .= ' AND f.cargo_id = :cargo_id';
            $parametros['cargo_id'] = $cargoSelecionado;
        }

        $sql .= ' ORDER BY f.nome';

        $consulta = $this->banco->prepare($sql);
        $consulta->execute($parametros);

        return $consulta->fetchAll();
    }

    public function find(int $id): ?array
    {
        $consulta = $this->banco->prepare('SELECT * FROM funcionarios WHERE id = :id');
        $consulta->execute(['id' => $id]);
        $funcionario = $consulta->fetch();

        return $funcionario ?: null;
    }

    public function cpfExiste(string $cpf, ?int $idIgnorado = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM funcionarios WHERE cpf = :cpf';
        $parametros = ['cpf' => $cpf];

        if ($idIgnorado !== null) {
            $sql .= ' AND id <> :id';
            $parametros['id'] = $idIgnorado;
        }

        $consulta = $this->banco->prepare($sql);
        $consulta->execute($parametros);

        return (int) $consulta->fetchColumn() > 0;
    }

    public function create(array $dados): void
    {
        $consulta = $this->banco->prepare(
            'INSERT INTO funcionarios
             (nome, data_nascimento, cep, logradouro, numero, complemento, bairro, municipio, uf, cpf, email, telefone, cargo_id)
             VALUES
             (:nome, :data_nascimento, :cep, :logradouro, :numero, :complemento, :bairro, :municipio, :uf, :cpf, :email, :telefone, :cargo_id)'
        );
        $consulta->execute($dados);
    }

    public function update(int $id, array $dados): void
    {
        $dados['id'] = $id;
        $consulta = $this->banco->prepare(
            'UPDATE funcionarios SET
                nome = :nome,
                data_nascimento = :data_nascimento,
                cep = :cep,
                logradouro = :logradouro,
                numero = :numero,
                complemento = :complemento,
                bairro = :bairro,
                municipio = :municipio,
                uf = :uf,
                cpf = :cpf,
                email = :email,
                telefone = :telefone,
                cargo_id = :cargo_id
             WHERE id = :id'
        );
        $consulta->execute($dados);
    }

    public function delete(int $id): void
    {
        $consulta = $this->banco->prepare('DELETE FROM funcionarios WHERE id = :id');
        $consulta->execute(['id' => $id]);
    }

    public static function somenteNumeros(string $valor): string
    {
        return preg_replace('/\D+/', '', $valor) ?? '';
    }

    public static function cpfValido(string $cpf): bool
    {
        $cpf = self::somenteNumeros($cpf);

        if (strlen($cpf) !== 11 || preg_match('/^(\d)\1{10}$/', $cpf)) {
            return false;
        }

        for ($posicao = 9; $posicao < 11; $posicao++) {
            $soma = 0;

            for ($indice = 0; $indice < $posicao; $indice++) {
                $soma += (int) $cpf[$indice] * (($posicao + 1) - $indice);
            }

            $digito = ((10 * $soma) % 11) % 10;

            if ((int) $cpf[$posicao] !== $digito) {
                return false;
            }
        }

        return true;
    }
}
