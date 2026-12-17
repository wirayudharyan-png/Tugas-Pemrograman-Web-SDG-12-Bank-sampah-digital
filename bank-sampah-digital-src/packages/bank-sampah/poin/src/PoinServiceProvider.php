<?php

declare(strict_types=1);

namespace BankSampah\Poin;

use Illuminate\Support\ServiceProvider;

/**
 * Didaftarkan otomatis lewat "extra.laravel.providers" di composer.json
 * (Laravel Package Auto-Discovery), jadi tidak perlu diubah di config/app.php.
 */
class PoinServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/poin.php', 'poin');

        $this->app->singleton(
            PoinCalculator::class,
            fn ($app) => new PoinCalculator($app['config']->get('poin.tiers'))
        );
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/poin.php' => config_path('poin.php'),
            ], 'poin-config');
        }
    }
}
