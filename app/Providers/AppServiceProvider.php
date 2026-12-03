<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\View;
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
        // Platform settings shared with every view (cached by the model).
        View::share('siteName', (string) setting('site_name', config('app.name', 'Wazifiq')));
        View::share('siteTagline', (string) setting('site_tagline', 'Learn. Get certified. Get hired.'));
        View::share('supportEmail', (string) setting('support_email', config('wazifiq.support_email')));
        View::share('platformCurrency', (string) setting('currency', config('wazifiq.currency')));

        // Wazifiq-styled pagination everywhere.
        \Illuminate\Pagination\Paginator::defaultView('vendor.pagination.wazifiq');
        \Illuminate\Pagination\Paginator::defaultSimpleView('vendor.pagination.wazifiq');
    }
}