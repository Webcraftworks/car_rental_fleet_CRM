<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RentalInspection extends Model
{
    protected $fillable = [
        'rental_id',
        'phase',
        'happened_at',
        'location',
        'odometer',
        'fuel_level',
        'exterior_condition',
        'interior_condition',
        'damage_notes',
        'accessories',
        'customer_acknowledged',
        'customer_signature_name',
        'vehicle_damaged',
    ];

    protected $casts = [
        'happened_at' => 'datetime',
        'odometer' => 'decimal:1',
        'fuel_level' => 'integer',
        'accessories' => 'array',
        'customer_acknowledged' => 'boolean',
        'vehicle_damaged' => 'boolean',
    ];

    public function rental(): BelongsTo
    {
        return $this->belongsTo(Rental::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(RentalInspectionPhoto::class)->latest();
    }

    public function charges(): HasMany
    {
        return $this->hasMany(RentalCharge::class);
    }
}