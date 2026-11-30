<?php
declare(strict_types=1);

class AP_Ai_Crawler_Control_Hooks {
    public static function register(): bool {
        ap_add_filter('ap_robots_txt', [self::class, 'robots']);
        if (function_exists('ap_register_admin_page')) {
            ap_register_admin_page(self::adminPage());
        }
        return true;
    }

    public static function adminPage(): array {
        return [
            'id' => 'ap-ai-crawler-control',
            'parent' => 'settings',
            'title' => 'AI Crawler Control',
            'menu' => 'AI Crawler Control',
            'capability' => 'manage_options',
            'callback' => [AP_Ai_Crawler_Control_Admin::class, 'page'],
            'plugin' => 'ap-ai-crawler-control/ap-ai-crawler-control.php',
        ];
    }

    public static function robots(string $txt, $unused = null): string {
        if (!function_exists('ap_db')) {
            return $txt;
        }
        $db = ap_db();
        if (!$db) {
            return $txt;
        }
        return AP_Ai_Crawler_Control_Rules::append($txt, $db);
    }
}
