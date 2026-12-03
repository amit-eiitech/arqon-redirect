<?php

namespace Arqon\Redirect;

use Arqon\Redirect\Filament\SeoRedirect\SeoRedirectResource;
use Filament\Contracts\Plugin;
use Filament\Panel;

class ArqonRedirectPlugin implements Plugin
{
    public function getId(): string
    {
        return 'arqon-redirect';
    }

    public function register(Panel $panel): void
    {
        $panel->resources([
            SeoRedirectResource::class,
        ]);
    }

    public function boot(Panel $panel): void
    {
    }

    public static function make(): static
    {
        return app(static::class);
    }
}
