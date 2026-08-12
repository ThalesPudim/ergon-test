<?php

namespace Tests\Feature;

use App\Enums\InteractionType;
use App\Livewire\Feed;
use App\Models\Interaction;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;


/**
 * Regras de negócio protegidas por teste.
 *
 * A escolha destes três cenários é deliberada: todos dependem de
 * verificação no servidor e não podem ser garantidos apenas escondendo
 * botões na interface.
*/
class PostRulesTest extends TestCase
{

    use RefreshDatabase;

    /**
     * Publicação encerrada não aceita novos votos, mesmo que a camada
     * chegue direto ao componente sem passar pela interface. 
    */
    public function test_publicacao_encerrada_nao_recebe_voto(): void
    {
        $post = Post::factory()->closed()->create();
        $voter = User::factory()->create();

        $this->actingAs($voter);

        Livewire::test(Feed::class)
            ->call('interact', $post->id, InteractionType::Recommend->value)
            ->assertForbidden();

        $this->assertDatabaseCount('interactions', 0);
    }

    /**
     * A autorização de exclusão é do autor. Outro usuário não pode
     * excluir, ainda que conheça o id da publicação. 
    */
    public function test_usuario_nao_exclui_publicacao_de_outro(): void
    {
        $post = Post::factory()->create();
        $outro = User::factory()->create();

        $this->actingAs($outro);

        Livewire::test(Feed::class)
            ->call('destroy', $post->id)
            ->assertForbidden();

        $this->assertDatabaseHas('posts', ['id' => $post->id]);
    }

    /**
     * O autor perde o direito de excluir assim que outro usuário
     * Interage: os votos já registrados não podem ser descartados. 
    */
    public function test_autor_nao_exclui_publicaco_com_interacao_de_terceiros(): void
    {
        $autor = User::factory()->create();
        $post = Post::factory()->create(['user_id' => $autor->id]);

        Interaction::factory()->recommend()->create([
            'post_id' => $post->id,
            'user_id' => User::factory()->create()->id,
        ]);

        $this->actingAs($autor);

        Livewire::test(Feed::class)
            ->call('destroy', $post->id)
            ->assertForbidden();
        
        $this->assertDatabaseHas('posts', ['id' => $post->id]);
    }
}
