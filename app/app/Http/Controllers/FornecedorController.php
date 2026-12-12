<?php

namespace App\Http\Controllers;

use App\Models\Fornecedor;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FornecedorController extends Controller
{
    private function regras(?Fornecedor $ignorar = null): array
    {
        return [
            'nome' => 'required|string|max:255',
            'documento' => ['required', 'string', 'max:20', Rule::unique('fornecedores', 'documento')->ignore($ignorar)],
            'email' => 'required|email|max:255',
            'endereco' => 'required|string|max:255',
            'telefone' => 'required|string|max:20',
        ];
    }

    public function index()
    {
        return view('fornecedores.index', ['itens' => Fornecedor::orderBy('nome')->paginate(10)]);
    }

    public function create() { return view('fornecedores.form'); }

    public function store(Request $request)
    {
        Fornecedor::create($request->validate($this->regras()));
        return redirect()->route('fornecedores.index')->with('success', 'Fornecedor cadastrado(a).');
    }

    public function edit(Fornecedor $fornecedor) { return view('fornecedores.form', ['item' => $fornecedor]); }

    public function update(Request $request, Fornecedor $fornecedor)
    {
        $fornecedor->update($request->validate($this->regras($fornecedor)));
        return redirect()->route('fornecedores.index')->with('success', 'Fornecedor atualizado(a).');
    }

    public function destroy(Fornecedor $fornecedor)
    {
        try {
            $fornecedor->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->with('error', 'Registro já utilizado em movimentações; não é possível excluir.');
        }
        return back()->with('success', 'Fornecedor excluído(a).');
    }
}
