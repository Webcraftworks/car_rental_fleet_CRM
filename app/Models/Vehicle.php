<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    use HasFactory;

    protected $table = 'vehicles';

    protected $fillable = [
        'name',
        'registration_number',
        'status',
    ];

    public function agreements(): HasMany
    {
        return $this->hasMany(Agreement::class, 'vehicle_id');
    }
}
