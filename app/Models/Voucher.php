<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Voucher extends Model
{
    use HasFactory;
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'voucher_code',
        'voucher_name',
        'discount',
        'points',
        'usage_period',
        'max_period',
        'usage_quota',
        'max_amount',
        'used_count',
        'is_active'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'usage_period' => 'datetime',
        'max_period' => 'datetime',
        'is_active' => 'boolean',
    ];
}
