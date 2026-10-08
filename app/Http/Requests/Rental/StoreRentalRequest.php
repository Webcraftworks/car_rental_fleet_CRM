<?php

namespace App\Http\Requests\Rental;

use App\Rules\UploadSizeLimit;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Closure;

class StoreRentalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('permission', 'rentals.create') ?? false;
    }

    public function rules(): array
    {
        return [
            'customer_id' => ['required', 'integer', Rule::exists('customers', 'id')->whereNull('deleted_at')->where('status', 'active')],
            'vehicle_id' => ['required', 'integer', Rule::exists('vehicles', 'id')->whereNull('deleted_at')],
            'rental_type' => ['required', Rule::in(['daily', 'weekly', 'monthly', 'custom', 'long_term'])],
            'starts_at' => ['required', 'date', 'after_or_equal:today'],
            'expected_return_at' => [
                'required',
                'date',
                'after:starts_at',
                function (string $attribute, mixed $value, Closure $fail): void {
                    $pickupDate = strtotime((string) $this->input('starts_at'));
                    $returnDate = strtotime((string) $value);

                    if ($pickupDate !== false && $returnDate !== false && date('Y-m-d', $returnDate) <= date('Y-m-d', $pickupDate)) {
                        $fail('The return date must be at least one calendar day after the pickup date.');
                    }
                },
            ],
            'pickup_location' => ['nullable', 'string', 'max:255'],
            'dropoff_location' => ['nullable', 'string', 'max:255'],
            'rate' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'discount' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'additional_charges' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'tax_amount' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'security_deposit' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'late_fee_per_day' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'km_limit_per_day' => ['nullable', 'numeric', 'gt:0', 'max:99999999.99'],
            'advance_paid' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'terms_document' => ['nullable', 'file', 'mimes:pdf,txt,doc,docx,rtf', new UploadSizeLimit],
            'status' => ['nullable', Rule::in(['draft', 'confirmed'])],
            'terms' => ['nullable', 'string', 'max:5000'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
