<?php

namespace App\Http\Requests\Owner;

use App\Rules\UploadSizeLimit;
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
            'name' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('owners', 'email')->ignore($ownerId)],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:120'],
            'state' => ['nullable', 'string', 'max:120'],
            'country' => ['nullable', 'string', 'max:120'],
            'status' => ['nullable', 'in:active,inactive'],
            'agreement_state' => ['nullable', 'in:active,expired,pending'],
            'monthly_payout' => ['nullable', 'numeric', 'min:0'],
            'bank_name' => ['nullable', 'string', 'max:255'],
            'account_holder_name' => ['nullable', 'string', 'max:255'],
            'bank_account_number' => ['nullable', 'string', 'max:100'],
            'pin_code' => ['nullable', 'string', 'max:20'],
            'ifsc_code' => ['nullable', 'string', 'max:50'],
            'kyc_status' => ['nullable', 'in:verified,pending,rejected'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'images' => ['nullable', 'array', 'max:10'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', new UploadSizeLimit],
            'delete_images' => ['nullable', 'array', 'max:100'],
            'delete_images.*' => ['integer', 'distinct', Rule::exists('owner_images', 'id')->where('owner_id', $ownerId)],
        ];
    }
}
