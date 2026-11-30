<?php
declare(strict_types=1);

class AP_Cache_Headers_Rules
{
    /** Paths that are never shared-cached: the admin area and the installer (login forms carry nonces and redirects). */
    private static function private_path(string $path): bool
    {
        foreach (['/ap-admin', '/install'] as $prefix) {
            if ($path === $prefix || str_starts_with($path, $prefix . '/')) {
                return true;
            }
        }

        return false;
    }

    public static function header(string $path, bool $loggedIn, int $maxAge, int $swr, array $noCachePaths, string $method = 'GET', int $status = 200, bool $setsCookie = false): string
    {
        if ($loggedIn) {
            return 'private, no-cache';
        }

        $qPos = strpos($path, '?');
        $query = $qPos === false ? '' : substr($path, $qPos + 1);
        $path = $qPos === false ? $path : substr($path, 0, $qPos);
        if (str_contains($query, 'preview=')) {
            return 'no-store';
        }

        // Never public: admin area, installer, writes, anything that is not a plain 200, searches, responses that set a cookie.
        $method = strtoupper($method);
        parse_str($query, $qv);
        if (self::private_path($path) || ($method !== 'GET' && $method !== 'HEAD') || $status !== 200 || $setsCookie || isset($qv['s'])) {
            return 'no-store';
        }

        foreach ($noCachePaths as $prefix) {
            $len = strlen($prefix);
            if (strlen($path) >= $len && substr($path, 0, $len) === $prefix) {
                if (strlen($path) === $len || $path[$len] === '/') {
                    return 'no-store';
                }
            }
        }

        if ($maxAge <= 0) {
            return 'no-cache';
        }

        $header = 'public, max-age=' . $maxAge;
        if ($swr > 0) {
            $header .= ', stale-while-revalidate=' . $swr;
        }
        return $header;
    }

    public static function headers(array $existing, string $value): array
    {
        foreach ($existing as $key => $_) {
            if (strcasecmp($key, 'Cache-Control') === 0) {
                return $existing;
            }
        }
        $existing['Cache-Control'] = $value;
        return $existing;
    }
}
