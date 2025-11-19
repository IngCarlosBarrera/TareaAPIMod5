<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Sanctum\Sanctum;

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
        // Script para configurar el tiempo de expiracion del token a traves de sanctum
        //Sanctum::personalAccessTokenExpiration(now()->addMinutes(120));

    }
}
