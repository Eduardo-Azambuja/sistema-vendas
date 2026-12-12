<x-page title="Categorias">
    <div class="flex justify-between mb-4">
        <a href="{{ route('categorias.create') }}" class="inline-flex items-center px-3 py-1.5 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-500">Nova categoria</a>
    </div>
    <x-input-error :messages="$errors->get('margem_lucro')" class="mb-2" />
    <table class="min-w-full divide-y divide-gray-200">
        <thead><tr><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Descrição</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Margem de lucro</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Alterar margem (reprecifica produtos)</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500"></th></tr></thead>
        <tbody class="divide-y divide-gray-100">
        @foreach ($categorias as $c)
            <tr>
                <td class="px-3 py-2 text-sm text-gray-800">{{ $c->descricao }}</td>
                <td class="px-3 py-2 text-sm text-gray-800">{{ number_format($c->margem_lucro, 2, ',', '.') }}%</td>
                <td class="px-3 py-2 text-sm text-gray-800">
                    <form method="POST" action="{{ route('categorias.margem', $c) }}" class="flex gap-2 items-center">
                        @csrf @method('PATCH')
                        <input type="number" step="0.01" min="0" name="margem_lucro" value="{{ $c->margem_lucro }}" class="w-24 rounded border-gray-300 text-sm">
                        <button class="inline-flex items-center px-3 py-1.5 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-500">Aplicar</button>
                    </form>
                </td>
                <td class="px-3 py-2 text-sm text-right whitespace-nowrap">
                    <a href="{{ route('categorias.edit', $c) }}" class="text-indigo-600 hover:underline text-sm">Editar</a>
                    <form method="POST" action="{{ route('categorias.destroy', $c) }}" class="inline" onsubmit="return confirm('Excluir?')">@csrf @method('DELETE')<button class="text-red-600 hover:underline text-sm">Excluir</button></form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <div class="mt-4">{{ $categorias->links() }}</div>
</x-page>
