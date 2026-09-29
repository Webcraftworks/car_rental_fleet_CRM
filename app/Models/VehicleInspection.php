<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VehicleInspection extends Model
{
    protected $fillable = [
        'agreement_id',
        'vehicle_id',
        'owner_id',
        'phase',
        'happened_at',
        'location',
        'odometer',
        'fuel_level',
        'exterior_condition',
        'interior_condition',
        'engine_condition',
        'damage_notes',
        'accessories',
        'owner_acknowledged',
        'owner_signature_name',
    ];

    protected $casts = [
        'happened_at' => 'datetime',
        'odometer' => 'decimal:1',
        'fuel_level' => 'integer',
        'accessories' => 'array',
        'owner_acknowledged' => 'boolean',
    ];

    public function agreement(): BelongsTo
    {
        return $this->belongsTo(Agreement::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(Owner::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(VehicleInspectionPhoto::class)->latest();
    }
}
