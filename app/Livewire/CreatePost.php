<?php

namespace App\Livewire;

use App\Enums\PostType;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Validate;
use Livewire\Component;

/**
 * Formulário de criação de publicação.
 *
 * A autoria vem sempre de auth()->user(), nunca do formulário,
 * de modo que não há como forjar publicação em nome de outro usuário.
 */
class CreatePost extends Component
{
    public string $title = '';

    public string $type = '';

    public string $description = '';

    /**
     * Regras aplicadas no servidor a cada submissão.
     * A validação de `type` usa o enum como fonte de verdade,
     * então valores fora dos casos definidos são rejeitados.
     */
    protected function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:2', 'max:255'],
            'type' => ['required', Rule::enum(PostType::class)],
            'description' => ['required', 'string', 'min:5', 'max:2000'],
        ];
    }

    public function save(): void
    {
        $data = $this->validate();

        auth()->user()->posts()->create($data);

        $this->reset();

        session()->flash('status', 'Publicação criada.');

        $this->dispatch('post-created');
    }

    public function render()
    {
        return view('livewire.create-post', [
            'types' => PostType::cases(),
        ]);
    }
}
