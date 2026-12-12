@php
    $itensIniciais = old('itens', [['produto_id' => '', 'quantidade' => 1]]);
    $produtosJs = $produtos->map(fn ($p) => ['id' => $p->id, 'preco' => (float) $p->valor_venda, 'estoque' => $p->quantidade_estoque])->values();
@endphp
<x-page title="Nova venda">
    <form method="POST" action="{{ route('vendas.store') }}" class="space-y-4"
          x-data="{
              itens: @js($itensIniciais),
              produtos: @js($produtosJs),
              prod(it) { return this.produtos.find(x => x.id == it.produto_id); },
              subtotal(it) { const p = this.prod(it); return p ? p.preco * Number(it.quantidade || 0) : 0; },
              total() { return this.itens.reduce((s, i) => s + this.subtotal(i), 0); }
          }">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-field name="documento" label="Documento" />
            <x-field name="data" label="Data" type="date" :value="now()->format('Y-m-d')" />
            <div>
                <x-input-label for="cliente_id" value="Cliente" />
                <select id="cliente_id" name="cliente_id" class="block mt-1 w-full rounded border-gray-300">
                    <option value="">Selecione...</option>
                    @foreach ($clientes as $c)
                        <option value="{{ $c->id }}" @selected(old('cliente_id') == $c->id)>{{ $c->nome }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('cliente_id')" class="mt-2" />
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
                    <select x-model="it.produto_id" :name="`itens[${i}][produto_id]`" class="rounded border-gray-300 text-sm">
                        <option value="">Produto...</option>
                        @foreach ($produtos as $p)
                            <option value="{{ $p->id }}">{{ $p->descricao }} (estoque {{ $p->quantidade_estoque }})</option>
                        @endforeach
                    </select>
                    <input type="number" min="1" x-model="it.quantidade" :name="`itens[${i}][quantidade]`" placeholder="Qtd" class="w-24 rounded border-gray-300 text-sm">
                    <span class="text-sm w-40">unit. R$ <span x-text="prod(it) ? prod(it).preco.toFixed(2) : '0.00'"></span></span>
                    <span class="text-sm w-32">= R$ <span x-text="subtotal(it).toFixed(2)"></span></span>
                    <button type="button" x-show="itens.length > 1" @click="itens.splice(i, 1)" class="text-red-600 text-sm">remover</button>
                </div>
            </template>
            <x-input-error :messages="$errors->get('itens.*')" class="mb-2" />
            <button type="button" @click="itens.push({ produto_id: '', quantidade: 1 })" class="text-sm text-indigo-600">+ adicionar item</button>
            <p class="mt-3 font-semibold">Total: R$ <span x-text="total().toFixed(2)"></span></p>
        </div>

        <x-primary-button>Registrar venda</x-primary-button>
        <a href="{{ route('vendas.index') }}" class="ml-2 text-sm text-gray-600">Cancelar</a>
    </form>
</x-page>
