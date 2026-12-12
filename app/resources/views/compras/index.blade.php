<x-page title="Compras">
    <div class="mb-4"><a href="{{ route('compras.create') }}" class="inline-flex items-center px-3 py-1.5 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-500">Nova compra</a></div>
    <table class="min-w-full divide-y divide-gray-200">
        <thead><tr><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Documento</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Fornecedor</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Data</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Pagamento</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Valor</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500"></th></tr></thead>
        <tbody class="divide-y divide-gray-100">
        @foreach ($compras as $c)
            <tr>
                <td class="px-3 py-2 text-sm text-gray-800">{{ $c->documento }}</td><td class="px-3 py-2 text-sm text-gray-800">{{ $c->fornecedor->nome }}</td>
                <td class="px-3 py-2 text-sm text-gray-800">{{ $c->data->format('d/m/Y') }}</td><td class="px-3 py-2 text-sm text-gray-800">{{ $c->formaPagamento->descricao }}</td>
                <td class="px-3 py-2 text-sm text-gray-800">R$ {{ number_format($c->valor, 2, ',', '.') }}</td>
                <td class="px-3 py-2 text-sm text-gray-800"><a href="{{ route('compras.show', $c) }}" class="text-indigo-600 hover:underline">Ver</a></td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <div class="mt-4">{{ $compras->links() }}</div>
</x-page>
