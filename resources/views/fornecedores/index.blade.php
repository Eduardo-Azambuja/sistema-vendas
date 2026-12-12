<x-page title="Fornecedores">
    <div class="mb-4"><a href="{{ route('fornecedores.create') }}" class="inline-flex items-center px-3 py-1.5 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-500">Novo(a) fornecedor</a></div>
    <table class="min-w-full divide-y divide-gray-200">
        <thead><tr><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Nome</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Documento</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">E-mail</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Telefone</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Endereço</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500"></th></tr></thead>
        <tbody class="divide-y divide-gray-100">
        @foreach ($itens as $i)
            <tr>
                <td class="px-3 py-2 text-sm text-gray-800">{{ $i->nome }}</td><td class="px-3 py-2 text-sm text-gray-800">{{ $i->documento }}</td><td class="px-3 py-2 text-sm text-gray-800">{{ $i->email }}</td>
                <td class="px-3 py-2 text-sm text-gray-800">{{ $i->telefone }}</td><td class="px-3 py-2 text-sm text-gray-800">{{ $i->endereco }}</td>
                <td class="px-3 py-2 text-sm text-right whitespace-nowrap">
                    <a href="{{ route('fornecedores.edit', $i) }}" class="text-indigo-600 hover:underline">Editar</a>
                    <form method="POST" action="{{ route('fornecedores.destroy', $i) }}" class="inline" onsubmit="return confirm('Excluir?')">@csrf @method('DELETE')<button class="text-red-600 hover:underline text-sm">Excluir</button></form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <div class="mt-4">{{ $itens->links() }}</div>
</x-page>
