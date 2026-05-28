<?php

namespace App\Models;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class AccountReceivable extends Model
{
    use SoftDeletes;
    use BelongsToCompany;

    protected $fillable = [
        'company_id',
        'customer_id',
        'sale_id',
        'description',
        'amount',
        'due_date',
        'payment_date',
        'status',
        'payment_method',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'due_date' => 'date',
        'payment_date' => 'date',
    ];

    /*
    |--------------------------------------------------------------------------
    | Eventos automáticos SaaS
    |--------------------------------------------------------------------------
    */

    protected static function booted(): void
    {
        static::creating(function ($accountReceivable) {

            if (Auth::check()) {

                $accountReceivable->company_id = Auth::user()->company_id;

                $accountReceivable->created_by = Auth::id();
            }
        });

        static::updating(function ($accountReceivable) {

            if (Auth::check()) {

                $accountReceivable->updated_by = Auth::id();
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Relacionamentos
    |--------------------------------------------------------------------------
    */

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }
}