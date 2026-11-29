<?php

namespace App\Providers;

use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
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
        TrustProxies::withHeaders(
            Request::HEADER_X_FORWARDED_FOR
            | Request::HEADER_X_FORWARDED_PORT
            | Request::HEADER_X_FORWARDED_PROTO
            | Request::HEADER_X_FORWARDED_AWS_ELB
        );

        $trustedProxiesRaw = trim((string) config('app.trusted_proxies', ''));
        if ($trustedProxiesRaw !== '') {
            $proxies = $trustedProxiesRaw === '*'
                ? '*'
                : array_values(array_filter(array_map('trim', explode(',', $trustedProxiesRaw))));

            TrustProxies::at($proxies);
        } else {
            TrustProxies::at([]);
        }

        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        if (app()->environment('production', 'staging') && filled(config('app.url'))) {
            URL::forceRootUrl((string) config('app.url'));
        }
    }
}
