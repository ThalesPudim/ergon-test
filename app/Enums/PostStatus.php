<?php

namespace App\Enums;

/**
 * Situação da publicação.
 *
 * Uma publicação encerrada mantém os resultados visíveis, mas não
 * aceita novos votos nem novos acompanhamentos.
 */
enum PostStatus: string
{
  case Open  = 'open';
  case Closed  = 'closed';

  public function label(): string
  {
    return match ($this) {
      self::Open  => 'Aberta',
      self::Closed  => 'Encerrada',
    };
  }
}