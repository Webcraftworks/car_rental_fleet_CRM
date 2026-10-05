<?php

namespace App\Http\Requests\Customer;

use App\Models\Customer;
use App\Rules\UploadSizeLimit;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('permission', 'customers.edit') ?? false;
    }

    public function rules(): array
    {
        $customer = $this->route('customer');
        $customerId = $customer instanceof Customer ? $customer->id : $customer;

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('customers', 'email')->ignore($customerId)],
            'phone' => ['required', 'string', 'max:50'],
            'date_of_birth' => ['nullable', 'date', 'before:tomorrow'],
            'address' => ['nullable', 'string', 'max:1000'],
            'city' => ['nullable', 'string', 'max:120'],
            'state' => ['nullable', 'string', 'max:120'],
            'country' => ['nullable', 'string', 'max:120'],
            'pin_code' => ['nullable', 'string', 'max:20'],
            'emergency_contact_name' => ['nullable', 'string', 'max:255'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:50'],
            'license_number' => ['nullable', 'string', 'max:100', Rule::unique('customers', 'license_number')->ignore($customerId)],
            'license_issued_at' => ['nullable', 'date'],
            'license_expires_at' => ['nullable', 'date'],
            'status' => ['nullable', Rule::in(['active', 'blocked', 'inactive'])],
            'restriction_reason' => ['required_if:status,blocked', 'nullable', 'string', 'max:2000'],
            'notes' => ['nullable', 'string', 'max:4000'],
            'document_type' => ['nullable', Rule::in(['driving_license', 'identity_kyc', 'other'])],
            'documents' => ['nullable', 'array', 'max:10'],
            'documents.*' => ['file', 'mimes:pdf,doc,docx,jpg,jpeg,png', new UploadSizeLimit],
            'delete_documents' => ['nullable', 'array', 'max:100'],
            'delete_documents.*' => ['integer', 'distinct', Rule::exists('customer_documents', 'id')->where('customer_id', $customerId)],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', new UploadSizeLimit],
            'delete_profile_photo' => ['nullable', 'boolean'],
        ];
    }
}