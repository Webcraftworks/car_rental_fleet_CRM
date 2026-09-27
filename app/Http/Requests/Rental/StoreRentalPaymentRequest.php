<?php

namespace App\Http\Requests\Rental;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Services\CrmSettingsService;

class StoreRentalPaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('permission', 'rentals.payments') ?? false;
    }

    public function rules(): array
    {
        return [
            'transaction_type' => ['required', Rule::in(['payment', 'refund'])],
            'category' => ['required', Rule::in(['rental', 'security_deposit', 'additional_charge'])],
            'payment_date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:9999999999.99'],
            'payment_method' => ['required', Rule::in(array_filter(array_map('trim', explode(',', app(CrmSettingsService::class)->get('payment_methods', 'cash,bank_transfer,card,upi,cheque,other')))))],
            'reference' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
