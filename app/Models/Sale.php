<?php

namespace App\Models;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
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
        static::creating(function (Sale $sale) {
            if (Auth::check()) {
                $sale->company_id = Auth::user()->company_id;
                $sale->created_by = Auth::id();
            }

            $lastSale = Sale::latest('id')->first();
            $nextNumber = $lastSale ? ((int) $lastSale->id + 1) : 1;

            $sale->number = 'PDV-' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
        });

        static::updating(function (Sale $sale) {
            if (Auth::check()) {
                $sale->updated_by = Auth::id();
            }
        });

        static::saved(function (Sale $sale) {
            $sale->recalculateTotal();

            if ($sale->status === 'finalizada' && $sale->items()->count() > 0) {
                $sale->processFinalizedSale();
            }
        });
    }

    public function processFinalizedSale(): void
    {
        if (AccountReceivable::where('sale_id', $this->id)->exists()) {
            return;
        }

        $this->recalculateTotal();

        foreach ($this->items as $item) {
            if (! $item->product) {
                continue;
            }

            if ($item->product->type === 'servico') {
                continue;
            }

            $item->product->decrement('stock_quantity', $item->quantity);
        }

        $receitaVendas = ChartOfAccount::query()
            ->where('company_id', $this->company_id)
            ->where('type', 'receita')
            ->where('name', 'Receita de Vendas')
            ->first();

        AccountReceivable::create([
            'sale_id' => $this->id,
            'company_id' => $this->company_id,
            'chart_of_account_id' => $receitaVendas?->id,
            'customer_id' => $this->customer_id,
            'description' => 'Venda ' . $this->number,
            'amount' => $this->total_amount,
            'due_date' => now(),
            'payment_date' => now(),
            'status' => 'pago',
            'payment_method' => $this->payment_method,
            'notes' => 'Gerado automaticamente pelo PDV',
        ]);

        CashFlow::create([
            'company_id' => $this->company_id,
            'type' => 'entrada',
            'category' => 'Vendas',
            'description' => 'Venda ' . $this->number,
            'amount' => $this->total_amount,
            'movement_date' => now(),
            'payment_method' => $this->payment_method,
            'notes' => 'Lançamento automático do PDV',
            'created_by' => Auth::id(),
        ]);

        $cashRegister = CashRegister::query()
            ->where('company_id', $this->company_id)
            ->where('status', 'aberto')
            ->latest()
            ->first();

        if ($cashRegister) {
            $cashRegister->sales_amount =
                (float) $cashRegister->sales_amount + (float) $this->total_amount;

            $cashRegister->save();
        }
    }

    public function recalculateTotal(): void
    {
        $total = $this->items()->sum('total_price');
        $desconto = (float) ($this->discount_amount ?? 0);
        $valorPago = (float) ($this->paid_amount ?? 0);

        $totalFinal = max($total - $desconto, 0);
        $troco = max($valorPago - $totalFinal, 0);

        if (
            (float) $this->total_amount !== (float) $totalFinal
            || (float) $this->change_amount !== (float) $troco
        ) {
            $this->updateQuietly([
                'total_amount' => $totalFinal,
                'change_amount' => $troco,
            ]);
        }
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }
}