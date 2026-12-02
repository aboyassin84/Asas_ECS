<?php

namespace App\Support;

class PwaUrl
{
    public static function scopePath(): string
    {
        $path = parse_url(url('/'), PHP_URL_PATH);
        $path = is_string($path) ? $path : '/';
        $path = '/' . trim($path, '/');

        return $path === '/' ? '/' : $path . '/';
    }

    public static function staticUrl(string $path): string
    {
        $path = ltrim($path, '/');
        $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_FILENAME'] ?? ''));
        $fromPublicIndex = str_ends_with($script, '/public/index.php');
        $root = rtrim(request()->getSchemeAndHttpHost().request()->getBaseUrl(), '/');

        if ($fromPublicIndex || str_ends_with($root, '/public')) {
            return $path === '' ? $root : $root.'/'.$path;
        }

        $base = $root.'/public';

        return $path === '' ? $base : $base.'/'.$path;
    }

    public static function staticBase(): string
    {
        return rtrim(static::staticUrl(''), '/');
    }
}
