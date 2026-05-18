<?php

namespace App\Models;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    use BelongsToCompany;

    protected $fillable = [
        'company_id',
        'product_id',
        'type',
        'quantity',
        'unit_cost',
        'source',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'quantity' => 'decimal:3',
        'unit_cost' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::created(function (StockMovement $movement) {
            $movement->applyToProductStock();
        });
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function applyToProductStock(): void
    {
        $product = $this->product;

        if (! $product) {
            return;
        }

        if ($this->type === 'entrada') {
            $product->stock_quantity += $this->quantity;
        }

        if ($this->type === 'saida') {
            $product->stock_quantity -= $this->quantity;
        }

        if ($this->type === 'ajuste') {
            $product->stock_quantity = $this->quantity;
        }

        $product->save();
    }
}