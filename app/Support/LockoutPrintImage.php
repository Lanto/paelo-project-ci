<?php

declare(strict_types=1);

namespace App\Support;

class LockoutPrintImage
{
    private const JPEG_QUALITY = 75;

    /** @var array<string, string> */
    private static array $memory = [];

    public static function src(?string $value, int $max = 280): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (str_starts_with($value, 'data:image')) {
            return $value;
        }

        $resolved = self::resolvePath($value);
        if ($resolved === null) {
            return null;
        }

        $path = realpath($resolved) ?: $resolved;
        $max = max(1, $max);
        $key = self::cacheKey($path, $max);

        if (isset(self::$memory[$key])) {
            return self::$memory[$key];
        }

        $svg = self::isSvg($path);
        $cached = self::readCache($key, $svg);
        if ($cached !== null) {
            return self::$memory[$key] = $cached;
        }

        $encoded = $svg ? self::encodeSvg($path) : self::encodeRaster($path, $max);
        if ($encoded === null) {
            return null;
        }

        if ($encoded['bytes'] !== null) {
            self::writeCache($key, $svg, $encoded['bytes']);
        }

        return self::$memory[$key] = $encoded['uri'];
    }

    private static function cacheKey(string $path, int $max): string
    {
        $mtime = filemtime($path);
        $size = filesize($path);

        return hash('sha256', $path.'|'.$mtime.'|'.$size.'|'.$max);
    }

    private static function cacheDirectory(): string
    {
        return storage_path('app/lockout-print-thumbs');
    }

    private static function cachePath(string $key, bool $svg): string
    {
        return self::cacheDirectory().'/'.$key.($svg ? '.svg' : '.jpg');
    }

    private static function readCache(string $key, bool $svg): ?string
    {
        $path = self::cachePath($key, $svg);
        if (! is_file($path)) {
            return null;
        }

        $bytes = file_get_contents($path);
        if ($bytes === false || $bytes === '') {
            return null;
        }

        $mime = $svg ? 'image/svg+xml' : 'image/jpeg';

        return 'data:'.$mime.';base64,'.base64_encode($bytes);
    }

    private static function writeCache(string $key, bool $svg, string $bytes): void
    {
        $directory = self::cacheDirectory();
        if (! is_dir($directory) && ! mkdir($directory, 0775, true) && ! is_dir($directory)) {
            return;
        }

        if (! is_writable($directory)) {
            return;
        }

        // The thumbnail is already encoded in memory. A cache write must not abort the print.
        try {
            file_put_contents(self::cachePath($key, $svg), $bytes, LOCK_EX);
        } catch (\Throwable) {
            return;
        }
    }

    /**
     * @return array{bytes: string, uri: string}|null
     */
    private static function encodeSvg(string $path): ?array
    {
        $bytes = file_get_contents($path);
        if ($bytes === false) {
            return null;
        }

        return [
            'bytes' => $bytes,
            'uri' => 'data:image/svg+xml;base64,'.base64_encode($bytes),
        ];
    }

    /**
     * @return array{bytes: ?string, uri: string}|null
     */
    private static function encodeRaster(string $path, int $max): ?array
    {
        $jpeg = self::rasterToJpeg($path, $max);
        if ($jpeg !== null) {
            return [
                'bytes' => $jpeg,
                'uri' => 'data:image/jpeg;base64,'.base64_encode($jpeg),
            ];
        }

        $bytes = file_get_contents($path);
        if ($bytes === false) {
            return null;
        }

        $mime = mime_content_type($path) ?: self::guessMimeType($path);

        return [
            'bytes' => null,
            'uri' => 'data:'.$mime.';base64,'.base64_encode($bytes),
        ];
    }

    private static function rasterToJpeg(string $path, int $max): ?string
    {
        $contents = file_get_contents($path);
        if ($contents === false || $contents === '') {
            return null;
        }

        $source = imagecreatefromstring($contents);
        if ($source === false) {
            return null;
        }

        $width = imagesx($source);
        $height = imagesy($source);
        if ($width < 1 || $height < 1) {
            imagedestroy($source);

            return null;
        }

        $longest = max($width, $height);
        $scale = $longest > $max ? $max / $longest : 1.0;
        $targetWidth = max(1, (int) round($width * $scale));
        $targetHeight = max(1, (int) round($height * $scale));

        $canvas = imagecreatetruecolor($targetWidth, $targetHeight);
        if ($canvas === false) {
            imagedestroy($source);

            return null;
        }

        $white = imagecolorallocate($canvas, 255, 255, 255);
        imagefilledrectangle($canvas, 0, 0, $targetWidth - 1, $targetHeight - 1, $white);
        imagealphablending($canvas, true);
        imagecopyresampled(
            $canvas,
            $source,
            0,
            0,
            0,
            0,
            $targetWidth,
            $targetHeight,
            $width,
            $height
        );

        ob_start();
        $written = imagejpeg($canvas, null, self::JPEG_QUALITY);
        $jpeg = ob_get_clean();

        imagedestroy($source);
        imagedestroy($canvas);

        if ($written !== true || ! is_string($jpeg) || $jpeg === '') {
            return null;
        }

        return $jpeg;
    }

    private static function isSvg(string $path): bool
    {
        if (strtolower(pathinfo($path, PATHINFO_EXTENSION)) === 'svg') {
            return true;
        }

        return mime_content_type($path) === 'image/svg+xml';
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
