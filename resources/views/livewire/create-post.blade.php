<div class="bg-white rounded-lg shadow p-6">
    <h2 class="text-lg font-semibold text-gray-900 mb-4">
        Pedir recomendação
    </h2>

    <form wire:submit="save" class="space-y-4">
        <div>
            <label for="title" class="block text-sm font-medium text-gray-700">
                Título
            </label>
            <input
                type="text"
                id="title"
                wire:model="title"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                placeholder="Nome do filme ou série">
            @error('title')
                <span class="text-sm text-red-600">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="type" class="block text-sm font-medium text-gray-700">
                Tipo
            </label>
            <select
                id="type"
                wire:model="type"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Selecione</option>
                @foreach ($types as $option)
                    <option value="{{ $option->value }}">{{ $option->label() }}</option>
                @endforeach
            </select>
            @error('type')
                <span class="text-sm text-red-600">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="description" class="block text-sm font-medium text-gray-700">
                Comentário
            </label>
            <textarea
                id="description"
                wire:model="description"
                rows="3"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                placeholder="Por que está pensando em assistir?">
            </textarea>
            @error('description')
                <span class="text-sm text-red-600">{{ $message }}</span>
            @enderror
        </div>

        <button
            type="submit"
            class="w-full bg-indigo-600 text-white rounded-md py-2 font-medium hover:bg-indigo-700">
            <span wire:loading.remove wire:target="save">Publicar</span>
            <span wire:loading wire:target="save">Publicando...</span>
        </button>
    </form>
</div>