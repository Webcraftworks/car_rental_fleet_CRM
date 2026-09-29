<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vehicle extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'vehicles';

    protected $fillable = [
        'owner_id',
        'name',
        'registration_number',
        'make',
        'model',
        'variant',
        'year',
        'color',
        'fuel_type',
        'seating_capacity',
        'attached_at',
        'category',
        'monthly_owner_rent',
        'daily_rate',
        'odometer',
        'fuel_level',
        'location',
        'status',
    ];

    protected $casts = [
        'year' => 'integer',
        'seating_capacity' => 'integer',
        'attached_at' => 'date',
        'monthly_owner_rent' => 'decimal:2',
        'daily_rate' => 'decimal:2',
        'odometer' => 'decimal:1',
        'fuel_level' => 'integer',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(Owner::class);
    }

    public function agreements(): HasMany
    {
        return $this->hasMany(Agreement::class, 'vehicle_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(VehicleImage::class)->latest();
    }

    public function documents(): HasMany
    {
        return $this->hasMany(VehicleDocument::class)->latest();
    }

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class)->latest();
    }

    public function maintenances(): HasMany
    {
        return $this->hasMany(VehicleMaintenance::class)->latest('service_date');
    }

    public function inspections(): HasMany
    {
        return $this->hasMany(VehicleInspection::class)->latest();
    }
}
