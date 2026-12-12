<?php

namespace App\Http\Controllers;

use App\Models\Compra;
use App\Models\Fornecedor;
use App\Models\FormaPagamento;
use App\Models\Produto;
use App\Support\Parcelamento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CompraController extends Controller
{
    public function index()
    {
        return view('compras.index', [
            'compras' => Compra::with('fornecedor', 'formaPagamento')->latest('data')->latest('id')->paginate(10),
        ]);
    }

    public function create()
    {
        return view('compras.create', [
            'fornecedores' => Fornecedor::orderBy('nome')->get(),
            'formas' => FormaPagamento::orderBy('descricao')->get(),
            'produtos' => Produto::orderBy('descricao')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'documento' => 'required|string|max:50',
            'fornecedor_id' => 'required|exists:fornecedores,id',
            'forma_pagamento_id' => 'required|exists:formas_pagamento,id',
            'data' => 'required|date',
            'itens' => 'required|array|min:1',
            'itens.*.produto_id' => 'required|exists:produtos,id',
            'itens.*.quantidade' => 'required|integer|min:1',
            'itens.*.valor_unitario' => 'required|numeric|gt:0',
        ]);

        $compra = DB::transaction(function () use ($request) {
            $forma = FormaPagamento::with('itens')->findOrFail($request->forma_pagamento_id);

            $compra = Compra::create([
                'documento' => $request->documento,
                'fornecedor_id' => $request->fornecedor_id,
                'forma_pagamento_id' => $forma->id,
                'data' => $request->data,
                'valor' => 0,
            ]);

            $total = 0;
            foreach ($request->itens as $item) {
                $qtd = (int) $item['quantidade'];
                $unit = (float) $item['valor_unitario'];
                $vt = round($qtd * $unit, 2);

                $compra->itens()->create([
                    'produto_id' => $item['produto_id'],
                    'quantidade' => $qtd,
                    'valor_unitario' => $unit,
                    'valor_total' => $vt,
                ]);

                // Atualiza valor de compra + estoque; o save() recalcula o valor de venda.
                $produto = Produto::findOrFail($item['produto_id']);
                $produto->valor_compra = $unit;
                $produto->quantidade_estoque += $qtd;
                $produto->save();

                $total += $vt;
            }

            $compra->update(['valor' => $total]);

            // Gera as contas a pagar conforme o parcelamento
            foreach (Parcelamento::gerar($forma, $total, $compra->data) as $n => $p) {
                $compra->contasPagar()->create([
                    'documento' => $compra->documento . '-' . ($n + 1) . '/' . $forma->itens->count(),
                    'fornecedor_id' => $compra->fornecedor_id,
                    'data_vencimento' => $p['vencimento'],
                    'valor' => $p['valor'],
                    'situacao' => 'aberta',
                ]);
            }

            return $compra;
        });

        return redirect()->route('compras.show', $compra)->with('success', 'Compra registrada; estoque e contas a pagar atualizados.');
    }

    public function show(Compra $compra)
    {
        return view('compras.show', ['compra' => $compra->load('fornecedor', 'formaPagamento', 'itens.produto', 'contasPagar')]);
    }
}
