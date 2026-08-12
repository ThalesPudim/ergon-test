<?php

namespace App\Livewire;

use App\Enums\InteractionType;
use App\Enums\PostStatus;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Feed central com as publicações abertas.
*/
class Feed extends Component
{

    use WithPagination;

    /**
     * Recarrega o feed quando uma publicação é cirada em outro componente.
    */
    #[On('post-created')]
    public function refreshFeed(): void
    {
        $this->resetPage();
    }

    /**
     * Registra a interação do usuário autenticado
     * 
     * A publicação é buscada aqui pelo id, e não recebida do frontend,
     * De modo que a verificação de estado acontece sempre no servidor 
    */
    public function interact(int $postId, string $type): void
    {
        $post = Post::findOrFail($postId);

        if ($post->isClosed()) {
            session()->flash('error', 'Esta publicação está encerrada.');

            return;
        }
        
        $post->registerInteraction(Auth::user(), InteractionType::from($type));
    }

    public function render()
    {
        $posts = Post::query()
            ->where('status', PostStatus::Open)
            ->with('user')
            ->withCount([
                'interactions as recommend_count' => fn ($q) => $q->where('type', InteractionType::Recommend),
                'interactions as not_recommend_count' => fn ($q) => $q->where('type', InteractionType::NotRecommend),
            ])
            ->with(['interactions' => fn ($q) => $q->where('user_id', Auth::id())])
            ->latest()
            ->paginate(10);

        return view('livewire.feed', ['posts' => $posts]);
    }
}
