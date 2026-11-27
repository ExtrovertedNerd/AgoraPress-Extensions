<?php
declare(strict_types=1);

class AP_Buttons_Hooks {
    public static function register(): bool {
        AP_Buttons_Kit::style(dirname(__DIR__) . '/ap-buttons.php', 'ap-buttons', 'assets/css/ap-buttons.css', defined('AP_BUTTONS_VERSION') ? (string) AP_BUTTONS_VERSION : '0');

        if (function_exists('ap_add_shortcode')) {
            ap_add_shortcode('button', [AP_Buttons_Html::class, 'shortcode']);
        }
        if (function_exists('ap_register_admin_page')) {
            ap_register_admin_page(self::adminPage());
        }
        return true;
    }

    public static function adminPage(): array {
        return [
            'id' => 'ap-buttons',
            'parent' => 'settings',
            'title' => 'Buttons',
            'menu' => 'Buttons',
            'capability' => 'manage_options',
            'callback' => [AP_Buttons_Admin::class, 'page'],
            'plugin' => 'ap-buttons/ap-buttons.php'
        ];
    }
}
