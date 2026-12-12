<?php

namespace App\Http\Controllers;

use App\Models\ContaPagar;

class ContaPagarController extends Controller
{
    public function index()
    {
        return view('contas-pagar.index', [
            'contas' => ContaPagar::with('fornecedor')->orderBy('data_vencimento')->paginate(10),
        ]);
    }

    // Baixa da conta
    public function baixar(ContaPagar $contaPagar)
    {
        $contaPagar->update(['data_pagamento' => today()->toDateString(), 'situacao' => 'paga']);
        return back()->with('success', 'Conta a pagar baixada.');
    }
}
