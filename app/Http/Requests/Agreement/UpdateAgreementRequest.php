<?php

namespace App\Http\Requests\Agreement;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAgreementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('permission', 'agreements.edit') ?? false;
    }

    public function rules(): array
    {
        $agreementId = $this->route('agreement')?->id;

        return [
            'agreement_reference' => ['required', 'string', 'max:150', Rule::unique('agreements', 'agreement_reference')->ignore($agreementId)],
            'owner_id' => ['required', 'integer', 'exists:owners,id'],
            'vehicle_id' => ['nullable', 'integer'],
            'vehicle_reference' => ['nullable', 'string', 'max:150'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'monthly_rent' => ['required', 'numeric', 'min:0'],
            'payment_due_day' => ['required', 'integer', 'min:1', 'max:31'],
            'security_deposit' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'in:draft,active,expiring_soon,expired,terminated'],
            'renewal_option' => ['nullable', 'in:none,auto_renewal,manual_review'],
            'terms' => ['nullable', 'string', 'max:20000'],
            'document' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:10240'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
