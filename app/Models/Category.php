<?php

namespace App\Models;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Category extends Model
{
    use SoftDeletes;
    use BelongsToCompany;

    protected $fillable = [
        'company_id',
        'name',
        'type',
        'color',
        'icon',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function ($category) {

            if (Auth::check()) {

                $category->company_id = Auth::user()->company_id;

                $category->created_by = Auth::id();

                $category->updated_by = Auth::id();
            }
        });

        static::updating(function ($category) {

            if (Auth::check()) {

                $category->updated_by = Auth::id();
            }
        });
    }
}