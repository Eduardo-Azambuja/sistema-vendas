<?php

namespace App\Http\Controllers;

use App\Models\FormaPagamento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FormaPagamentoController extends Controller
{
    public function index()
    {
        return view('formas-pagamento.index', [
            'itens' => FormaPagamento::with('itens')->orderBy('descricao')->paginate(10),
        ]);
    }

    public function create() { return view('formas-pagamento.form'); }

    public function store(Request $request)
    {
        [$dados, $itens] = $this->validar($request);
        DB::transaction(function () use ($dados, $itens) {
            FormaPagamento::create($dados)->itens()->createMany($itens);
        });
        return redirect()->route('formas-pagamento.index')->with('success', 'Forma de pagamento criada.');
    }

    public function edit(FormaPagamento $formaPagamento)
    {
        return view('formas-pagamento.form', ['item' => $formaPagamento->load('itens')]);
    }

    public function update(Request $request, FormaPagamento $formaPagamento)
    {
        [$dados, $itens] = $this->validar($request);
        DB::transaction(function () use ($formaPagamento, $dados, $itens) {
            $formaPagamento->update($dados);
            $formaPagamento->itens()->delete();
            $formaPagamento->itens()->createMany($itens);
        });
        return redirect()->route('formas-pagamento.index')->with('success', 'Forma de pagamento atualizada.');
    }

    public function destroy(FormaPagamento $formaPagamento)
    {
        if (DB::table('compras')->where('forma_pagamento_id', $formaPagamento->id)->exists()
            || DB::table('vendas')->where('forma_pagamento_id', $formaPagamento->id)->exists()) {
            return back()->with('error', 'Forma de pagamento já utilizada; não é possível excluir.');
        }
        $formaPagamento->delete();
        return back()->with('success', 'Forma de pagamento excluída.');
    }

    private function validar(Request $request): array
    {
        $request->validate([
            'descricao' => 'required|string|max:255',
            'itens' => 'required|array|min:1|max:24',
            'itens.*.porcentagem' => 'required|numeric|gt:0|max:100',
            'itens.*.dia' => 'required|integer|min:0|max:3650',
        ]);

        $itens = array_values($request->input('itens'));
        $soma = array_sum(array_column($itens, 'porcentagem'));
        if (abs($soma - 100) > 0.001) {
            throw ValidationException::withMessages(['itens' => "As porcentagens somam {$soma}%; devem somar 100%."]);
        }

        return [
            ['descricao' => $request->descricao, 'numero_parcelas' => count($itens)],
            $itens,
        ];
    }
}
