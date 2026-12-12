<?php

namespace App\Http\Controllers;

use App\Models\ContaReceber;

class ContaReceberController extends Controller
{
    public function index()
    {
        return view('contas-receber.index', [
            'contas' => ContaReceber::with('cliente')->orderBy('data_vencimento')->paginate(10),
        ]);
    }

    // Baixa da conta
    public function baixar(ContaReceber $contaReceber)
    {
        $contaReceber->update(['data_pagamento' => today()->toDateString()]);
        return back()->with('success', 'Conta a receber baixada.');
    }
}
