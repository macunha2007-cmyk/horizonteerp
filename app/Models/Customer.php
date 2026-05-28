<?php

namespace App\Models;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Customer extends Model
{
    use SoftDeletes;
    use BelongsToCompany;

    protected $fillable = [
        'company_id',
        'type',
        'name',
        'document',
        'email',
        'phone',
        'whatsapp',
        'birth_date',
        'credit_limit',
        'notes',
        'zipcode',
        'address',
        'number',
        'district',
        'city',
        'state',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'credit_limit' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Eventos automáticos SaaS
    |--------------------------------------------------------------------------
    */

    protected static function booted(): void
    {
        static::creating(function ($customer) {

            if (Auth::check()) {

                $customer->company_id = Auth::user()->company_id;

                $customer->created_by = Auth::id();
            }
        });

        static::updating(function ($customer) {

            if (Auth::check()) {

                $customer->updated_by = Auth::id();
            }
        });
    }
}