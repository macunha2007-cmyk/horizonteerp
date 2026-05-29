<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">

    <style>

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        .center {
            text-align: center;
        }

        .title {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table th,
        table td {
            border: 1px solid #ddd;
            padding: 5px;
        }

        .total {
            font-size: 16px;
            font-weight: bold;
            margin-top: 15px;
        }

    </style>
</head>
<body>

<div class="center">

    <div class="title">
        HorizonteERP
    </div>

    <h3>Comprovante de Venda</h3>

</div>

<hr>

<p>
    <strong>Venda:</strong>
    {{ $sale->number }}
</p>

<p>
    <strong>Cliente:</strong>
    {{ $sale->customer?->name }}
</p>

<p>
    <strong>Data:</strong>
    {{ $sale->created_at->format('d/m/Y H:i') }}
</p>

<p>
    <strong>Pagamento:</strong>
    {{ strtoupper($sale->payment_method) }}
</p>

<table>

    <thead>
        <tr>
            <th>Produto</th>
            <th>Qtd</th>
            <th>Preço</th>
            <th>Total</th>
        </tr>
    </thead>

    <tbody>

    @foreach($sale->items as $item)

        <tr>

            <td>{{ $item->description }}</td>

            <td>{{ $item->quantity }}</td>

            <td>
                R$ {{ number_format($item->unit_price, 2, ',', '.') }}
            </td>

            <td>
                R$ {{ number_format($item->total_price, 2, ',', '.') }}
            </td>

        </tr>

    @endforeach

    </tbody>

</table>

<div class="total">

    Total:
    R$ {{ number_format($sale->total_amount, 2, ',', '.') }}

</div>

@if($sale->paid_amount)

<p>
    <strong>Valor Pago:</strong>
    R$ {{ number_format($sale->paid_amount, 2, ',', '.') }}
</p>

@endif

@if($sale->change_amount)

<p>
    <strong>Troco:</strong>
    R$ {{ number_format($sale->change_amount, 2, ',', '.') }}
</p>

@endif

<hr>

<div class="center">
    Obrigado pela preferência!
</div>

</body>
</html>