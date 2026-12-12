<x-page title="Contas a receber">
    <table class="min-w-full divide-y divide-gray-200">
        <thead><tr><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Documento</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Cliente</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Vencimento</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Valor</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Pagamento</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Status</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500"></th></tr></thead>
        <tbody class="divide-y divide-gray-100">
        @foreach ($contas as $c)
            <tr>
                <td class="px-3 py-2 text-sm text-gray-800">{{ $c->documento }}</td><td class="px-3 py-2 text-sm text-gray-800">{{ $c->cliente->nome }}</td>
                <td class="px-3 py-2 text-sm text-gray-800">{{ $c->data_vencimento->format('d/m/Y') }}</td>
                <td class="px-3 py-2 text-sm text-gray-800">R$ {{ number_format($c->valor, 2, ',', '.') }}</td>
                <td class="px-3 py-2 text-sm text-gray-800">{{ $c->data_pagamento?->format('d/m/Y') ?? '—' }}</td>
                <td class="px-3 py-2 text-sm text-gray-800">{{ $c->status }}</td>
                <td class="px-3 py-2 text-sm text-gray-800">
                    @unless ($c->data_pagamento)
                        <form method="POST" action="{{ route('contas-receber.baixar', $c) }}" onsubmit="return confirm('Dar baixa nesta conta?')">@csrf @method('PATCH')<button class="inline-flex items-center px-3 py-1.5 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-500">Dar baixa</button></form>
                    @endunless
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <div class="mt-4">{{ $contas->links() }}</div>
</x-page>
