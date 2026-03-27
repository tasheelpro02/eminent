<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Gate;
use App\Models\CompanyProfile;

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
        \Illuminate\Support\Facades\Schema::defaultStringLength(191);

        // Implicitly grant "Admin" role (and User ID 1) all permissions
        // This ensures the main Administrator is never locked out even if roles are changed.
        Gate::before(function ($user, $ability) {
            return ($user->hasRole('Admin') || $user->id === 1) ? true : null;
        });

        View::composer('*', function ($view) {
            if (\Schema::hasTable('company_profiles')) {
                $view->with('company', CompanyProfile::first());
            }

        });
    }
}
