<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AgreementDocument extends Model
{
    protected $fillable = [
        'agreement_id',
        'document_path',
        'document_name',
        'mime_type',
        'file_size',
    ];

    public function agreement(): BelongsTo
    {
        return $this->belongsTo(Agreement::class);
    }
}
