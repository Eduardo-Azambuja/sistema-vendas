@php
    $itensIniciais = old('itens', isset($item)
        ? $item->itens->map(fn ($i) => ['porcentagem' => (float) $i->porcentagem, 'dia' => $i->dia])->all()
        : [['porcentagem' => 100, 'dia' => 30]]);
@endphp
<x-page :title="isset($item) ? 'Editar forma de pagamento' : 'Nova forma de pagamento'">
    <form method="POST" action="{{ isset($item) ? route('formas-pagamento.update', $item) : route('formas-pagamento.store') }}" class="space-y-4 max-w-xl"
          x-data="{ itens: @js($itensIniciais) }">
        @csrf
        @isset($item) @method('PUT') @endisset
        <x-field name="descricao" label="Descrição (ex.: 3x sem juros)" :value="$item->descricao ?? null" />

        <div>
            <x-input-label value="Parcelas (porcentagem do total e dias após a data da operação)" />
            <template x-for="(it, i) in itens" :key="i">
                <div class="flex gap-2 items-center mt-2">
                    <span class="text-sm w-6" x-text="i + 1"></span>
                    <input type="number" step="0.01" min="0" x-model="it.porcentagem" :name="`itens[${i}][porcentagem]`" placeholder="%" class="w-28 rounded border-gray-300 text-sm">
                    <span class="text-sm">%</span>
                    <input type="number" min="0" x-model="it.dia" :name="`itens[${i}][dia]`" placeholder="dias" class="w-28 rounded border-gray-300 text-sm">
                    <span class="text-sm">dias</span>
                    <button type="button" x-show="itens.length > 1" @click="itens.splice(i, 1)" class="text-red-600 text-sm">remover</button>
                </div>
            </template>
            <button type="button" @click="itens.push({ porcentagem: '', dia: '' })" class="mt-2 text-sm text-indigo-600">+ adicionar parcela</button>
            <p class="text-sm mt-2">Soma: <strong x-text="itens.reduce((s, x) => s + Number(x.porcentagem || 0), 0).toFixed(2)"></strong>% (precisa ser 100) · Nº de parcelas: <strong x-text="itens.length"></strong></p>
            <x-input-error :messages="$errors->get('itens')" class="mt-2" />
            <x-input-error :messages="$errors->get('itens.*')" class="mt-2" />
        </div>

        <x-primary-button>Salvar</x-primary-button>
        <a href="{{ route('formas-pagamento.index') }}" class="ml-2 text-sm text-gray-600">Cancelar</a>
    </form>
</x-page>
