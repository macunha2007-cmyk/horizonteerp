<?php

namespace App\Models;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Sale extends Model
{
    use SoftDeletes;
    use BelongsToCompany;

    protected $fillable = [
        'company_id',
        'customer_id',
        'number',
        'total_amount',
        'discount_amount',
        'paid_amount',
        'change_amount',
        'status',
        'payment_method',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'change_amount' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Criando venda
        |--------------------------------------------------------------------------
        */

        static::creating(function (Sale $sale) {

            if (Auth::check()) {

                $sale->company_id = Auth::user()->company_id;

                $sale->created_by = Auth::id();
            }

            $lastSale = Sale::latest('id')->first();

            $nextNumber = $lastSale
                ? ((int) $lastSale->id + 1)
                : 1;

            $sale->number = 'PDV-' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
        });

        /*
        |--------------------------------------------------------------------------
        | Atualizando venda
        |--------------------------------------------------------------------------
        */

        static::updating(function (Sale $sale) {

            if (Auth::check()) {

                $sale->updated_by = Auth::id();
            }
        });

        /*
        |--------------------------------------------------------------------------
        | Recalcula totais
        |--------------------------------------------------------------------------
        */

        static::saved(function (Sale $sale) {

            $total = $sale->items()->sum('total_price');

            $desconto = (float) ($sale->discount_amount ?? 0);

            $valorPago = (float) ($sale->paid_amount ?? 0);

            $totalFinal = max($total - $desconto, 0);

            $troco = max($valorPago - $totalFinal, 0);

            if (
                (float) $sale->total_amount !== (float) $totalFinal
                || (float) $sale->change_amount !== (float) $troco
            ) {

                $sale->updateQuietly([
                    'total_amount' => $totalFinal,
                    'change_amount' => $troco,
                ]);
            }
        });

        /*
        |--------------------------------------------------------------------------
        | Finalização da venda
        |--------------------------------------------------------------------------
        */

        static::updated(function (Sale $sale) {

            /*
            |--------------------------------------------------------------------------
            | Apenas quando finalizar
            |--------------------------------------------------------------------------
            */

            if (
                $sale->wasChanged('status')
                && $sale->status === 'finalizada'
            ) {

                /*
                |--------------------------------------------------------------------------
                | Baixa estoque
                |--------------------------------------------------------------------------
                */

                foreach ($sale->items as $item) {

                    if (! $item->product) {
                        continue;
                    }

                    if ($item->product->type === 'servico') {
                        continue;
                    }

                    $item->product->decrement(
                        'stock_quantity',
                        $item->quantity
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | Conta a receber
                |--------------------------------------------------------------------------
                */

                AccountReceivable::firstOrCreate(

                    [
                        'sale_id' => $sale->id,
                    ],

                    [
                        'company_id' => $sale->company_id,
                        'customer_id' => $sale->customer_id,

                        'description' => 'Venda ' . $sale->number,

                        'amount' => $sale->total_amount,

                        'due_date' => now(),

                        'payment_date' => now(),

                        'status' => 'recebido',

                        'payment_method' => $sale->payment_method,

                        'notes' => 'Gerado automaticamente pelo PDV',
                    ]
                );

                /*
                |--------------------------------------------------------------------------
                | Fluxo de caixa
                |--------------------------------------------------------------------------
                */

                CashFlow::create([

                    'company_id' => $sale->company_id,

                    'type' => 'entrada',

                    'category' => 'Vendas',

                    'description' => 'Venda ' . $sale->number,

                    'amount' => $sale->total_amount,

                    'movement_date' => now(),

                    'payment_method' => $sale->payment_method,

                    'notes' => 'Lançamento automático do PDV',

                    'created_by' => Auth::id(),
                ]);
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Relacionamentos
    |--------------------------------------------------------------------------
    */

    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Recalcula total
    |--------------------------------------------------------------------------
    */

    public function recalculateTotal(): void
    {
        $total = $this->items()->sum('total_price');

        $desconto = (float) ($this->discount_amount ?? 0);

        $valorPago = (float) ($this->paid_amount ?? 0);

        $totalFinal = max($total - $desconto, 0);

        $troco = max($valorPago - $totalFinal, 0);

        $this->updateQuietly([
            'total_amount' => $totalFinal,
            'change_amount' => $troco,
        ]);
    }
}