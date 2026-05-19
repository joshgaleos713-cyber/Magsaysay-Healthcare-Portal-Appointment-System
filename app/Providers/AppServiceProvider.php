<?php

namespace App\Providers;

use App\Http\Middleware\EnsureUserIsAdmin;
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
        // Register `admin` middleware alias if not already registered
        if ($this->app->bound('router')) {
            $router = $this->app['router'];
            // aliasMiddleware exists on the router instance
            if (method_exists($router, 'aliasMiddleware')) {
                $router->aliasMiddleware('admin', EnsureUserIsAdmin::class);
            }
        }
    }
}
