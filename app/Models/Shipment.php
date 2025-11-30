<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shipment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'tracking_number',
        'carrier',
        'service',
        'estimated_delivery',
        'shipping_date',
        'delivery_date',
        'status',
        'shipping_cost'
    ];

    protected $casts = [
        'estimated_delivery' => 'date',
        'shipping_date' => 'date',
        'delivery_date' => 'date',
        'shipping_cost' => 'decimal:2',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function tracks(): HasMany
    {
        return $this->hasMany(ShipmentTrack::class)->orderBy('track_date', 'asc');
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'pending' => 'bg-yellow-100 text-yellow-800',
            'in_transit' => 'bg-blue-100 text-blue-800',
            'out_for_delivery' => 'bg-purple-100 text-purple-800',
            'delivered' => 'bg-green-100 text-green-800',
            'failed' => 'bg-red-100 text-red-800',
        ];

        return $badges[$this->status] ?? 'bg-gray-100 text-gray-800';
    }

    public static function generateTrackingNumber()
    {
        return 'TRK' . strtoupper(uniqid());
    }
}