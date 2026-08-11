<?php

namespace App\Enums;

enum PostType: string
{
    case Movie = 'movie';
    case Series = 'series';

    public function label(): sting
    {
        return match ($this) {
          self::Movie => 'Filme',
          self::Series => 'Série',
        } 
    }
}