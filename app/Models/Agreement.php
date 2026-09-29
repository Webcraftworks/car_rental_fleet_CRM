<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Agreement extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'owner_id',
        'vehicle_id',
        'vehicle_reference',
        'agreement_series',
        'start_date',
        'end_date',
        'duration_days',
        'monthly_rent',
        'payment_due_day',
        'security_deposit',
        'status',
        'renewal_option',
        'renewal_active',
        'expiry_date',
        'next_renewal_date',
        'terms',
        'document_path',
        'document_name',
        'notes',
        'parent_agreement_id',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'expiry_date' => 'date',
        'next_renewal_date' => 'date',
        'monthly_rent' => 'decimal:2',
        'security_deposit' => 'decimal:2',
        'duration_days' => 'integer',
        'renewal_active' => 'boolean',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(Owner::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id')->withDefault([
            'name' => 'Vehicle not assigned',
            'registration_number' => 'N/A',
        ]);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(AgreementHistory::class)->latest();
    }

    public function payments(): HasMany
    {
        return $this->hasMany(AgreementPayment::class)->latest();
    }

    public function documents(): HasMany
    {
        return $this->hasMany(AgreementDocument::class)->latest();
    }

    public function parentAgreement(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_agreement_id');
    }

    public function renewalChildren(): HasMany
    {
        return $this->hasMany(self::class, 'parent_agreement_id');
    }

    public function vehicleInspections(): HasMany
    {
        return $this->hasMany(VehicleInspection::class)->latest();
    }

    public function getStatusBadgeClass(): string
    {
        return match ($this->status) {
            'draft' => 'crm-status-inactive',
            'active' => 'crm-status-active',
            'expiring_soon' => 'crm-status-pending',
            'expired' => 'crm-status-danger',
            'terminated' => 'crm-status-inactive',
            default => 'crm-status-inactive',
        };
    }

    public function getStatusLabel(): string
    {
        return match ($this->status) {
            'draft' => 'Draft',
            'active' => 'Active',
            'expiring_soon' => 'Expiring Soon',
            'expired' => 'Expired',
            'terminated' => 'Terminated',
            default => ucfirst((string) $this->status),
        };
    }
}
