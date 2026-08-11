<?php

namespace App\Enums;

enum InteractionType: string 
{
  case Recommend = 'recommend';
  case NotRecommend = 'not_recommend';
  case FOllow = 'follow';

  public function isVote(): bool
  {
    return $this !== self::Follow;
  }
}