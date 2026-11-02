<?php

namespace App\Support;

class LockoutPrintImage
{
    public static function src(?string $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (str_starts_with($value, 'data:image')) {
            return $value;
        }

        $path = self::resolvePath($value);

        if ($path === null) {
            return null;
        }

        $mime = mime_content_type($path) ?: self::guessMimeType($path);

        return 'data:'.$mime.';base64,'.base64_encode((string) file_get_contents($path));
    }

    private static function resolvePath(string $value): ?string
    {
        $candidates = [];

        $url = str_replace(' ', '%20', $value);
        if (filter_var($url, FILTER_VALIDATE_URL)) {
            $parsedPath = parse_url($url, PHP_URL_PATH);
            if (is_string($parsedPath) && $parsedPath !== '') {
                $candidates[] = public_path(ltrim(rawurldecode($parsedPath), '/'));
            }
        }

        if (is_file($value)) {
            $candidates[] = $value;
        }

        $clean = ltrim($value, '/');
        $candidates[] = public_path($clean);

        if (str_starts_with($clean, 'storage/')) {
            $candidates[] = storage_path('app/public/'.substr($clean, strlen('storage/')));
        } else {
            $candidates[] = storage_path('app/public/'.$clean);
            $candidates[] = public_path('storage/'.$clean);
        }

        foreach (array_unique($candidates) as $path) {
            if ($path && is_file($path)) {
                return $path;
            }
        }

        return null;
    }

    private static function guessMimeType(string $path): string
    {
        return match (strtolower(pathinfo($path, PATHINFO_EXTENSION))) {
            'svg' => 'image/svg+xml',
            'jpg', 'jpeg' => 'image/jpeg',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            default => 'image/png',
        };
    }
}
