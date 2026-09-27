<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class VehicleMaintenance extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'vehicle_id',
        'user_id',
        'service_type',
        'description',
        'service_date',
        'next_due_date',
        'vendor',
        'cost',
        'downtime_days',
        'status',
        'document_path',
        'document_name',
        'document_mime',
        'document_size',
    ];

    protected $casts = [
        'service_date' => 'date',
        'next_due_date' => 'date',
        'cost' => 'decimal:2',
        'downtime_days' => 'integer',
    ];

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
