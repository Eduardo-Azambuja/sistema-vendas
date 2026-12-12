<x-page :title="isset($item) ? 'Editar produto' : 'Novo produto'">
    <form method="POST" enctype="multipart/form-data" action="{{ isset($item) ? route('produtos.update', $item) : route('produtos.store') }}" class="space-y-4 max-w-xl">
        @csrf
        @isset($item) @method('PUT') @endisset
        <x-field name="descricao" label="Descrição" :value="$item->descricao ?? null" />
        <x-field name="valor_compra" label="Valor de compra (R$)" type="number" step="0.01" :value="$item->valor_compra ?? 0" />
        <div>
            <x-input-label for="categoria_id" value="Categoria" />
            <select id="categoria_id" name="categoria_id" class="block mt-1 w-full rounded border-gray-300">
                <option value="">Selecione...</option>
                @foreach ($categorias as $c)
                    <option value="{{ $c->id }}" @selected(old('categoria_id', $item->categoria_id ?? null) == $c->id)>{{ $c->descricao }} ({{ $c->margem_lucro }}%)</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('categoria_id')" class="mt-2" />
        </div>
        @isset($item)
            <p class="text-sm text-gray-600">Valor de venda (calculado pela margem da categoria): <strong>R$ {{ number_format($item->valor_venda, 2, ',', '.') }}</strong></p>
        @endisset
        <x-field name="quantidade_estoque" label="Quantidade em estoque" type="number" :value="$item->quantidade_estoque ?? 0" />
        <div>
            <x-input-label for="foto" value="Foto do produto (imagem até 2 MB)" />
            @if (isset($item) && $item->foto)
                <img src="{{ asset('storage/'.$item->foto) }}" class="h-20 mb-2 rounded">
            @endif
            <input id="foto" name="foto" type="file" accept="image/*" class="block mt-1 w-full text-sm">
            <x-input-error :messages="$errors->get('foto')" class="mt-2" />
        </div>
        <x-primary-button>Salvar</x-primary-button>
        <a href="{{ route('produtos.index') }}" class="ml-2 text-sm text-gray-600">Cancelar</a>
    </form>
</x-page>
