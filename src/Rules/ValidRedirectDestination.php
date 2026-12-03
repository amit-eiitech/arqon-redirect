<?php

namespace Arqon\Redirect\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidRedirectDestination implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || preg_match('/[\x00-\x20\x7f\\\\]/', $value)) {
            $fail('The destination must be a local path or an HTTP(S) URL.');

            return;
        }

        if (str_starts_with($value, '/') && ! str_starts_with($value, '//')) {
            return;
        }

        $scheme = parse_url($value, PHP_URL_SCHEME);

        if (
            filter_var($value, FILTER_VALIDATE_URL) !== false
            && in_array(strtolower((string) $scheme), ['http', 'https'], true)
        ) {
            return;
        }

        $fail('The destination must be a local path or an HTTP(S) URL.');
    }
}
