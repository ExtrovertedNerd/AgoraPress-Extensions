<?php
declare(strict_types=1);

class AP_Llms_Txt_Hooks {

    public static function register(): bool {
        if (function_exists('ap_add_action')) {
            ap_add_action('ap_loaded', [self::class, 'onLoaded']);
        }
        if (function_exists('ap_register_admin_page')) {
            ap_register_admin_page(self::adminPage());
        }
        return true;
    }

    public static function adminPage(): array {
        return [
            'id' => 'ap-llms-txt',
            'parent' => 'settings',
            'title' => 'LLMs.txt',
            'menu' => 'LLMs.txt',
            'capability' => 'manage_options',
            'callback' => [AP_Llms_Txt_Admin::class, 'page'],
            'plugin' => 'ap-llms-txt/ap-llms-txt.php'
        ];
    }

    public static function onLoaded(): void {
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
        if ($path !== '/llms.txt') {
            return;
        }

        $db = function_exists('ap_db') ? ap_db() : null;
        if (!$db) {
            return;
        }

        $body = AP_Llms_Txt_Builder::serve($db);
        if ($body === null) {
            return;
        }

        header('Content-Type: text/plain; charset=utf-8');
        echo $body;
        exit;
    }
}
