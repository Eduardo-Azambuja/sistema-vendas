<x-page title="Formas de pagamento">
    <div class="mb-4"><a href="{{ route('formas-pagamento.create') }}" class="inline-flex items-center px-3 py-1.5 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-500">Nova forma de pagamento</a></div>
    <table class="min-w-full divide-y divide-gray-200">
        <thead><tr><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Descrição</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Parcelas</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Detalhe (% / dias)</th><th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500"></th></tr></thead>
        <tbody class="divide-y divide-gray-100">
        @foreach ($itens as $f)
            <tr>
                <td class="px-3 py-2 text-sm text-gray-800">{{ $f->descricao }}</td><td class="px-3 py-2 text-sm text-gray-800">{{ $f->numero_parcelas }}</td>
                <td class="px-3 py-2 text-sm text-gray-800">{{ $f->itens->map(fn ($i) => rtrim(rtrim($i->porcentagem, '0'), '.').'% em '.$i->dia.'d')->join(' · ') }}</td>
                <td class="px-3 py-2 text-sm text-right whitespace-nowrap">
                    <a href="{{ route('formas-pagamento.edit', $f) }}" class="text-indigo-600 hover:underline">Editar</a>
                    <form method="POST" action="{{ route('formas-pagamento.destroy', $f) }}" class="inline" onsubmit="return confirm('Excluir?')">@csrf @method('DELETE')<button class="text-red-600 hover:underline text-sm">Excluir</button></form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <div class="mt-4">{{ $itens->links() }}</div>
</x-page>
