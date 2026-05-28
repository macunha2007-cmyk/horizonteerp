<?php

namespace App\Models;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class CashFlow extends Model
{
    use SoftDeletes;
    use BelongsToCompany;

    protected $fillable = [
        'company_id',
        'type',
        'description',
        'amount',
        'movement_date',
        'category',
        'payment_method',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'movement_date' => 'date',
    ];

    protected static function booted(): void
    {
        static::creating(function ($cashFlow) {
            if (Auth::check()) {
                $cashFlow->company_id = Auth::user()->company_id;
                $cashFlow->created_by = Auth::id();
            }
        });

        static::updating(function ($cashFlow) {
            if (Auth::check()) {
                $cashFlow->updated_by = Auth::id();
            }
        });
    }
}