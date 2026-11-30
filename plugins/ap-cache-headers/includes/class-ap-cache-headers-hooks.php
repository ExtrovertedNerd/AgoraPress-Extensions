<?php
declare(strict_types=1);

class AP_Cache_Headers_Hooks
{
    public static function register(): bool
    {
        if (function_exists('ap_add_filter')) {
            ap_add_filter('ap_security_headers', [self::class, 'headers']);
        }
        if (function_exists('ap_register_admin_page')) {
            ap_register_admin_page(self::adminPage());
        }
        return true;
    }

    public static function adminPage(): array
    {
        return [
            'id' => 'ap-cache-headers',
            'parent' => 'settings',
            'title' => 'Cache Headers',
            'menu' => 'Cache Headers',
            'capability' => 'manage_options',
            'callback' => [AP_Cache_Headers_Admin::class, 'page'],
            'plugin' => 'ap-cache-headers/ap-cache-headers.php',
        ];
    }

    public static function headers(array $headers): array
    {
        if (!function_exists('ap_db')) {
            return $headers;
        }
        $db = ap_db();
        if (!$db) {
            return $headers;
        }

        $maxAge = (int) AP_Cache_Headers_Store::get('guest_max_age', $db, '0');
        $swr = (int) AP_Cache_Headers_Store::get('stale_while_revalidate', $db, '0');
        $noCachePathsStr = AP_Cache_Headers_Store::get('no_cache_paths', $db, '');
        $noCachePaths = array_filter(array_map('trim', explode("\n", $noCachePathsStr)));

        $path = $_SERVER['REQUEST_URI'] ?? '/';
        $loggedIn = function_exists('ap_is_user_logged_in') ? ap_is_user_logged_in() : false;

        $setsCookie = false;
        foreach (headers_list() as $sent) {
            if (stripos($sent, 'Set-Cookie:') === 0) {
                $setsCookie = true;
            }
        }
        $status = http_response_code();
        $headerVal = AP_Cache_Headers_Rules::header($path, $loggedIn, $maxAge, $swr, $noCachePaths,
            (string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'), is_int($status) ? $status : 200, $setsCookie);
        return AP_Cache_Headers_Rules::headers($headers, $headerVal);
    }
}
