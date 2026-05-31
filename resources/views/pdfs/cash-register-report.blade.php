<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">

    <style>
        body{
            font-family: Arial, sans-serif;
            font-size:12px;
            color:#333;
        }

        .title{
            text-align:center;
            font-size:20px;
            font-weight:bold;
            margin-bottom:20px;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:10px;
        }

        td{
            border:1px solid #ddd;
            padding:8px;
        }

        .total{
            font-size:16px;
            font-weight:bold;
        }
    </style>
</head>
<body>

<div class="title">
    FECHAMENTO DE CAIXA
</div>

<table>
    <tr>
        <td><strong>Operador</strong></td>
        <td>{{ $cashRegister->user?->name }}</td>
    </tr>

    <tr>
        <td><strong>Abertura</strong></td>
        <td>{{ optional($cashRegister->opened_at)->format('d/m/Y H:i') }}</td>
    </tr>

    <tr>
        <td><strong>Fechamento</strong></td>
        <td>{{ optional($cashRegister->closed_at)->format('d/m/Y H:i') }}</td>
    </tr>
</table>

<br>

<table>
    <tr>
        <td>Saldo Inicial</td>
        <td>R$ {{ number_format($cashRegister->opening_amount,2,',','.') }}</td>
    </tr>

    <tr>
        <td>Vendas</td>
        <td>R$ {{ number_format($cashRegister->sales_amount,2,',','.') }}</td>
    </tr>

    <tr>
        <td>Suprimentos</td>
        <td>R$ {{ number_format($cashRegister->supply_amount,2,',','.') }}</td>
    </tr>

    <tr>
        <td>Sangrias</td>
        <td>R$ {{ number_format($cashRegister->withdraw_amount,2,',','.') }}</td>
    </tr>

    <tr class="total">
        <td>Valor Esperado</td>
        <td>R$ {{ number_format($cashRegister->expected_amount,2,',','.') }}</td>
    </tr>

    <tr class="total">
        <td>Valor Conferido</td>
        <td>R$ {{ number_format($cashRegister->counted_amount,2,',','.') }}</td>
    </tr>

    <tr class="total">
        <td>Diferença</td>
        <td>R$ {{ number_format($cashRegister->difference_amount,2,',','.') }}</td>
    </tr>
</table>

</body>
</html>