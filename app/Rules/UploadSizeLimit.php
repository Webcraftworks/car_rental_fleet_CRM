<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;

class UploadSizeLimit implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! $value instanceof UploadedFile || ! $value->isValid()) {
            return;
        }

        $mimeType = $value->getMimeType();
        $isImage = is_string($mimeType) && str_starts_with($mimeType, 'image/');
        $maximumBytes = ($isImage ? 1 : 5) * 1024 * 1024;

        if ($value->getSize() > $maximumBytes) {
            $fail($isImage
                ? 'Images must not exceed 1 MB.'
                : 'Files must not exceed 5 MB.');
        }
    }
}
