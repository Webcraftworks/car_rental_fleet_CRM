<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use App\Services\CrmSettingsService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('permission', function (
            User $user,
            string $permission
        ): bool {
            return $user->hasPermission($permission);
        });

        Gate::define('role', function (
            User $user,
            string $role
        ): bool {
            return $user->hasRole($role);
        });

        View::composer('*', function ($view): void {
            $settings = app(CrmSettingsService::class);
            $view->with([
                'crmSettings' => $settings->all(),
                'crmCurrencySymbol' => $settings->currencySymbol(),
                'crmHasDateFormatSetting' => $settings->hasConfigured('date_format'),
                'crmHasTimeFormatSetting' => $settings->hasConfigured('time_format'),
                'crmFormatDate' => fn ($date, bool $includeTime = false, ?string $fallbackFormat = null) => $settings->formatDate($date, $includeTime, $fallbackFormat),
                'crmFormatAmount' => fn ($amount) => $settings->formatAmount($amount),
            ]);
        });
    }
}
