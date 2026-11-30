<?php
declare(strict_types=1);

class AP_Email_Obfuscate_Hooks
{
    public static function register(): bool
    {
        ap_add_filter('ap_the_content', [self::class, 'content']);
        ap_add_filter('ap_open_graph_meta', [self::class, 'meta'], 10, 1);

        if (function_exists('ap_register_admin_page')) {
            ap_register_admin_page(self::adminPage());
        }

        return true;
    }

    public static function adminPage(): array
    {
        return [
            'id' => 'ap-email-obfuscate',
            'parent' => 'settings',
            'title' => 'Email Obfuscator',
            'menu' => 'Email Obfuscator',
            'capability' => 'manage_options',
            'callback' => [AP_Email_Obfuscate_Admin::class, 'page'],
            'plugin' => 'ap-email-obfuscate/ap-email-obfuscate.php',
        ];
    }

    public static function content(string $html): string
    {
        if (!function_exists('ap_db')) {
            return $html;
        }
        $db = ap_db();
        if (!$db) {
            return $html;
        }
        return AP_Email_Obfuscate_Filter::apply($html, $db);
    }

    public static function meta(array $meta): array
    {
        if (!function_exists('ap_db')) {
            return $meta;
        }
        $db = ap_db();

        return $db ? AP_Email_Obfuscate_Filter::meta($meta, $db) : $meta;
    }
}
