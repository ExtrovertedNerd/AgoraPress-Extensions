<?php
declare(strict_types=1);

class AP_Html_Sitemap_Hooks {
    public static function register(): bool {
        ap_add_shortcode('html_sitemap', [AP_Html_Sitemap_Html::class, 'shortcode']);
        
        if (function_exists('ap_register_admin_page')) {
            ap_register_admin_page(self::adminPage());
        }
        
        return true;
    }

    public static function adminPage(): array {
        return [
            'id' => 'ap-html-sitemap',
            'parent' => 'settings',
            'title' => 'HTML Sitemap',
            'menu' => 'HTML Sitemap',
            'capability' => 'manage_options',
            'callback' => [AP_Html_Sitemap_Admin::class, 'page'],
            'plugin' => 'ap-html-sitemap/ap-html-sitemap.php'
        ];
    }
}
