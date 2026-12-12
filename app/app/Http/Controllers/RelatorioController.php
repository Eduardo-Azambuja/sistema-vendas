<?php

namespace App\Http\Controllers;

use App\Models\ContaReceber;
use Illuminate\Http\Request;

class RelatorioController extends Controller
{
    public function contasReceber(Request $request)
    {
        $dados = $request->validate([
            'data_inicio' => 'nullable|date',
            'data_fim' => 'nullable|date|after_or_equal:data_inicio',
        ]);

        $inicio = $dados['data_inicio'] ?? now()->startOfMonth()->toDateString();
        $fim = $dados['data_fim'] ?? now()->endOfMonth()->toDateString();
        $hoje = today()->toDateString();

        // Período filtrado pela DATA DA VENDA (como pede o PDF)
        $base = ContaReceber::whereHas('venda', fn ($q) => $q->whereDate('data', '>=', $inicio)->whereDate('data', '<=', $fim));

        $totais = [
            'vencidos' => (clone $base)->whereNull('data_pagamento')->whereDate('data_vencimento', '<', $hoje)->sum('valor'),
            'a_vencer' => (clone $base)->whereNull('data_pagamento')->whereDate('data_vencimento', '>=', $hoje)->sum('valor'),
            'pagos' => (clone $base)->whereNotNull('data_pagamento')->sum('valor'),
        ];

        $contas = (clone $base)->with('cliente', 'venda')->orderBy('data_vencimento')->paginate(10)->withQueryString();

        return view('relatorios.contas-receber', compact('contas', 'totais', 'inicio', 'fim'));
    }
}
