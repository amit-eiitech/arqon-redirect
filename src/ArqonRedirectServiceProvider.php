<?php

namespace Arqon\Redirect;

use Arqon\Redirect\Http\Middleware\HandleSeoRedirects;
use Illuminate\Support\ServiceProvider;

class ArqonRedirectServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/arqon-redirect.php', 'arqon-redirect');
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');

        $this->app->booted(function (): void {
            if (! config('arqon-redirect.middleware.enabled', true)) {
                return;
            }

            $this->app['router']->pushMiddlewareToGroup('web', HandleSeoRedirects::class);
        });

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/arqon-redirect.php' => config_path('arqon-redirect.php'),
            ], 'arqon-redirect-config');
        }
    }
}
