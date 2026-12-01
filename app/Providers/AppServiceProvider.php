<?php

namespace App\Providers;

use App\Auth\LegacyAwareUserProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Accept passwords carried over from WordPress (see App\Auth\LegacyAwareUserProvider).
        Auth::provider('legacy-eloquent', fn ($app, array $config) => new LegacyAwareUserProvider($app['hash'], $config['model']));

        Paginator::defaultView('partials.pagination');
    }
}
