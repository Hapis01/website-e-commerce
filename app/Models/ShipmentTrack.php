<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShipmentTrack extends Model
{
    use HasFactory;

    protected $fillable = [
        'shipment_id', 'tracking_number', 'status_update', 'track_date', 'location', 'note'
    ];

    protected $casts = [
        'track_date' => 'datetime',
    ];

    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class);
    }
}
