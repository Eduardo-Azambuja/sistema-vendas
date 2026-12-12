<x-page title="Vendas">
    <div class="mb-4"><a href="{{ route('vendas.create') }}" class="inline-flex items-center px-3 py-1.5 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-500">Nova venda</a></div>
    <table class="min-w-full divide-y divide-gray-200">
        <thead><tr><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Documento</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Cliente</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Data</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Pagamento</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Valor</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500"></th></tr></thead>
        <tbody class="divide-y divide-gray-100">
        @foreach ($vendas as $v)
            <tr>
                <td class="px-3 py-2 text-sm text-gray-800">{{ $v->documento }}</td><td class="px-3 py-2 text-sm text-gray-800">{{ $v->cliente->nome }}</td>
                <td class="px-3 py-2 text-sm text-gray-800">{{ $v->data->format('d/m/Y') }}</td><td class="px-3 py-2 text-sm text-gray-800">{{ $v->formaPagamento->descricao }}</td>
                <td class="px-3 py-2 text-sm text-gray-800">R$ {{ number_format($v->valor, 2, ',', '.') }}</td>
                <td class="px-3 py-2 text-sm text-gray-800"><a href="{{ route('vendas.show', $v) }}" class="text-indigo-600 hover:underline">Ver</a></td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <div class="mt-4">{{ $vendas->links() }}</div>
</x-page>
