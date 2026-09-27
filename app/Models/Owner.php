<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Owner extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'city',
        'state',
        'country',
        'owner_series',
        'status',
        'agreement_state',
        'monthly_payout',
        'bank_name',
        'account_holder_name',
        'bank_account_number',
        'pin_code',
        'ifsc_code',
        'kyc_status',
        'notes',
    ];

    protected $casts = [
        'monthly_payout' => 'decimal:2',
    ];

    public function vehicles(): HasMany
    {
        return $this->hasMany(Vehicle::class);
    }

    public function agreements(): HasMany
    {
        return $this->hasMany(Agreement::class)->latest();
    }

    public function images(): HasMany
    {
        return $this->hasMany(OwnerImage::class)->latest();
    }
}
