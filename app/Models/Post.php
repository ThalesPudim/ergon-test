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


    /**
     * Registra ou atualiza a interação de um usuário com a publicação.
     *
     * Comportamento definido para troca de voto: clicar no voto que já
     * está ativo remove o voto e mantém apenas o acompanhamento; clicar
     * no voto oposto troca. Um usuário nunca tem mais de um registro
     * nesta publicação — a unicidade é garantida por índice no banco.
    */

    public function registerInteraction(User $user, InteractionType $type): void
    {
        $current = $this->interactions()
            ->where('user_id', $user->id)
            ->first();

        if ($current && $current->type === $type) {
            $current->delete();

            return;
        }

        $this->interactions()->updateOrCreate(
            ['user_id' => $user->id],
            ['type' => $type],
        );
    }


    /** Interação do usuário informado, se existir. */
    public function interactionFor(?User $user): ?Interaction
    {
        if(! $user) {
            return null;
        }
        
        return $this->interactions->firstWhere('user_id', $user->id);
    }
}
