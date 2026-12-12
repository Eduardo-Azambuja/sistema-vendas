<x-page :title="isset($item) ? 'Editar categoria' : 'Nova categoria'">
    <form method="POST" action="{{ isset($item) ? route('categorias.update', $item) : route('categorias.store') }}" class="space-y-4 max-w-xl">
        @csrf
        @isset($item) @method('PUT') @endisset
        <x-field name="descricao" label="Descrição" :value="$item->descricao ?? null" />
        @unless (isset($item))
            <x-field name="margem_lucro" label="Margem de lucro (%)" type="number" step="0.01" />
        @else
            <p class="text-sm text-gray-500">Para alterar a margem, use o campo "Alterar margem" na listagem.</p>
        @endunless
        <x-primary-button>Salvar</x-primary-button>
        <a href="{{ route('categorias.index') }}" class="ml-2 text-sm text-gray-600">Cancelar</a>
    </form>
</x-page>
