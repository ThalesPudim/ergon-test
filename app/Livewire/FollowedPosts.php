<?php

namespace App\Livewire;

use App\Enums\InteractionType;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Publicações que o usuário acompanha.
 *
 * Como qualquer registro em `interactions` já significa acompanhamento,
 * basta filtrar pelas publicações que possuem interação do usuário —
 * sem distinguir entre voto e acompanhamento simples.
 *
 * Aqui não há filtro por status: publicações encerradas continuam
 * visíveis para consulta dos resultados.
*/
class FollowedPosts extends Component
{
    use WithPagination;
    
    public function render()
    {
        $posts = Post::query()
            ->whereHas('interactions', fn ($q) => $q->where('user_id', Auth::id()))
            ->with('user')
            ->withCount([
                'interactions as recommend_count' => fn ($q) => $q->where('type', InteractionType::Recommend),
                'interactions as not_recommend_count' => fn ($q) => $q->where('type', InteractionType::NotRecommend),
            ])
            ->with(['interactions' => fn ($q) => $q->where('user_id', Auth::id())])
            ->latest()
            ->paginate(10);

        return view('livewire.followed-posts',['posts' => $posts]);
    }
}
