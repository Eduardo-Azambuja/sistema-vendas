<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClienteController extends Controller
{
    private function regras(?Cliente $ignorar = null): array
    {
        return [
            'nome' => 'required|string|max:255',
            'documento' => ['required', 'string', 'max:20', Rule::unique('clientes', 'documento')->ignore($ignorar)],
            'email' => 'required|email|max:255',
            'endereco' => 'required|string|max:255',
            'telefone' => 'required|string|max:20',
        ];
    }

    public function index()
    {
        return view('clientes.index', ['itens' => Cliente::orderBy('nome')->paginate(10)]);
    }

    public function create() { return view('clientes.form'); }

    public function store(Request $request)
    {
        Cliente::create($request->validate($this->regras()));
        return redirect()->route('clientes.index')->with('success', 'Cliente cadastrado(a).');
    }

    public function edit(Cliente $cliente) { return view('clientes.form', ['item' => $cliente]); }

    public function update(Request $request, Cliente $cliente)
    {
        $cliente->update($request->validate($this->regras($cliente)));
        return redirect()->route('clientes.index')->with('success', 'Cliente atualizado(a).');
    }

    public function destroy(Cliente $cliente)
    {
        try {
            $cliente->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->with('error', 'Registro já utilizado em movimentações; não é possível excluir.');
        }
        return back()->with('success', 'Cliente excluído(a).');
    }
}
