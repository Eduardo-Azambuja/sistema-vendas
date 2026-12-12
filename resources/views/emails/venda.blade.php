<!DOCTYPE html>
<html lang="pt-BR">
<body style="font-family: Arial, sans-serif; color: #222;">
    <h2>Olá, {{ $venda->cliente->nome }}!</h2>
    <p>Sua compra foi registrada. Seguem os dados:</p>
    <p><strong>Documento:</strong> {{ $venda->documento }}<br>
       <strong>Data:</strong> {{ $venda->data->format('d/m/Y') }}<br>
       <strong>Forma de pagamento:</strong> {{ $venda->formaPagamento->descricao }}</p>

    <table cellpadding="6" cellspacing="0" border="1" style="border-collapse: collapse;">
        <tr><th>Produto</th><th>Qtd</th><th>Valor unit.</th><th>Total</th></tr>
        @foreach ($venda->itens as $i)
            <tr>
                <td>{{ $i->produto->descricao }}</td><td>{{ $i->quantidade }}</td>
                <td>R$ {{ number_format($i->valor_unitario, 2, ',', '.') }}</td>
                <td>R$ {{ number_format($i->valor_total, 2, ',', '.') }}</td>
            </tr>
        @endforeach
        <tr><td colspan="3" align="right"><strong>Total</strong></td><td><strong>R$ {{ number_format($venda->valor, 2, ',', '.') }}</strong></td></tr>
    </table>

    <h3>Parcelas</h3>
    <ul>
        @foreach ($venda->contasReceber as $c)
            <li>{{ $c->documento }} — vence em {{ $c->data_vencimento->format('d/m/Y') }} — R$ {{ number_format($c->valor, 2, ',', '.') }}</li>
        @endforeach
    </ul>
    <p>Obrigado pela preferência!</p>
</body>
</html>
