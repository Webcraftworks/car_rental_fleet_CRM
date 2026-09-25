<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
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
        'country',
        'registration_number',
        'status',
        'agreement_state',
        'monthly_payout',
        'bank_name',
        'account_holder_name',
        'bank_account_number',
        'iban',
        'swift_code',
        'kyc_status',
        'notes',
    ];

    protected $casts = [
        'monthly_payout' => 'decimal:2',
    ];
}
