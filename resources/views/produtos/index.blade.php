<x-page title="Produtos">
    <div class="mb-4"><a href="{{ route('produtos.create') }}" class="inline-flex items-center px-3 py-1.5 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-500">Novo produto</a></div>
    <table class="min-w-full divide-y divide-gray-200">
        <thead><tr><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Foto</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Descrição</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Categoria</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Compra</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Venda</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Estoque</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500"></th></tr></thead>
        <tbody class="divide-y divide-gray-100">
        @foreach ($produtos as $p)
            <tr>
                <td class="px-3 py-2 text-sm text-gray-800">@if ($p->foto)<img src="{{ asset('storage/'.$p->foto) }}" class="h-10 w-10 object-cover rounded">@endif</td>
                <td class="px-3 py-2 text-sm text-gray-800">{{ $p->descricao }}</td>
                <td class="px-3 py-2 text-sm text-gray-800">{{ $p->categoria->descricao }} ({{ number_format($p->categoria->margem_lucro, 2, ',', '.') }}%)</td>
                <td class="px-3 py-2 text-sm text-gray-800">R$ {{ number_format($p->valor_compra, 2, ',', '.') }}</td>
                <td class="px-3 py-2 text-sm text-gray-800">R$ {{ number_format($p->valor_venda, 2, ',', '.') }}</td>
                <td class="px-3 py-2 text-sm text-gray-800">{{ $p->quantidade_estoque }}</td>
                <td class="px-3 py-2 text-sm text-right whitespace-nowrap">
                    <a href="{{ route('produtos.edit', $p) }}" class="text-indigo-600 hover:underline">Editar</a>
                    <form method="POST" action="{{ route('produtos.destroy', $p) }}" class="inline" onsubmit="return confirm('Excluir?')">@csrf @method('DELETE')<button class="text-red-600 hover:underline text-sm">Excluir</button></form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <div class="mt-4">{{ $produtos->links() }}</div>
</x-page>
