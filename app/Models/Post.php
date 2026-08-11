<?php

namespace App\Models;

use App\Enums\InteractionType;
use App\Enums\PostStatus;
use App\Enums\PostType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Post extends Model
{
    use HasFactory;

    /**
     * Atributos preenchíveis em massa.
     *
     * `user_id` fica deliberadamente de fora: a autoria é definida
     * pelo relacionamento (auth()->user()->posts()->create()), nunca
     * por dado vindo do formulário. Isso impede forjar autoria
     * enviando um user_id no request.
     */
    protected $fillable = ['title', 'type', 'description', 'status'];

    protected function casts(): array
    {   
        return [
            'type' => PostType::class,
            'status' => PostStatus::class,
        ];
    }

    /** Autor da publicação. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Votos e acompanhamentos recebidos. */
    public function interactions(): HasMany
    {
        return $this->hasMany(Interaction::class);
    }

    public function isClosed(): bool
    {
        return $this->status === PostStatus::Closed;
    }

    /**
     * Regra de exclusão: o autor só pode excluir enquanto nenhum
     * outro usuário tiver interagido. Interações do próprio autor
     * não bloqueiam.
     */
    public function hasInteractionsFromOthers(): bool
    {
        return $this->interactions()
            ->where('user_id', '!=', $this->user_id)
            ->exists();
    }
}
