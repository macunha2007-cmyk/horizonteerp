<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">

<style>

body{
    font-family: DejaVu Sans, sans-serif;
    font-size:12px;
    margin:20px;
}

.company{
    text-align:center;
}

.company-name{
    font-size:22px;
    font-weight:bold;
}

hr{
    margin:10px 0;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#f2f2f2;
}

th,td{
    border:1px solid #ccc;
    padding:6px;
}

.right{
    text-align:right;
}

.center{
    text-align:center;
}

.total-box{
    margin-top:15px;
    padding:10px;
    border:1px solid #ccc;
}

.total{
    font-size:18px;
    font-weight:bold;
}

.footer{
    margin-top:20px;
    text-align:center;
    font-size:11px;
}

</style>

</head>
<body>

<div class="company-name">
    {{ $sale->company?->trade_name ?? $sale->company?->name ?? 'HorizonteERP' }}
</div>

@if($sale->company?->document)
    <div>CNPJ/CPF: {{ $sale->company->document }}</div>
@endif

@if($sale->company?->phone)
    <div>Telefone: {{ $sale->company->phone }}</div>
@endif

@if($sale->company?->address)
    <div>
        {{ $sale->company->address }},
        {{ $sale->company->number }}
        - {{ $sale->company->district }}
    </div>

    <div>
        {{ $sale->company->city }} / {{ $sale->company->state }}
    </div>
@endif

<br>

<div>
    Comprovante de Venda
</div>

<hr>

<table>
<tr>
    <td><strong>Venda:</strong> {{ $sale->number }}</td>
    <td><strong>Data:</strong> {{ $sale->created_at->format('d/m/Y H:i') }}</td>
</tr>

<tr>
    <td colspan="2">
        <strong>Cliente:</strong>
        {{ $sale->customer?->name ?? 'Consumidor Final' }}
    </td>
</tr>

<tr>
    <td colspan="2">
        <strong>Pagamento:</strong>

        @switch($sale->payment_method)
            @case('pix') PIX @break
            @case('dinheiro') Dinheiro @break
            @case('cartao') Cartão @break
            @case('boleto') Boleto @break
            @default {{ $sale->payment_method }}
        @endswitch
    </td>
</tr>
</table>

<br>

<table>

<thead>
<tr>
    <th>Produto</th>
    <th width="60">Qtd</th>
    <th width="90">Preço</th>
    <th width="90">Total</th>
</tr>
</thead>

<tbody>

@foreach($sale->items as $item)

<tr>
    <td>{{ $item->description }}</td>

    <td class="center">
        {{ $item->quantity }}
    </td>

    <td class="right">
        R$ {{ number_format($item->unit_price,2,',','.') }}
    </td>

    <td class="right">
        R$ {{ number_format($item->total_price,2,',','.') }}
    </td>
</tr>

@endforeach

</tbody>

</table>

<div class="total-box">

@if($sale->discount_amount > 0)

<div>
    Desconto:
    R$ {{ number_format($sale->discount_amount,2,',','.') }}
</div>

@endif

<div class="total">
    Total:
    R$ {{ number_format($sale->total_amount,2,',','.') }}
</div>

@if($sale->paid_amount > 0)

<div>
    Valor Pago:
    R$ {{ number_format($sale->paid_amount,2,',','.') }}
</div>

@endif

@if($sale->change_amount > 0)

<div>
    Troco:
    R$ {{ number_format($sale->change_amount,2,',','.') }}
</div>

@endif

</div>

<div class="footer">

    Obrigado pela preferência!

    <br><br>

    Emitido em {{ now()->format('d/m/Y H:i:s') }}

</div>

</body>
</html>