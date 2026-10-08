<?php

namespace App\Http\Requests;

use App\Rules\UploadSizeLimit;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCrmSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('permission', 'settings.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'company_name' => ['required', 'string', 'max:160'],
            'contact_phone' => ['nullable', 'string', 'max:60'],
            'contact_email' => ['nullable', 'email', 'max:160'],
            'contact_address' => ['nullable', 'string', 'max:500'],
            'contact_whatsapp_number' => ['required', 'string', 'max:24', 'regex:/^\+?[0-9\s().-]{7,24}$/'],
            'facebook_url' => ['nullable', 'url', 'max:255'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'invoice_header' => ['nullable', 'string', 'max:200'],
            'invoice_footer' => ['nullable', 'string', 'max:500'],
            'primary_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'secondary_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'currency' => ['required', 'string', 'size:3'],
            'date_format' => ['required', Rule::in(['Y-m-d', 'd-m-Y', 'd/m/Y', 'm/d/Y'])],
            'time_format' => ['required', Rule::in(['H:i', 'h:i A'])],
            'default_late_fee_per_day' => ['required', 'numeric', 'min:0'],
            'default_security_deposit' => ['required', 'numeric', 'min:0'],
            'notification_agreement_days' => ['required', 'integer', 'min:1', 'max:365'],
            'notification_maintenance_days' => ['required', 'integer', 'min:1', 'max:365'],
            'payment_methods' => ['required', 'string', 'max:500'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', new UploadSizeLimit],
            'favicon' => ['nullable', 'image', 'mimes:ico,png,webp', new UploadSizeLimit],
        ];
    }
}
