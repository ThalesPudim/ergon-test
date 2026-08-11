<?php

namespace App\Enums;

/**
 * Natureza do conteúdo publicado.
 *
 * Persistido como string (varchar) em vez de ENUM nativo do MySQL
 * para permitir novos valores sem ALTER TABLE. A garantia de valores
 * válidos fica na camada de validação, via Rule::enum().
 */
enum PostType: string
{
    case Movie = 'movie';
    case Series = 'series';

    public function label(): string
    {
        return match ($this) {
          self::Movie => 'Filme',
          self::Series => 'Série',
        };
    }
}