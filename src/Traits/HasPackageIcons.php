<?php

namespace Arqon\Redirect\Traits;

use BackedEnum;
use Filament\Support\Icons\Heroicon;

trait HasPackageIcons
{
    /**
     * Resolve a package icon from configuration or fallback to defaults.
     *
     * @param  string  $name  The semantic icon key.
     */
    public static function packageIcon(
        string $name
    ): string|BackedEnum|null {
        return config(
            "arqon-redirect.icons.{$name}",
            static::defaultPackageIcons()[$name] ?? null
        );
    }

    /**
     * Define the default icons used by the package.
     *
     * @return array<string, string|BackedEnum|null>
     */
    public static function defaultPackageIcons(): array
    {
        return [
            'seo-redirect' => Heroicon::OutlinedArrowTopRightOnSquare,
            'create' => Heroicon::OutlinedPlus,
            'edit' => Heroicon::OutlinedPencilSquare,
            'delete' => Heroicon::OutlinedTrash,
            'delete_bulk' => Heroicon::OutlinedTrash,
        ];
    }
}
