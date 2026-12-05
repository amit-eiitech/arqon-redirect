# Eii Arqon Redirect

![Arqon Redirect - SEO redirect manager for Laravel and Filament](docs/images/arqon-redirect.png)

[![Latest Version](https://img.shields.io/packagist/v/eii/arqon-redirect?style=flat-square&color=blue)](https://packagist.org/packages/eii/arqon-redirect)
[![Total Downloads](https://img.shields.io/packagist/dt/eii/arqon-redirect?style=flat-square&color=success)](https://packagist.org/packages/eii/arqon-redirect)
[![License](https://img.shields.io/packagist/l/eii/arqon-redirect?style=flat-square)](https://packagist.org/packages/eii/arqon-redirect)
![PHP 8.2+](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=flat-square&logo=php&logoColor=white)
![Filament 5](https://img.shields.io/badge/Filament-5.x-FDAE4B?style=flat-square)
[![GitHub Stars](https://img.shields.io/github/stars/amit-eiitech/arqon-redirect?style=flat-square)](https://github.com/amit-eiitech/arqon-redirect)

SEO redirect management for Laravel and Filament 5. Manage source paths,
destinations, HTTP redirect status codes, and whether each redirect is active
from a Filament resource.

## Requirements

- PHP 8.2 or later
- A Laravel application compatible with Filament 5
- Filament 5

## Installation

Install the package with Composer:

```bash
composer require eii/arqon-redirect
```

Laravel discovers the service provider automatically. It loads the package
migration and adds redirect handling to Laravel's `web` middleware group.
Run the application migrations:

```bash
php artisan migrate
```

Enable the package plugin on each Filament panel where redirect management
should appear:

```php
use Arqon\Redirect\ArqonRedirectPlugin;

return $panel
    ->plugin(ArqonRedirectPlugin::make());
```

The plugin registers the `SeoRedirectResource` with that panel. To publish the
optional package configuration:

```bash
php artisan vendor:publish --tag=arqon-redirect-config
```

The `middleware.enabled` option defaults to `true`. Set it to `false` to disable
automatic redirect checks on Laravel's `web` middleware group.

The published `config/arqon-redirect.php` also lets you customize the resource's
navigation group and label, and its icons. Supported icon keys are
`seo-redirect`, `create`, `edit`, `delete`, and `delete_bulk`. Icons default to
the package's Heroicons; set a key to an icon identifier or to `null` to remove
that icon.

## Redirect behavior

- Only `GET` and `HEAD` requests are checked.
- Source paths are matched with or without a leading/trailing slash.
- Supported status codes are 301, 302, 307, 308, and 410. A 410 response
  returns a Gone response; other statuses redirect to the configured target.
- Destinations must be local absolute paths (for example, `/services`) or
  absolute HTTP(S) URLs. Protocol-relative URLs and other schemes are rejected
  by the Filament form.
- External redirects are intentional functionality. Only trusted, authorized
  administrators should be able to create or edit redirect rules.
- Access to the resource follows the host application's Filament and Laravel
  authorization setup. Define a `SeoRedirectPolicy` if panel users need
  different levels of access.

## License

This package is open-sourced software licensed under the [MIT License](LICENSE).

---

<img src="https://github.com/amit-eiitech.png" alt="Alt text" width="56">

**Developed and maintained by [Amit Haldar](https://github.com/amit-eiitech)**

From [Eii Tech Solutions](https://eiitechsolutions.com)

If you find this package useful, consider giving it a ⭐ on [GitHub](https://github.com/amit-eiitech/arqon-redirect)!