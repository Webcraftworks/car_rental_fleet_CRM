<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class RentalPayment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'rental_id',
        'user_id',
        'payment_number',
        'transaction_type',
        'category',
        'payment_date',
        'amount',
        'payment_method',
        'reference',
        'notes',
        'status',
    ];

    protected $casts = [
        'payment_date' => 'datetime',
        'amount' => 'decimal:2',
    ];

    public function rental(): BelongsTo
    {
        return $this->belongsTo(Rental::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
