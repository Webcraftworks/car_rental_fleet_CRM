<?php

namespace App\Services;

use App\Models\CrmSetting;
use DateTimeInterface;
use Illuminate\Support\Facades\Schema;

class CrmSettingsService
{
    private ?array $loadedSettings = null;

    private array $configuredKeys = [];

    public const DEFAULTS = [
        'company_name' => 'Car Rental & Fleet CRM',
        'contact_phone' => '',
        'contact_email' => '',
        'contact_address' => 'Shop no-4, 1/1, Sector 2, Rajendra Nagar, Sahibabad, Ghaziabad, Uttar Pradesh 201005',
        'contact_whatsapp_number' => '+91 7827621249',
        'facebook_url' => '',
        'instagram_url' => '',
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
        if ($this->loadedSettings !== null) return $this->loadedSettings;
        if (! Schema::hasTable('crm_settings')) {
            $this->configuredKeys = [];
            return $this->loadedSettings = self::DEFAULTS;
        }

        $storedSettings = CrmSetting::query()->pluck('value', 'key')->all();
        $this->configuredKeys = array_keys($storedSettings);
        $settings = array_merge(self::DEFAULTS, $storedSettings);

        foreach (['contact_address', 'contact_whatsapp_number'] as $key) {
            if (trim((string) $settings[$key]) === '') {
                $settings[$key] = self::DEFAULTS[$key];
            }
        }

        return $this->loadedSettings = $settings;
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

        $this->loadedSettings = null;
    }

    public function hasConfigured(string $key): bool
    {
        $this->all();

        return in_array($key, $this->configuredKeys, true);
    }

    public function formatDate(?DateTimeInterface $date, bool $includeTime = false, ?string $fallbackFormat = null): ?string
    {
        if (! $date) return null;

        $settings = $this->all();
        if (! $this->hasConfigured('date_format')) {
            return $date->format($fallbackFormat ?? ($includeTime ? 'M d, Y H:i' : 'M d, Y'));
        }

        $dateFormat = $settings['date_format'] ?: self::DEFAULTS['date_format'];
        $timeFormat = $settings['time_format'] ?: self::DEFAULTS['time_format'];

        return $date->format($dateFormat.($includeTime ? ' '.$timeFormat : ''));
    }

    public function formatAmount(mixed $amount): string
    {
        $formatted = number_format((float) $amount, 2, '.', '');
        $currency = trim((string) $this->get('currency', ''));
        $symbols = [
            'INR' => '₹',
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
            'JPY' => '¥',
            'CAD' => 'CA$',
            'AUD' => 'A$',
        ];

        return isset($symbols[$currency])
            ? $symbols[$currency].$formatted
            : ($currency === '' ? $formatted : $currency.' '.$formatted);
    }

    public function currencySymbol(): string
    {
        $currency = trim((string) $this->get('currency', ''));
        $symbols = [
            'INR' => '₹',
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
            'JPY' => '¥',
            'CAD' => 'CA$',
            'AUD' => 'A$',
        ];

        return $symbols[$currency] ?? $currency;
    }
}
