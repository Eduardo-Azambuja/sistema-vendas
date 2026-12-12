<x-page title="Contas a pagar">
    <table class="min-w-full divide-y divide-gray-200">
        <thead><tr><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Documento</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Fornecedor</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Vencimento</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Valor</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Pagamento</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Situação</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500"></th></tr></thead>
        <tbody class="divide-y divide-gray-100">
        @foreach ($contas as $c)
            <tr>
                <td class="px-3 py-2 text-sm text-gray-800">{{ $c->documento }}</td><td class="px-3 py-2 text-sm text-gray-800">{{ $c->fornecedor->nome }}</td>
                <td class="px-3 py-2 text-sm text-gray-800">{{ $c->data_vencimento->format('d/m/Y') }}</td>
                <td class="px-3 py-2 text-sm text-gray-800">R$ {{ number_format($c->valor, 2, ',', '.') }}</td>
                <td class="px-3 py-2 text-sm text-gray-800">{{ $c->data_pagamento?->format('d/m/Y') ?? '—' }}</td>
                <td class="px-3 py-2 text-sm text-gray-800">{{ ucfirst($c->situacao) }}</td>
                <td class="px-3 py-2 text-sm text-gray-800">
                    @if ($c->situacao !== 'paga')
                        <form method="POST" action="{{ route('contas-pagar.baixar', $c) }}" onsubmit="return confirm('Dar baixa nesta conta?')">@csrf @method('PATCH')<button class="inline-flex items-center px-3 py-1.5 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-500">Dar baixa</button></form>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <div class="mt-4">{{ $contas->links() }}</div>
</x-page>
