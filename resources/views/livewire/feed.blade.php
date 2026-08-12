<div class="space-y-4">
    @if (session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-md p-3 text-sm">
            {{ session('error') }}
        </div>
    @endif

    @forelse ($posts as $post)
        @php
            $mine = $post->interactionFor(auth()->user());
        @endphp

        <div class="bg-white rounded-lg shadow p-5" wire:key="post-{{ $post->id }}">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h3 class="font-semibold text-gray-900">{{ $post->title }}</h3>
                    <p class="text-sm text-gray-500">
                        {{ $post->type->label() }} · por {{ $post->user->name }} ·
                        {{ $post->created_at->format('d/m/Y') }}
                    </p>
                </div>

                <span class="shrink-0 text-xs px-2 py-1 rounded-full bg-green-100 text-green-800">
                    {{ $post->status->label() }}
                </span>
            </div>

            <p class="mt-3 text-gray-700">{{ $post->description }}</p>

            <div class="mt-4 flex flex-wrap items-center gap-2">
                <button
                    wire:click="interact({{ $post->id }}, 'recommend')"
                    class="px-3 py-1.5 rounded-md text-sm font-medium border
                        {{ $mine?->type === \App\Enums\InteractionType::Recommend
                            ? 'bg-green-600 text-white border-green-600'
                            : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50' }}"
                >
                    Recomendo ({{ $post->recommend_count }})
                </button>

                <button
                    wire:click="interact({{ $post->id }}, 'not_recommend')"
                    class="px-3 py-1.5 rounded-md text-sm font-medium border
                        {{ $mine?->type === \App\Enums\InteractionType::NotRecommend
                            ? 'bg-red-600 text-white border-red-600'
                            : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50' }}"
                >
                    Não recomendo ({{ $post->not_recommend_count }})
                </button>

                @if ($mine?->type === \App\Enums\InteractionType::Follow)
                    <button
                        wire:click="interact({{ $post->id }}, 'follow')"
                        class="px-3 py-1.5 rounded-md text-sm font-medium border bg-indigo-600 text-white border-indigo-600 hover:bg-indigo-700"
                        title="Clique para deixar de acompanhar"
                    >
                        ✓ Acompanhando
                    </button>
                @elseif ($mine)
                    <span class="inline-flex items-center gap-1 px-3 py-1.5 text-sm text-indigo-700">
                        ✓ Acompanhando
                    </span>
                @else
                    <button
                        wire:click="interact({{ $post->id }}, 'follow')"
                        class="px-3 py-1.5 rounded-md text-sm font-medium border bg-white text-gray-700 border-gray-300 hover:bg-gray-50"
                    >
                        Acompanhar
                    </button>
                @endif
            </div>
            @can('close', $post)
                <div class="mt-3 pt-3 border-t border-gray-100 flex items-center gap-3">
                    <button
                        wire:click="close({{ $post->id }})"
                        class="text-sm text-gray-600 hover:text-gray-900"
                    >
                        Encerrar publicação
                    </button>

                    @can('delete', $post)
                        {{--
                            Estado de confirmação tratado no Alpine porque é
                            puramente visual: não persiste nada e não depende
                            do servidor. Levar isso ao Livewire custaria uma
                            requisição só para exibir um aviso.
                        --}}
                        <div x-data="{ confirming: false }" class="flex items-center gap-2">
                            <button
                                x-show="!confirming"
                                x-on:click="confirming = true"
                                class="text-sm text-red-600 hover:text-red-800"
                            >
                                Excluir
                            </button>

                            <template x-if="confirming">
                                <div class="flex items-center gap-2">
                                    <span class="text-sm text-gray-700">Excluir esta publicação?</span>

                                    <button
                                        wire:click="destroy({{ $post->id }})"
                                        class="text-sm font-medium text-red-600 hover:text-red-800"
                                    >
                                        Sim
                                    </button>

                                    <button
                                        x-on:click="confirming = false"
                                        class="text-sm text-gray-500 hover:text-gray-700"
                                    >
                                        Cancelar
                                    </button>
                                </div>
                            </template>
                        </div>
                    @endcan
                </div>
            @endcan
        </div>
    @empty
        <div class="bg-white rounded-lg shadow p-6 text-center text-gray-500">
            Nenhuma publicação aberta no momento.
        </div>
    @endforelse

    <div>
        {{ $posts->links() }}
    </div>
</div>