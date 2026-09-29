<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'profile_photo_path',
        'email',
        'phone',
        'date_of_birth',
        'address',
        'city',
        'state',
        'country',
        'pin_code',
        'emergency_contact_name',
        'emergency_contact_phone',
        'license_number',
        'license_issued_at',
        'license_expires_at',
        'status',
        'restriction_reason',
        'notes',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'license_issued_at' => 'date',
        'license_expires_at' => 'date',
    ];

    public function getProfilePhotoUrlAttribute(): ?string
    {
        return $this->profile_photo_path
            ? asset('storage/'.$this->profile_photo_path)
            : null;
    }

    public function documents(): HasMany
    {
        return $this->hasMany(CustomerDocument::class)->latest();
    }

    public function histories(): HasMany
    {
        return $this->hasMany(CustomerHistory::class)->latest();
    }

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class)->latest();
    }
}