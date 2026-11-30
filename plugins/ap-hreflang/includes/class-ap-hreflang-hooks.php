<?php
declare(strict_types=1);

class AP_Hreflang_Hooks {
    public static function register(): bool {
        ap_add_action('ap_head', [self::class, 'head']);
        ap_add_action('ap_post_deleted', [self::class, 'deleted']);

        if (function_exists('ap_register_admin_page')) {
            ap_register_admin_page(self::adminPage());
        }

        return true;
    }

    public static function adminPage(): array {
        return [
            'id' => 'ap-hreflang',
            'parent' => 'settings',
            'title' => 'Hreflang',
            'menu' => 'Hreflang',
            'capability' => 'manage_options',
            'callback' => [AP_Hreflang_Admin::class, 'page'],
            'plugin' => 'ap-hreflang/ap-hreflang.php',
        ];
    }

    public static function head(): void {
        if (!function_exists('ap_db') || !AP_Hreflang_Kit::isSingular()) {
            return;
        }
        $postId = AP_Hreflang_Kit::currentPostId();
        if (!$postId) {
            return;
        }
        $db = ap_db();
        // Only published, unprotected posts are advertised as alternates (a draft translation must not leak its URL).
        $permalink = static function (int $id) use ($db): string {
            $p = function_exists('ap_get_post') ? ap_get_post($id, $db) : null;
            if (!$p instanceof AP_Post || $p->post_status !== 'publish' || (string) ($p->post_password ?? '') !== '') {
                return '';
            }
            return (string) ap_get_permalink($p, $db);
        };
        echo AP_Hreflang_Head::html(AP_Hreflang_Groups::alternates($postId, $db, $permalink));
    }

    public static function deleted(int $postId): void {
        if (!function_exists('ap_db')) {
            return;
        }
        AP_Hreflang_Store::unlink($postId, ap_db());
    }
}
