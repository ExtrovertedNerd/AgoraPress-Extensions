<?php
declare(strict_types=1);

class AP_Ads_Txt_Hooks {
    public static function register(): bool {
        ap_add_action('ap_loaded', [self::class, 'onLoaded']);
        if (function_exists('ap_register_admin_page')) {
            ap_register_admin_page(self::adminPage());
        }
        return true;
    }

    public static function adminPage(): array {
        return [
            'id' => 'ap-ads-txt',
            'parent' => 'settings',
            'title' => 'Ads.txt Manager',
            'menu' => 'Ads.txt Manager',
            'capability' => 'manage_options',
            'callback' => [AP_Ads_Txt_Admin::class, 'page'],
            'plugin' => 'ap-ads-txt/ap-ads-txt.php',
        ];
    }

    /** The text to serve for a request path, or null when this plugin has nothing to say (core then handles the URL). */
    public static function response(string $path, AP_DB $db): ?string {
        if ($path !== '/ads.txt' && $path !== '/app-ads.txt') {
            return null;
        }
        $body = AP_Ads_Txt_Lines::body($path === '/ads.txt' ? 'ads' : 'app_ads', $db);

        return $body === '' ? null : $body;
    }

    public static function onLoaded(): void {
        $uri = $_SERVER['REQUEST_URI'] ?? '';
        $path = parse_url($uri, PHP_URL_PATH) ?? '';
        if ($path !== '/ads.txt' && $path !== '/app-ads.txt') {
            return;
        }
        $db = function_exists('ap_db') ? ap_db() : null;
        $body = $db ? self::response($path, $db) : null;
        if ($body === null) {
            return;
        }

        header('Content-Type: text/plain; charset=utf-8');
        header('X-Content-Type-Options: nosniff');
        echo $body;
        exit;
    }
}
