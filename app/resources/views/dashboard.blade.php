<x-page title="Sistema de Compras e Vendas">
    @php
        $grupos = [
            'Cadastros' => [
                ['Categorias', 'categorias.index'], ['Produtos', 'produtos.index'], ['Fornecedores', 'fornecedores.index'],
                ['Clientes', 'clientes.index'], ['Formas de pagamento', 'formas-pagamento.index'],
            ],
            'Movimentação' => [
                ['Compras', 'compras.index'], ['Vendas', 'vendas.index'],
                ['Contas a pagar', 'contas-pagar.index'], ['Contas a receber', 'contas-receber.index'],
            ],
            'Relatórios' => [['Contas a receber por período', 'relatorios.contas-receber']],
        ];
    @endphp
    @foreach ($grupos as $titulo => $links)
        <h3 class="font-semibold text-gray-700 mt-4 mb-2">{{ $titulo }}</h3>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            @foreach ($links as [$rotulo, $rota])
                <a href="{{ route($rota) }}" class="block rounded border border-gray-200 px-4 py-3 hover:bg-gray-50 text-indigo-700 font-medium">{{ $rotulo }}</a>
            @endforeach
        </div>
    @endforeach
</x-page>
