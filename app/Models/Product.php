<?php

namespace App\Models;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class Product extends Model
{
    use SoftDeletes;
    use BelongsToCompany;

    protected $fillable = [
        'company_id',
        'category_id',
        'name',
        'sku',
        'barcode',
        'description',
        'type',
        'cost_price',
        'sale_price',
        'stock_quantity',
        'minimum_stock',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'cost_price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'stock_quantity' => 'decimal:3',
        'minimum_stock' => 'decimal:3',
        'is_active' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Eventos automáticos SaaS
    |--------------------------------------------------------------------------
    */

    protected static function booted(): void
    {
        static::creating(function ($product) {

            if (Auth::check()) {

                $product->company_id = Auth::user()->company_id;

                $product->created_by = Auth::id();
            }
        });

        static::updating(function ($product) {

            if (Auth::check()) {

                $product->updated_by = Auth::id();
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Relacionamentos
    |--------------------------------------------------------------------------
    */

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}