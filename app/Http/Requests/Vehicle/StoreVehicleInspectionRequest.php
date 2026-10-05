<?php

namespace App\Http\Requests\Vehicle;

use App\Rules\UploadSizeLimit;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class StoreVehicleInspectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('permission', 'agreements.edit') ?? false;
    }

    protected function prepareForValidation(): void
    {
        $phase = (string) $this->route('phase', 'onboarding');
        if (! in_array($phase, ['onboarding', 'offboarding'], true)) {
            throw ValidationException::withMessages(['phase' => 'Inspection phase must be onboarding or offboarding.']);
        }

        $vehicle = $this->route('vehicle');
        if ($vehicle instanceof \App\Models\Vehicle) {
            $this->merge(['vehicle_id' => $vehicle->id]);
        } elseif (is_numeric($vehicle)) {
            $this->merge(['vehicle_id' => (int) $vehicle]);
        }

        if (! $this->filled('owner_id') && $vehicle instanceof \App\Models\Vehicle && $vehicle->owner_id) {
            $this->merge(['owner_id' => $vehicle->owner_id]);
        }
    }

    public function rules(): array
    {
        return [
            'agreement_id' => ['nullable', 'integer', 'exists:agreements,id'],
            'vehicle_id' => ['required', 'integer', 'exists:vehicles,id'],
            'owner_id' => ['nullable', 'integer', 'exists:owners,id'],
            'happened_at' => ['required', 'date'],
            'location' => ['nullable', 'string', 'max:255'],
            'odometer' => ['nullable', 'numeric', 'min:0', 'max:999999999.9'],
            'fuel_level' => ['nullable', 'integer', 'min:0', 'max:100'],
            'exterior_condition' => ['nullable', 'string', 'max:255'],
            'interior_condition' => ['nullable', 'string', 'max:255'],
            'engine_condition' => ['nullable', 'string', 'max:255'],
            'damage_notes' => ['nullable', 'string', 'max:4000'],
            'accessories' => ['nullable', 'array', 'max:30'],
            'accessories.*' => ['string', 'max:100'],
            'owner_acknowledged' => ['nullable', 'boolean'],
            'owner_signature_name' => ['nullable', 'string', 'max:255'],
            'photos' => ['nullable', 'array', 'max:10'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', new UploadSizeLimit],
        ];
    }
}
