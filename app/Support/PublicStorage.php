<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PublicStorage
{
    public static function normalize(?string $path): string
    {
        $path = str_replace('\\', '/', (string) $path);
        $path = ltrim($path, '/');

        return (string) preg_replace('#^(public/storage/|storage/|public/)#', '', $path);
    }

    public static function url(?string $path): string
    {
        $path = self::normalize($path);

        return $path === '' ? '' : url('media/'.$path);
    }

    /**
     * @return array{0: string, 1: string}|null
     */
    public static function diskPath(?string $path): ?array
    {
        $path = self::normalize($path);
        if ($path === '' || str_contains($path, '..')) {
            return null;
        }

        if (Storage::disk('public')->exists($path)) {
            return ['public', $path];
        }

        if (Storage::disk('local')->exists('public/'.$path)) {
            return ['local', 'public/'.$path];
        }

        if (Storage::disk('local')->exists($path)) {
            return ['local', $path];
        }

        return null;
    }

    public static function response(?string $path, ?string $downloadName = null, bool $asAttachment = false): StreamedResponse
    {
        $found = self::diskPath($path);
        abort_if($found === null, 404, 'الملف غير موجود');

        [$disk, $file] = $found;
        $name = $downloadName ?: basename($found[1]);

        if ($asAttachment) {
            return Storage::disk($disk)->download($file, $name);
        }

        return Storage::disk($disk)->response($file, $name);
    }
}
