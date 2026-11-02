<?php

use Illuminate\Support\Str;

if (! function_exists('public_asset')) {
    /**
     * asset() but each path segment is URL-encoded. Needed for files
     * that ship with spaces in their names (e.g. /cars/Audi/Audi A5.jpg).
     */
    function public_asset(string $path): string
    {
        $path = ltrim($path, '/');
        $encoded = collect(explode('/', $path))
            ->map(fn ($seg) => rawurlencode($seg))
            ->implode('/');

        return asset($encoded);
    }
}

if (! function_exists('setting')) {
    function setting(string $key, $default = null)
    {
        $value = \App\Models\Setting::map()[$key] ?? null;

        return filled($value) ? $value : $default;
    }
}

if (! function_exists('str_money')) {
    function str_money($amount): string
    {
        return $amount === null ? ' ' : '$'.number_format((float) $amount);
    }
}

if (! function_exists('initials')) {
    function initials(string $name): string
    {
        return Str::of($name)->explode(' ')->take(2)->map(fn ($p) => Str::substr($p, 0, 1))->implode('');
    }
}
