<x-page :title="isset($item) ? 'Editar fornecedor' : 'Novo(a) fornecedor'">
    <form method="POST" action="{{ isset($item) ? route('fornecedores.update', $item) : route('fornecedores.store') }}" class="space-y-4 max-w-xl">
        @csrf
        @isset($item) @method('PUT') @endisset
        <x-field name="nome" label="Nome" :value="$item->nome ?? null" />
        <x-field name="documento" label="Documento (CPF/CNPJ)" :value="$item->documento ?? null" />
        <x-field name="email" label="E-mail" type="email" :value="$item->email ?? null" />
        <x-field name="endereco" label="Endereço" :value="$item->endereco ?? null" />
        <x-field name="telefone" label="Telefone" :value="$item->telefone ?? null" />
        <x-primary-button>Salvar</x-primary-button>
        <a href="{{ route('fornecedores.index') }}" class="ml-2 text-sm text-gray-600">Cancelar</a>
    </form>
</x-page>
