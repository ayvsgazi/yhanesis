<?php
declare(strict_types=1);

namespace App\Core;

final class App
{
    private static string $basePath = '';

    public static function init(string $basePath): void
    {
        self::$basePath = rtrim($basePath, '/');
        if (self::$basePath === '/') {
            self::$basePath = '';
        }
    }

    public static function basePath(): string
    {
        return self::$basePath;
    }

    public static function url(string $path = ''): string
    {
        if ($path === '') {
            $path = '/';
        }
        if (preg_match('~^https?://~i', $path)) {
            return $path;
        }

        if ($path[0] !== '/') {
            $path = '/' . $path;
        }

        // If caller already provided a base-prefixed URL, don't double-prefix.
        if (self::$basePath !== '') {
            if ($path === self::$basePath || str_starts_with($path, self::$basePath . '/') || str_starts_with($path, self::$basePath . '?')) {
                return $path;
            }
        }

        return self::$basePath . $path;
    }
}
