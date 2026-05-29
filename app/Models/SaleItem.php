<?php

namespace App\Models;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class SaleItem extends Model
{
    use SoftDeletes;
    use BelongsToCompany;

    protected $fillable = [
        'company_id',
        'sale_id',
        'product_id',
        'description',
        'quantity',
        'unit_price',
        'total_price',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::saving(function (SaleItem $item) {
            $item->total_price = (float) $item->quantity * (float) $item->unit_price;
        });

        static::saved(function (SaleItem $item) {
            if ($item->sale) {
                $item->sale->recalculateTotal();

                if ($item->sale->status === 'finalizada') {
                    $item->sale->processFinalizedSale();
                }
            }
        });

        static::deleted(function (SaleItem $item) {
            if ($item->sale) {
                $item->sale->recalculateTotal();
            }
        });
    }

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}