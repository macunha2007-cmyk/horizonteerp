<?php

namespace App\Models;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class AccountPayable extends Model
{
    use SoftDeletes;
    use BelongsToCompany;

    protected $fillable = [
        'company_id',
        'chart_of_account_id',
        'supplier_name',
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

    protected static function booted(): void
    {
        static::creating(function ($accountPayable) {
            if (Auth::check()) {
                $accountPayable->company_id = Auth::user()->company_id;
                $accountPayable->created_by = Auth::id();
            }
        });

        static::updating(function ($accountPayable) {
            if (Auth::check()) {
                $accountPayable->updated_by = Auth::id();
            }
        });
    }

    public function chartOfAccount(): BelongsTo
    {
        return $this->belongsTo(ChartOfAccount::class);
    }
}