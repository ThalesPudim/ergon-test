<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/**
 * Regras de autorização sobre publicações.
 *
 * Estas regras são a fonte única de verdade: a interface as consulta
 * para decidir o que exibir, e os componentes as consultam novamente
 * antes de executar a ação. Esconder um botão não autoriza nada.
*/
class PostPolicy
{
    /**
     * Só ó autor pode encerrar, e apenas se ainda estiver aberta. 
    */

    public function close(User $user, Post $post): bool
    {
        return $user->id === $post->user_id && ! $post->isClosed();
    }

    /**
     * Só o autor pode excluir, e apenas enquanto nenhum outro usuário 
     * tiver interagido com a publicação.
    */
    public function delete(User $user, Post $post): bool
    {
        return $user->id === $post->user_id && ! $post->hasInteractionsFromOthers();
    }

    /**
     * Ninguém interage com a publicação encerrada, nem o próprio autor. 
    */
    public function interact(User $user, Post $post): bool
    {
        return ! $post->isClosed();
    }
}
