<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

final class Cargo
{
    private PDO $banco;

    public function __construct()
    {
        $this->banco = Database::getConnection();
    }

    public function all(): array
    {
        $consulta = $this->banco->query('SELECT id, nome, salario FROM cargos ORDER BY nome');
        return $consulta->fetchAll();
    }

    public function search(string $nome = ''): array
    {
        $consulta = $this->banco->prepare('SELECT id, nome, salario FROM cargos WHERE nome LIKE :nome ORDER BY nome');
        $consulta->execute(['nome' => '%' . $nome . '%']);

        return $consulta->fetchAll();
    }

    public function find(int $id): ?array
    {
        $consulta = $this->banco->prepare('SELECT id, nome, salario FROM cargos WHERE id = :id');
        $consulta->execute(['id' => $id]);
        $cargo = $consulta->fetch();

        return $cargo ?: null;
    }

    public function create(array $dados): void
    {
        $consulta = $this->banco->prepare('INSERT INTO cargos (nome, salario) VALUES (:nome, :salario)');
        $consulta->execute($dados);
    }

    public function update(int $id, array $dados): void
    {
        $consulta = $this->banco->prepare('UPDATE cargos SET nome = :nome, salario = :salario WHERE id = :id');
        $consulta->execute([
            'id' => $id,
            'nome' => $dados['nome'],
            'salario' => $dados['salario'],
        ]);
    }

    public function delete(int $id): void
    {
        $consulta = $this->banco->prepare('DELETE FROM cargos WHERE id = :id');
        $consulta->execute(['id' => $id]);
    }
}
