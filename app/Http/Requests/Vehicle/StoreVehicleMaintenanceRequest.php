<?php

namespace App\Http\Requests\Vehicle;

use App\Rules\UploadSizeLimit;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreVehicleMaintenanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('permission', 'vehicles.maintenance') ?? false;
    }

    public function rules(): array
    {
        return [
            'service_type' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'service_date' => ['required', 'date'],
            'next_due_date' => ['nullable', 'date', 'after_or_equal:service_date'],
            'vendor' => ['nullable', 'string', 'max:160'],
            'cost' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'downtime_days' => ['required', 'integer', 'min:0', 'max:3650'],
            'status' => ['required', Rule::in(['scheduled', 'ongoing', 'completed', 'overdue'])],
            'document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', new UploadSizeLimit],
        ];
    }
}
