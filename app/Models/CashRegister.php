<?php

namespace App\Models;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class CashRegister extends Model
{
    use SoftDeletes;
    use BelongsToCompany;

    protected $fillable = [
        'company_id',
        'user_id',
        'opened_at',
        'closed_at',
        'opening_amount',
        'sales_amount',
        'withdraw_amount',
        'supply_amount',
        'expected_amount',
        'counted_amount',
        'difference_amount',
        'status',
        'notes',
    ];

    protected $casts = [
        'opened_at' => 'datetime',
        'closed_at' => 'datetime',

        'opening_amount' => 'decimal:2',
        'sales_amount' => 'decimal:2',
        'withdraw_amount' => 'decimal:2',
        'supply_amount' => 'decimal:2',
        'expected_amount' => 'decimal:2',
        'counted_amount' => 'decimal:2',
        'difference_amount' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::saving(function (CashRegister $cashRegister) {

            $cashRegister->expected_amount =
                (float) $cashRegister->opening_amount
                + (float) $cashRegister->sales_amount
                + (float) $cashRegister->supply_amount
                - (float) $cashRegister->withdraw_amount;

            $cashRegister->difference_amount =
                (float) $cashRegister->counted_amount
                - (float) $cashRegister->expected_amount;

            if (
                $cashRegister->status === 'fechado'
                && empty($cashRegister->closed_at)
            ) {
                $cashRegister->closed_at = now();
            }
        });
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function closeCash(
        float $countedAmount
    ): void {

        $this->counted_amount = $countedAmount;

        $this->status = 'fechado';

        $this->save();
    }
}