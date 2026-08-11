<?php

namespace App\Enums;


/**
 * Tipos possíveis de interação de um usuário com uma publicação.
 *
 * Os três valores convivem na mesma tabela porque um voto também
 * implica acompanhamento: qualquer registro em `interactions` já
 * significa que o usuário acompanha aquela publicação.
 */
enum InteractionType: string 
{
  case Recommend = 'recommend';
  case NotRecommend = 'not_recommend';
  case Follow = 'follow';

  /**
   * Indica se a interação representa um voto de fato.
   * Usado nas contagens do feed e na troca de voto.
   */
  public function isVote(): bool
  {
    return $this !== self::Follow;
  }

  public function label(): string
  {
    return match ($this) {
      self::Recommend => 'Recomendo',
      self::NotRecommend => 'Não recomendo',
      self::Follow => 'Acompanhado',
    };
  }
  
}