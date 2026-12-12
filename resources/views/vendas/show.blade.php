<x-page title="Venda {{ $venda->documento }}">
    <p class="text-sm mb-1"><strong>Cliente:</strong> {{ $venda->cliente->nome }}</p>
    <p class="text-sm mb-1"><strong>Data:</strong> {{ $venda->data->format('d/m/Y') }}</p>
    <p class="text-sm mb-4"><strong>Pagamento:</strong> {{ $venda->formaPagamento->descricao }}</p>

    <h3 class="font-semibold mb-2">Itens</h3>
    <table class="min-w-full divide-y divide-gray-200 mb-4">
        <thead><tr><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Produto</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Qtd</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Valor unit.</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Total</th></tr></thead>
        <tbody class="divide-y divide-gray-100">
        @foreach ($venda->itens as $i)
            <tr><td class="px-3 py-2 text-sm text-gray-800">{{ $i->produto->descricao }}</td><td class="px-3 py-2 text-sm text-gray-800">{{ $i->quantidade }}</td>
                <td class="px-3 py-2 text-sm text-gray-800">R$ {{ number_format($i->valor_unitario, 2, ',', '.') }}</td>
                <td class="px-3 py-2 text-sm text-gray-800">R$ {{ number_format($i->valor_total, 2, ',', '.') }}</td></tr>
        @endforeach
        </tbody>
        <tfoot><tr><td colspan="3" class="px-3 py-2 text-right font-semibold">Total</td><td class="px-3 py-2 font-semibold">R$ {{ number_format($venda->valor, 2, ',', '.') }}</td></tr></tfoot>
    </table>

    <h3 class="font-semibold mb-2">Contas a receber geradas</h3>
    <table class="min-w-full divide-y divide-gray-200">
        <thead><tr><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Documento</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Vencimento</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Valor</th></tr></thead>
        <tbody class="divide-y divide-gray-100">
        @foreach ($venda->contasReceber as $c)
            <tr><td class="px-3 py-2 text-sm text-gray-800">{{ $c->documento }}</td><td class="px-3 py-2 text-sm text-gray-800">{{ $c->data_vencimento->format('d/m/Y') }}</td>
                <td class="px-3 py-2 text-sm text-gray-800">R$ {{ number_format($c->valor, 2, ',', '.') }}</td></tr>
        @endforeach
        </tbody>
    </table>
    <a href="{{ route('vendas.index') }}" class="inline-block mt-4 text-sm text-gray-600">&larr; Voltar</a>
</x-page>
