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
            $view->with('crmSettings', app(CrmSettingsService::class)->all());
        });
    }
}
