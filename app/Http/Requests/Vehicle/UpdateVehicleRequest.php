<?php

namespace App\Http\Requests\Vehicle;

use App\Models\Vehicle;
use App\Rules\UploadSizeLimit;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateVehicleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('permission', 'vehicles.edit') ?? false;
    }

    public function rules(): array
    {
        $vehicle = $this->route('vehicle');
        $vehicleId = $vehicle instanceof Vehicle ? $vehicle->id : $vehicle;

        return [
            'owner_id' => ['nullable', 'integer', Rule::exists('owners', 'id')->whereNull('deleted_at')],
            'registration_number' => ['nullable', 'string', 'max:100', Rule::unique('vehicles', 'registration_number')->ignore($vehicleId)],
            'make' => ['nullable', 'string', 'max:100'],
            'model' => ['nullable', 'string', 'max:100'],
            'variant' => ['nullable', 'string', 'max:100'],
            'year' => ['nullable', 'integer', 'min:1900', 'max:'.(now()->year + 1)],
            'color' => ['nullable', 'string', 'max:60'],
            'fuel_type' => ['nullable', 'string', 'max:50'],
            'seating_capacity' => ['nullable', 'integer', 'min:1', 'max:100'],
            'attached_at' => ['nullable', 'date'],
            'category' => ['nullable', 'string', 'max:100'],
            'monthly_owner_rent' => ['nullable', 'numeric', 'min:0'],
            'daily_rate' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'odometer' => ['nullable', 'numeric', 'min:0'],
            'fuel_level' => ['nullable', 'integer', 'min:0', 'max:100'],
            'location' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in(['available', 'reserved', 'rented', 'maintenance', 'damaged', 'inactive'])],
            'images' => ['nullable', 'array', 'max:10'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', new UploadSizeLimit],
            'delete_images' => ['nullable', 'array', 'max:100'],
            'delete_images.*' => ['integer', 'distinct', Rule::exists('vehicle_images', 'id')->where('vehicle_id', $vehicleId)],
            'delete_documents' => ['nullable', 'array', 'max:100'],
            'delete_documents.*' => ['integer', 'distinct', Rule::exists('vehicle_documents', 'id')->where('vehicle_id', $vehicleId)],
            'documents' => ['nullable', 'array', 'max:10'],
            'documents.*.document_type' => ['nullable', 'required_with:documents.*.file', 'distinct', Rule::in(['registration_certificate', 'insurance', 'pollution_certificate', 'permit', 'fitness_certificate', 'other'])],
            'documents.*.expiry_date' => ['nullable', 'date'],
            'documents.*.file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', new UploadSizeLimit],
        ];
    }
}
