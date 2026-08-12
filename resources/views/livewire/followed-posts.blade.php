<div class="space-y-4">
    @forelse ($posts as $post)
        @php
            $mine = $post->interactionFor(auth()->user());
        @endphp

        <div class="rounded-lg shadow p-5 {{ $post->isClosed() ? 'bg-gray-100' : 'bg-white' }}"
             wire:key="followed-{{ $post->id }}">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h3 class="font-semibold text-gray-900">{{ $post->title }}</h3>
                    <p class="text-sm text-gray-500">
                        {{ $post->type->label() }} · por {{ $post->user->name }} ·
                        {{ $post->created_at->format('d/m/Y') }}
                    </p>
                </div>

                <span class="shrink-0 text-xs px-2 py-1 rounded-full
                    {{ $post->isClosed() ? 'bg-gray-300 text-gray-700' : 'bg-green-100 text-green-800' }}">
                    {{ $post->status->label() }}
                </span>
            </div>

            <p class="mt-3 text-gray-700">{{ $post->description }}</p>

            <div class="mt-4 flex items-center gap-4 text-sm">
                <span class="text-green-700">Recomendam: {{ $post->recommend_count }}</span>
                <span class="text-red-700">Não recomendam: {{ $post->not_recommend_count }}</span>
                <span class="text-gray-500">
                    Você: {{ $mine?->type->label() }}
                </span>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-lg shadow p-6 text-center text-gray-500">
            Você ainda não acompanha nenhuma publicação.
        </div>
    @endforelse

    <div>{{ $posts->links() }}</div>
</div>