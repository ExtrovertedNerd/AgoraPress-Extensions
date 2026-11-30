<?php
declare(strict_types=1);

class AP_Verification_Meta_Hooks {

    public static function register(): bool {
        if (function_exists('ap_add_action')) {
            ap_add_action('ap_head', [AP_Verification_Meta_Head::class, 'output']);
        }
        if (function_exists('ap_register_admin_page')) {
            ap_register_admin_page(self::adminPage());
        }
        return true;
    }

    public static function adminPage(): array {
        return [
            'id' => 'ap-verification-meta',
            'parent' => 'settings',
            'title' => 'Site Verification',
            'menu' => 'Site Verification',
            'capability' => 'manage_options',
            'callback' => [AP_Verification_Meta_Admin::class, 'page'],
            'plugin' => 'ap-verification-meta/ap-verification-meta.php',
        ];
    }
}
