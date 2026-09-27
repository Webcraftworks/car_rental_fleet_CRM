<?php

namespace App\Services;

use App\Models\CrmSetting;
use Illuminate\Support\Facades\Schema;

class CrmSettingsService
{
    public const DEFAULTS = [
        'company_name' => 'Car Rental & Fleet CRM',
        'contact_phone' => '',
        'contact_email' => '',
        'contact_address' => '',
        'invoice_header' => 'Rental invoice / receipt',
        'invoice_footer' => 'Thank you for choosing our rental service.',
        'primary_color' => '#800020',
        'secondary_color' => '#242424',
        'currency' => 'INR',
        'date_format' => 'Y-m-d',
        'time_format' => 'H:i',
        'default_late_fee_per_day' => '0',
        'default_security_deposit' => '0',
        'notification_agreement_days' => '30',
        'notification_maintenance_days' => '7',
        'payment_methods' => 'cash,bank_transfer,card,upi,cheque,other',
        'logo_path' => '',
        'favicon_path' => '',
    ];

    public function all(): array
    {
        if (! Schema::hasTable('crm_settings')) return self::DEFAULTS;
        return array_merge(self::DEFAULTS, CrmSetting::query()->pluck('value', 'key')->all());
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->all()[$key] ?? $default;
    }

    public function put(array $values): void
    {
        foreach ($values as $key => $value) {
            CrmSetting::updateOrCreate(['key' => $key], ['value' => (string) $value, 'type' => is_numeric($value) ? 'number' : 'text']);
        }
    }
}
