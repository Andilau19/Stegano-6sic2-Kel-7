<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\SteganographyService;

class AppServiceProvider extends ServiceProvider
{
    

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }

    public function register(): void
{
    $this->app->singleton(SteganographyService::class, function ($app) {
        return new SteganographyService();
    });
}
}
