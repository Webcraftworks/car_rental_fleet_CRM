<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebsiteCookieConsent extends Model
{
    public const CREATED_AT = 'consented_at';

    public const UPDATED_AT = null;

    protected $fillable = [
        'visitor_id',
        'decision',
        'essential',
        'preferences',
        'analytics',
        'marketing',
        'page_path',
        'user_agent',
        'consented_at',
    ];

    protected function casts(): array
    {
        return [
            'essential' => 'boolean',
            'preferences' => 'boolean',
            'analytics' => 'boolean',
            'marketing' => 'boolean',
            'consented_at' => 'datetime',
        ];
    }
}
