<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WebsiteLead extends Model
{
    protected $fillable = [
        'phone',
        'vehicle_id',
        'vehicle_name',
        'vehicle_details',
    ];

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }
}
