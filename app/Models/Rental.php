<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Rental extends Model
{
    use HasFactory, SoftDeletes;

    public function getTotalIncludedKmAttribute(): ?float
    {
        if ($this->km_limit_per_day === null || ! $this->starts_at || ! $this->expected_return_at) {
            return null;
        }

        $rentalDays = max(1, (int) ceil($this->starts_at->diffInSeconds($this->expected_return_at) / 86400));

        return round((float) $this->km_limit_per_day * $rentalDays, 2);
    }

    protected $fillable = [
        'rental_number',
        'invoice_number',
        'customer_id',
        'vehicle_id',
        'rental_type',
        'starts_at',
        'expected_return_at',
        'actual_return_at',
        'completed_at',
        'pickup_location',
        'dropoff_location',
        'rate',
        'billable_units',
        'base_amount',
        'discount',
        'additional_charges',
        'tax_amount',
        'security_deposit',
        'late_fee_per_day',
        'km_limit_per_day',
        'advance_paid',
        'total_amount',
        'balance_amount',
        'status',
        'terms',
        'terms_document_path',
        'terms_document_name',
        'terms_document_mime',
        'notes',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'expected_return_at' => 'datetime',
        'actual_return_at' => 'datetime',
        'completed_at' => 'datetime',
        'rate' => 'decimal:2',
        'base_amount' => 'decimal:2',
        'discount' => 'decimal:2',
        'additional_charges' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'security_deposit' => 'decimal:2',
        'late_fee_per_day' => 'decimal:2',
        'km_limit_per_day' => 'decimal:2',
        'advance_paid' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'balance_amount' => 'decimal:2',
        'billable_units' => 'integer',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(RentalHistory::class)->latest();
    }

    public function inspections(): HasMany
    {
        return $this->hasMany(RentalInspection::class)->orderBy('phase');
    }

    public function charges(): HasMany
    {
        return $this->hasMany(RentalCharge::class)->latest();
    }

    public function payments(): HasMany
    {
        return $this->hasMany(RentalPayment::class)->latest('payment_date');
    }
}