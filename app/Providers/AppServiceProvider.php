<?php

namespace App\Providers;

use Illuminate\Http\Middleware\TrustProxies;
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
        $this->configureTrustedProxies();
    }

    /**
     * Trust the proxies listed in TRUSTED_PROXIES. Done here rather than in
     * bootstrap/app.php because that runs before config is loaded, so env()
     * would return null once the config is cached.
     */
    private function configureTrustedProxies(): void
    {
        $proxies = trim((string) config('app.trusted_proxies'));

        if ($proxies === '') {
            return;
        }

        TrustProxies::at($proxies === '*'
            ? '*'
            : array_values(array_filter(array_map('trim', explode(',', $proxies))))
        );
    }
}
