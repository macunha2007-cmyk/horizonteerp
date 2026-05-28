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
        });

        static::updating(function (ServiceOrder $serviceOrder) {
            if (Auth::check()) {
                $serviceOrder->updated_by = Auth::id();
            }
        });

        static::updated(function (ServiceOrder $serviceOrder) {
            if ($serviceOrder->wasChanged('status') && $serviceOrder->status === 'finalizada') {
                foreach ($serviceOrder->items as $item) {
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
            }
        });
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
        $this->update([
            'total_amount' => $this->items()->sum('total_price'),
        ]);
    }
}