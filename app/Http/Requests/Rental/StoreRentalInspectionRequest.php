<?php

namespace App\Http\Requests\Rental;

use App\Rules\UploadSizeLimit;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StoreRentalInspectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('permission', 'rentals.edit') ?? false;
    }

    protected function prepareForValidation(): void
    {
        $phase = (string) $this->route('phase');
        if (! in_array($phase, ['pickup', 'return'], true)) {
            throw ValidationException::withMessages(['phase' => 'Inspection phase must be pickup or return.']);
        }

        if ($phase === 'return' && ! $this->filled('actual_return_at') && $this->filled('happened_at')) {
            $this->merge(['actual_return_at' => $this->input('happened_at')]);
        }

        if ($phase === 'return' && is_array($this->input('charges'))) {
            $filteredCharges = collect($this->input('charges'))
                ->filter(function ($charge) {
                    $type = trim((string) ($charge['charge_type'] ?? ''));
                    $description = trim((string) ($charge['description'] ?? ''));
                    $amount = trim((string) ($charge['amount'] ?? ''));
                    return $type !== '' || $description !== '' || $amount !== '';
                })
                ->values()
                ->all();
            $this->merge(['charges' => $filteredCharges]);
        }
    }

    public function rules(): array
    {
        $isReturn = $this->route('phase') === 'return';

        return [
            'happened_at' => ['required', 'date'],
            'location' => ['nullable', 'string', 'max:255'],
            'odometer' => ['nullable', 'numeric', 'min:0', 'max:999999999.9'],
            'fuel_level' => ['nullable', 'integer', 'min:0', 'max:100'],
            'exterior_condition' => ['nullable', 'string', 'max:255'],
            'interior_condition' => ['nullable', 'string', 'max:255'],
            'damage_notes' => ['nullable', 'string', 'max:4000'],
            'accessories' => ['nullable', 'array', 'max:30'],
            'accessories.*' => ['string', 'max:100'],
            'customer_acknowledged' => ['nullable', 'boolean'],
            'customer_signature_name' => ['nullable', 'string', 'max:255'],
            'vehicle_damaged' => ['nullable', 'boolean'],
            'actual_return_at' => [$isReturn ? 'required' : 'nullable', 'date'],
            'photos' => ['nullable', 'array', 'max:10'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', new UploadSizeLimit],
            'charges' => [$isReturn ? 'nullable' : 'prohibited', 'array', 'max:10'],
            'charges.*.charge_type' => ['required_with:charges.*.amount', Rule::in(['damage', 'fuel', 'cleaning', 'traffic_fine', 'other'])],
            'charges.*.description' => ['required_with:charges.*.amount', 'string', 'max:255'],
            'charges.*.amount' => ['required_with:charges.*.description', 'numeric', 'min:0.01', 'max:9999999999.99'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $types = collect($this->input('charges', []))
                ->pluck('charge_type')
                ->filter()
                ->values();

            if ($types->count() !== $types->unique()->count()) {
                $validator->errors()->add('charges', 'Each additional charge type can only be used once.');
            }
        });
    }
}