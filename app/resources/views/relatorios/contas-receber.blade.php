<x-page title="Relatório de contas a receber">
    <form method="GET" class="flex flex-wrap gap-4 items-end mb-6">
        <div>
            <x-input-label for="data_inicio" value="Vendas de" />
            <x-text-input id="data_inicio" name="data_inicio" type="date" :value="$inicio" class="mt-1" />
        </div>
        <div>
            <x-input-label for="data_fim" value="até" />
            <x-text-input id="data_fim" name="data_fim" type="date" :value="$fim" class="mt-1" />
        </div>
        <x-primary-button>Filtrar</x-primary-button>
    </form>
    <x-input-error :messages="$errors->get('data_fim')" class="mb-2" />

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="rounded border border-red-200 bg-red-50 p-4"><div class="text-sm text-red-700">Não pagos vencidos</div><div class="text-xl font-bold text-red-800">R$ {{ number_format($totais['vencidos'], 2, ',', '.') }}</div></div>
        <div class="rounded border border-yellow-200 bg-yellow-50 p-4"><div class="text-sm text-yellow-700">Não pagos a vencer</div><div class="text-xl font-bold text-yellow-800">R$ {{ number_format($totais['a_vencer'], 2, ',', '.') }}</div></div>
        <div class="rounded border border-green-200 bg-green-50 p-4"><div class="text-sm text-green-700">Pagos</div><div class="text-xl font-bold text-green-800">R$ {{ number_format($totais['pagos'], 2, ',', '.') }}</div></div>
    </div>

    <table class="min-w-full divide-y divide-gray-200">
        <thead><tr><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Venda</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Data venda</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Cliente</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Conta</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Vencimento</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Valor</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Status</th></tr></thead>
        <tbody class="divide-y divide-gray-100">
        @forelse ($contas as $c)
            <tr>
                <td class="px-3 py-2 text-sm text-gray-800">{{ $c->venda->documento }}</td><td class="px-3 py-2 text-sm text-gray-800">{{ $c->venda->data->format('d/m/Y') }}</td>
                <td class="px-3 py-2 text-sm text-gray-800">{{ $c->cliente->nome }}</td><td class="px-3 py-2 text-sm text-gray-800">{{ $c->documento }}</td>
                <td class="px-3 py-2 text-sm text-gray-800">{{ $c->data_vencimento->format('d/m/Y') }}</td>
                <td class="px-3 py-2 text-sm text-gray-800">R$ {{ number_format($c->valor, 2, ',', '.') }}</td>
                <td class="px-3 py-2 text-sm text-gray-800">{{ $c->status }}</td>
            </tr>
        @empty
            <tr><td colspan="7" class="px-3 py-4 text-sm text-gray-500">Nenhuma conta no período.</td></tr>
        @endforelse
        </tbody>
    </table>
    <div class="mt-4">{{ $contas->links() }}</div>
</x-page>
