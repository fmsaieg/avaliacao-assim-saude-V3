<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;

final class Database
{
    private static ?PDO $conexao = null;

    public static function getConnection(): PDO
    {
        if (self::$conexao === null) {
            $servidor = getenv('DB_HOST') ?: '127.0.0.1';
            $banco = getenv('DB_DATABASE') ?: 'assim_saude';
            $usuario = getenv('DB_USERNAME') ?: 'root';
            $senha = getenv('DB_PASSWORD') ?: '';
            $charset = 'utf8mb4';

            $dsn = "mysql:host={$servidor};dbname={$banco};charset={$charset}";

            try {
                self::$conexao = new PDO($dsn, $usuario, $senha, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
            } catch (PDOException $excecao) {
                die('Erro ao conectar ao banco de dados: ' . htmlspecialchars($excecao->getMessage()));
            }
        }

        return self::$conexao;
    }
}
