<?php

declare(strict_types=1);

namespace App\Core;

final class Formatter
{
    public static function cpf(?string $valor): string
    {
        $numeros = preg_replace('/\D+/', '', (string) $valor) ?? '';

        if (strlen($numeros) !== 11) {
            return (string) $valor;
        }

        return preg_replace('/(\d{3})(\d{3})(\d{3})(\d{2})/', '$1.$2.$3-$4', $numeros) ?? $numeros;
    }
}
