<?php

namespace App\Models;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class ServiceOrder extends Model
{
    use SoftDeletes;
    use BelongsToCompany;

    protected $fillable = [
        'company_id',
        'customer_id',
        'number',
        'title',
        'description',
        'status',
        'opened_at',
        'closed_at',
        'total_amount',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'opened_at' => 'date',
        'closed_at' => 'date',
        'total_amount' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::creating(function (ServiceOrder $serviceOrder) {
            if (Auth::check()) {
                $serviceOrder->company_id = Auth::user()->company_id;
                $serviceOrder->created_by = Auth::id();
            }

            if (empty($serviceOrder->opened_at)) {
                $serviceOrder->opened_at = now();
            }
        });

        static::updating(function (ServiceOrder $serviceOrder) {
            if (Auth::check()) {
                $serviceOrder->updated_by = Auth::id();
            }
        });

        static::updated(function (ServiceOrder $serviceOrder) {
            if (
                $serviceOrder->wasChanged('status')
                && $serviceOrder->status === 'finalizada'
            ) {
                $serviceOrder->processFinalizedOrder();
            }
        });
    }

    public function processFinalizedOrder(): void
    {
        if (
            AccountReceivable::query()
                ->where('description', 'OS-' . $this->number)
                ->where('customer_id', $this->customer_id)
                ->exists()
        ) {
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

            $item->product->decrement(
                'stock_quantity',
                $item->quantity
            );
        }

        $receitaServicos = ChartOfAccount::query()
            ->where('company_id', $this->company_id)
            ->where('type', 'receita')
            ->where('name', 'Receita de Serviços')
            ->first();

        AccountReceivable::create([
            'company_id' => $this->company_id,
            'chart_of_account_id' => $receitaServicos?->id,
            'customer_id' => $this->customer_id,
            'description' => 'OS-' . $this->number,
            'amount' => $this->total_amount,
            'due_date' => now(),
            'payment_date' => now(),
            'status' => 'pago',
            'payment_method' => 'dinheiro',
            'notes' => 'Gerado automaticamente pela Ordem de Serviço',
        ]);

        CashFlow::create([
            'company_id' => $this->company_id,
            'type' => 'entrada',
            'description' => 'OS-' . $this->number,
            'amount' => $this->total_amount,
            'movement_date' => now(),
            'category' => 'ordem_servico',
            'payment_method' => 'dinheiro',
            'notes' => 'Lançamento automático da Ordem de Serviço',
            'created_by' => Auth::id(),
        ]);

        $cashRegister = CashRegister::query()
            ->where('company_id', $this->company_id)
            ->where('status', 'aberto')
            ->latest()
            ->first();

        if ($cashRegister) {
            $cashRegister->sales_amount =
                (float) $cashRegister->sales_amount
                + (float) $this->total_amount;

            $cashRegister->save();
        }

        if (empty($this->closed_at)) {
            $this->updateQuietly([
                'closed_at' => now(),
            ]);
        }
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(ServiceOrderItem::class);
    }

    public function recalculateTotal(): void
    {
        $total = $this->items()->sum('total_price');

        if ((float) $this->total_amount !== (float) $total) {
            $this->updateQuietly([
                'total_amount' => $total,
            ]);
        }
    }
}