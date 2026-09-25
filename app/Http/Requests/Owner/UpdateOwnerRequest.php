<?php

namespace App\Http\Requests\Owner;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOwnerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('permission', 'owners.edit') ?? false;
    }

    public function rules(): array
    {
        $ownerId = $this->route('owner')?->id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('owners', 'email')->ignore($ownerId)],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:120'],
            'country' => ['nullable', 'string', 'max:120'],
            'registration_number' => ['required', 'string', 'max:100', Rule::unique('owners', 'registration_number')->ignore($ownerId)],
            'status' => ['required', 'in:active,inactive'],
            'agreement_state' => ['nullable', 'in:active,expired,pending'],
            'monthly_payout' => ['nullable', 'numeric', 'min:0'],
            'bank_name' => ['nullable', 'string', 'max:255'],
            'account_holder_name' => ['nullable', 'string', 'max:255'],
            'bank_account_number' => ['nullable', 'string', 'max:100'],
            'iban' => ['nullable', 'string', 'max:100'],
            'swift_code' => ['nullable', 'string', 'max:50'],
            'kyc_status' => ['nullable', 'in:verified,pending,rejected'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
