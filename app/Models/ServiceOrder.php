<?php

namespace App\Models;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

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
        static::updated(function (ServiceOrder $serviceOrder) {

            /*
            |--------------------------------------------------------------------------
            | Baixa automática de estoque
            |--------------------------------------------------------------------------
            */

            if ($serviceOrder->wasChanged('status') && $serviceOrder->status === 'finalizada') {

                foreach ($serviceOrder->items as $item) {

                    if (! $item->product) {
                        continue;
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Ignora serviços
                    |--------------------------------------------------------------------------
                    */

                    if ($item->product->type === 'servico') {
                        continue;
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Baixa estoque
                    |--------------------------------------------------------------------------
                    */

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