<?php

namespace App\Providers;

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
    view()->composer('components.admin-layout', function ($view) {
        $view->with(
            'unreadNotifications',
            auth()->check()
                ? auth()->user()->unreadNotifications()->count()
                : 0
        );
    });
}
}
