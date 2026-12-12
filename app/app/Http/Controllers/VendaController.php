<?php

namespace App\Http\Controllers;

use App\Mail\VendaRealizada;
use App\Models\Cliente;
use App\Models\FormaPagamento;
use App\Models\Produto;
use App\Models\Venda;
use App\Support\Parcelamento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class VendaController extends Controller
{
    public function index()
    {
        return view('vendas.index', [
            'vendas' => Venda::with('cliente', 'formaPagamento')->latest('data')->latest('id')->paginate(10),
        ]);
    }

    public function create()
    {
        return view('vendas.create', [
            'clientes' => Cliente::orderBy('nome')->get(),
            'formas' => FormaPagamento::orderBy('descricao')->get(),
            'produtos' => Produto::where('quantidade_estoque', '>', 0)->orderBy('descricao')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'documento' => 'required|string|max:50',
            'cliente_id' => 'required|exists:clientes,id',
            'forma_pagamento_id' => 'required|exists:formas_pagamento,id',
            'data' => 'required|date',
            'itens' => 'required|array|min:1',
            'itens.*.produto_id' => 'required|exists:produtos,id',
            'itens.*.quantidade' => 'required|integer|min:1',
        ]);

        $venda = DB::transaction(function () use ($request) {
            $forma = FormaPagamento::with('itens')->findOrFail($request->forma_pagamento_id);

            $venda = Venda::create([
                'documento' => $request->documento,
                'cliente_id' => $request->cliente_id,
                'forma_pagamento_id' => $forma->id,
                'data' => $request->data,
                'valor' => 0,
            ]);

            $total = 0;
            foreach ($request->itens as $item) {
                $produto = Produto::findOrFail($item['produto_id']); // sempre relê: trata produto repetido
                $qtd = (int) $item['quantidade'];

                if ($produto->quantidade_estoque < $qtd) {
                    // lançar exceção dentro da transaction desfaz tudo (rollback)
                    throw ValidationException::withMessages([
                        'itens' => "Estoque insuficiente para \"{$produto->descricao}\" (disponível: {$produto->quantidade_estoque}).",
                    ]);
                }

                $unit = (float) $produto->valor_venda; // preço vem do banco, nunca do formulário
                $vt = round($qtd * $unit, 2);

                $venda->itens()->create([
                    'produto_id' => $produto->id,
                    'quantidade' => $qtd,
                    'valor_unitario' => $unit,
                    'valor_total' => $vt,
                ]);

                $produto->quantidade_estoque -= $qtd;
                $produto->save();

                $total += $vt;
            }

            $venda->update(['valor' => $total]);

            foreach (Parcelamento::gerar($forma, $total, $venda->data) as $n => $p) {
                $venda->contasReceber()->create([
                    'documento' => $venda->documento . '-' . ($n + 1) . '/' . $forma->itens->count(),
                    'cliente_id' => $venda->cliente_id,
                    'data_vencimento' => $p['vencimento'],
                    'valor' => $p['valor'],
                ]);
            }

            return $venda;
        });

        // E-mail para o cliente (fora da transaction: se falhar, a venda continua salva)
        $msg = 'Venda registrada.';
        try {
            $venda->load('cliente', 'formaPagamento', 'itens.produto', 'contasReceber');
            Mail::to($venda->cliente->email)->send(new VendaRealizada($venda));
            $msg .= ' E-mail enviado ao cliente.';
        } catch (\Throwable $e) {
            report($e);
            $msg .= ' Atenção: não foi possível enviar o e-mail (' . $e->getMessage() . ').';
        }

        return redirect()->route('vendas.show', $venda)->with('success', $msg);
    }

    public function show(Venda $venda)
    {
        return view('vendas.show', ['venda' => $venda->load('cliente', 'formaPagamento', 'itens.produto', 'contasReceber')]);
    }
}
