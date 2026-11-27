<?php
declare(strict_types=1);

class AP_Callouts_Hooks
{
    public static function register(): bool
    {
        AP_Callouts_Kit::style(dirname(__DIR__) . '/ap-callouts.php', 'ap-callouts', 'assets/css/ap-callouts.css', defined('AP_CALLOUTS_VERSION') ? (string) AP_CALLOUTS_VERSION : '0');
        ap_add_shortcode('callout', [AP_Callouts_Html::class, 'shortcode']);
        if (function_exists('ap_register_admin_page')) {
            ap_register_admin_page(self::adminPage());
        }
        return true;
    }

    public static function adminPage(): array
    {
        return [
            'id' => 'ap-callouts',
            'parent' => 'settings',
            'title' => 'Callout Boxes',
            'menu' => 'Callout Boxes',
            'capability' => 'manage_options',
            'callback' => [AP_Callouts_Admin::class, 'page'],
            'plugin' => 'ap-callouts/ap-callouts.php'
        ];
    }
}
