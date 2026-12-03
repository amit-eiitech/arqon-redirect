<?php

return [
    'middleware' => [
        'enabled' => true,
    ],

    'filament' => [
        'navigation_group' => 'SEO',
        'navigation_label' => 'SEO Redirects',
    ],


    /*
    |--------------------------------------------------------------------------
    | Package Icons
    |--------------------------------------------------------------------------
    |
    | Customize navigation and action icons used by the redirect resource.
    | Values can be Heroicon enums or icon string identifiers.
    | When not configured, the package defaults from HasPackageIcons are used.
    | When set to null, the icons will not be used.
    |
    */
    'icons' => [
        // 'seo-redirect' => 'heroicon-o-arrow-up-right',
        // 'create' => 'heroicon-o-plus',
        // 'edit' => 'heroicon-o-pencil-square',
        // 'delete' => 'heroicon-o-trash',
        // 'delete_bulk' => 'heroicon-o-trash',
    ],
];
