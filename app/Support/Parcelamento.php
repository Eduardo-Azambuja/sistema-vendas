<?php

namespace App\Support;

use App\Models\FormaPagamento;
use Carbon\Carbon;

class Parcelamento
{
    /**
     * Divide o total conforme os itens da forma de pagamento (porcentagem + dia).
     * A última parcela leva o resto, para a soma fechar exatamente no total.
     */
    public static function gerar(FormaPagamento $forma, float $total, $data): array
    {
        $data = Carbon::parse($data)->startOfDay();
        $itens = $forma->itens;
        $n = $itens->count();
        $acumulado = 0;
        $parcelas = [];

        foreach ($itens as $i => $item) {
            $valor = ($i === $n - 1)
                ? round($total - $acumulado, 2)
                : round($total * $item->porcentagem / 100, 2);
            $acumulado += $valor;
            $parcelas[] = [
                'valor' => $valor,
                'vencimento' => $data->copy()->addDays($item->dia)->toDateString(),
            ];
        }

        return $parcelas;
    }
}
