@php
    $itensIniciais = old('itens', [['produto_id' => '', 'quantidade' => 1, 'valor_unitario' => '']]);
    $produtosJs = $produtos->map(fn ($p) => ['id' => $p->id, 'compra' => (float) $p->valor_compra])->values();
@endphp
<x-page title="Nova compra">
    <form method="POST" action="{{ route('compras.store') }}" class="space-y-4"
          x-data="{
              itens: @js($itensIniciais),
              produtos: @js($produtosJs),
              sugerir(it) { const p = this.produtos.find(x => x.id == it.produto_id); if (p && !it.valor_unitario) it.valor_unitario = p.compra; },
              total() { return this.itens.reduce((s, i) => s + (Number(i.quantidade) * Number(i.valor_unitario) || 0), 0); }
          }">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-field name="documento" label="Documento (nº da nota)" />
            <x-field name="data" label="Data" type="date" :value="now()->format('Y-m-d')" />
            <div>
                <x-input-label for="fornecedor_id" value="Fornecedor" />
                <select id="fornecedor_id" name="fornecedor_id" class="block mt-1 w-full rounded border-gray-300">
                    <option value="">Selecione...</option>
                    @foreach ($fornecedores as $f)
                        <option value="{{ $f->id }}" @selected(old('fornecedor_id') == $f->id)>{{ $f->nome }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('fornecedor_id')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="forma_pagamento_id" value="Forma de pagamento" />
                <select id="forma_pagamento_id" name="forma_pagamento_id" class="block mt-1 w-full rounded border-gray-300">
                    <option value="">Selecione...</option>
                    @foreach ($formas as $f)
                        <option value="{{ $f->id }}" @selected(old('forma_pagamento_id') == $f->id)>{{ $f->descricao }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('forma_pagamento_id')" class="mt-2" />
            </div>
        </div>

        <div>
            <h3 class="font-semibold mb-2">Itens</h3>
            <x-input-error :messages="$errors->get('itens')" class="mb-2" />
            <template x-for="(it, i) in itens" :key="i">
                <div class="flex flex-wrap gap-2 items-center mb-2">
                    <select x-model="it.produto_id" @change="sugerir(it)" :name="`itens[${i}][produto_id]`" class="rounded border-gray-300 text-sm">
                        <option value="">Produto...</option>
                        @foreach ($produtos as $p)
                            <option value="{{ $p->id }}">{{ $p->descricao }}</option>
                        @endforeach
                    </select>
                    <input type="number" min="1" x-model="it.quantidade" :name="`itens[${i}][quantidade]`" placeholder="Qtd" class="w-24 rounded border-gray-300 text-sm">
                    <input type="number" step="0.01" min="0" x-model="it.valor_unitario" :name="`itens[${i}][valor_unitario]`" placeholder="Valor unit." class="w-32 rounded border-gray-300 text-sm">
                    <span class="text-sm w-32">= R$ <span x-text="(it.quantidade * it.valor_unitario || 0).toFixed(2)"></span></span>
                    <button type="button" x-show="itens.length > 1" @click="itens.splice(i, 1)" class="text-red-600 text-sm">remover</button>
                </div>
            </template>
            <x-input-error :messages="$errors->get('itens.*')" class="mb-2" />
            <button type="button" @click="itens.push({ produto_id: '', quantidade: 1, valor_unitario: '' })" class="text-sm text-indigo-600">+ adicionar item</button>
            <p class="mt-3 font-semibold">Total: R$ <span x-text="total().toFixed(2)"></span></p>
        </div>

        <x-primary-button>Registrar compra</x-primary-button>
        <a href="{{ route('compras.index') }}" class="ml-2 text-sm text-gray-600">Cancelar</a>
    </form>
</x-page>
