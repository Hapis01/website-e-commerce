<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 'discount', 'type', 'valid_from', 'valid_until', 'usage_limit', 'used_count', 'minimum_amount', 'is_active'
    ];

    protected $casts = [
        'valid_from' => 'datetime',
        'valid_until' => 'datetime',
        'discount' => 'decimal:2',
        'minimum_amount' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function orderCoupons(): HasMany
    {
        return $this->hasMany(OrderCoupon::class);
    }
}
