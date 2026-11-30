<?php
declare(strict_types=1);

class AP_Chat_Button_Hooks {
    public static function register(): bool {
        ap_add_action('ap_footer', [self::class, 'footer']);
        if (function_exists('ap_register_admin_page')) {
            ap_register_admin_page(self::adminPage());
        }
        return true;
    }

    public static function adminPage(): array {
        return [
            'id' => 'ap-chat-button',
            'parent' => 'settings',
            'title' => 'Chat Button',
            'menu' => 'Chat Button',
            'capability' => 'manage_options',
            'callback' => [AP_Chat_Button_Admin::class, 'page'],
            'plugin' => 'ap-chat-button/ap-chat-button.php'
        ];
    }

    public static function footer(): void {
        if (!function_exists('ap_db')) {
            return;
        }
        $db = ap_db();
        if ($db === null) {
            return;
        }
        $path = AP_Chat_Button_Kit::currentPath();
        $q = function_exists('ap_query') ? ap_query() : null;
        $isHome = $q === null || $q->is_home === true || $q->is_front_page === true;
        echo AP_Chat_Button_Button::render($db, $path, $isHome);
    }
}
