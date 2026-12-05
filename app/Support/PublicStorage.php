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

    public static function mimeFor(?string $path, ?string $fallback = null): string
    {
        $ext = strtolower((string) pathinfo((string) $path, PATHINFO_EXTENSION));

        return match ($ext) {
            'pdf' => 'application/pdf',
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            'bmp' => 'image/bmp',
            'svg' => 'image/svg+xml',
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'xls' => 'application/vnd.ms-excel',
            'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            default => $fallback ?: 'application/octet-stream',
        };
    }

    public static function response(?string $path, ?string $downloadName = null, bool $asAttachment = false, ?string $mime = null): StreamedResponse
    {
        $found = self::diskPath($path);
        abort_if($found === null, 404, 'الملف غير موجود');

        [$disk, $file] = $found;
        $name = str_replace(['"', "\r", "\n"], '', $downloadName ?: basename($file));
        $mime = $mime ?: self::mimeFor($name) ?: self::mimeFor($file);
        $disposition = $asAttachment ? 'attachment' : 'inline';

        return Storage::disk($disk)->response($file, $name, [
            'Content-Type' => $mime,
            'Content-Disposition' => $disposition.'; filename="'.$name.'"',
            'X-Content-Type-Options' => 'nosniff',
        ], $disposition);
    }
}
