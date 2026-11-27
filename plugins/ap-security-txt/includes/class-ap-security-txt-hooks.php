<?php
declare(strict_types=1);

class AP_Security_Txt_Hooks
{
    public static function register(): bool
    {
        if (function_exists('ap_add_action')) {
            ap_add_action('ap_loaded', [self::class, 'onLoaded']);
        }
        if (function_exists('ap_register_admin_page')) {
            ap_register_admin_page(self::adminPage());
        }
        return true;
    }

    public static function adminPage(): array
    {
        return [
            'id' => 'ap-security-txt',
            'parent' => 'settings',
            'title' => 'Security.txt',
            'menu' => 'Security.txt',
            'capability' => 'manage_options',
            'callback' => [AP_Security_Txt_Admin::class, 'page'],
            'plugin' => 'ap-security-txt/ap-security-txt.php',
        ];
    }

    public static function onLoaded(): void
    {
        $uri = $_SERVER['REQUEST_URI'] ?? '';
        $path = parse_url($uri, PHP_URL_PATH) ?? '';
        if ($path !== '/.well-known/security.txt') {
            return;
        }

        $db = null;
        if (function_exists('ap_db')) {
            $db = ap_db();
        }
        if (!$db) {
            return;
        }

        $body = AP_Security_Txt_Body::build($db);
        if ($body === '') {
            return;
        }

        header('Content-Type: text/plain; charset=utf-8');
        echo $body;
        exit;
    }
}
