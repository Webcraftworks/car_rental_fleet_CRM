<?php

namespace App\Http\Requests\Agreement;

use App\Rules\UploadSizeLimit;
use Illuminate\Foundation\Http\FormRequest;

class StoreAgreementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('permission', 'agreements.create') ?? false;
    }

    public function rules(): array
    {
        return [
            'owner_id' => ['nullable', 'integer', 'exists:owners,id'],
            'vehicle_id' => ['nullable', 'integer'],
            'vehicle_reference' => ['nullable', 'string', 'max:150'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'monthly_rent' => ['nullable', 'numeric', 'min:0'],
            'payment_due_day' => ['nullable', 'integer', 'min:1', 'max:31'],
            'security_deposit' => ['nullable', 'numeric', 'min:0'],
            'status' => ['nullable', 'in:draft,active,expiring_soon,expired,terminated'],
            'renewal_option' => ['nullable', 'in:none,auto_renewal,manual_review'],
            'terms' => ['nullable', 'string', 'max:20000'],
            'document' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', new UploadSizeLimit],
            'documents' => ['nullable', 'array', 'max:10'],
            'documents.*' => ['file', 'mimes:pdf,doc,docx,jpg,jpeg,png', new UploadSizeLimit],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
