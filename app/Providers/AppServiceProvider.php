<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\ServicioService;
use App\Services\AutorizacionService;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Registrar ServicioService como Singleton
        $this->app->singleton(ServicioService::class, function ($app) {
            return new ServicioService();
        });

        // Registrar AutorizacionService como Singleton
        $this->app->singleton(AutorizacionService::class, function ($app) {
            return new AutorizacionService();
        });
    }

    public function boot(): void
    {
        //
    }
}