<?php

namespace App\Models;

use App\Enums\InteractionType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Registro único da relação entre um usuário e uma publicação.
 *
 * A unicidade é garantida no banco por índice único em
 * (user_id, post_id) — trocar de voto é um UPDATE do campo `type`,
 * não a criação de um novo registro.
 */
class Interaction extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'post_id', 'type'];

    protected function casts(): array
    {
        return ['type' => InteractionType::class];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }
}
