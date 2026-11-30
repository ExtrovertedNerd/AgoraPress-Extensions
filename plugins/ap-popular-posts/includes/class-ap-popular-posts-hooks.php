<?php
declare(strict_types=1);

class AP_Popular_Posts_Hooks {
    public static function register(): bool {
        if (!function_exists('ap_add_action')) {
            return true;
        }

        ap_add_action('ap_footer', [self::class, 'footer']);
        ap_add_action('ap_post_deleted', [self::class, 'deleted']);
        ap_add_shortcode('popular_posts', [AP_Popular_Posts_List::class, 'shortcode']);

        if (function_exists('ap_register_admin_page')) {
            ap_register_admin_page(self::adminPage());
        }

        return true;
    }

    public static function adminPage(): array {
        return [
            'id' => 'ap-popular-posts',
            'parent' => 'settings',
            'title' => 'Popular Posts',
            'menu' => 'Popular Posts',
            'capability' => 'manage_options',
            'callback' => [AP_Popular_Posts_Admin::class, 'page'],
            'plugin' => 'ap-popular-posts/ap-popular-posts.php',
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
        if (AP_Popular_Posts_Kit::isSingle()) {
            $postId = AP_Popular_Posts_Kit::currentPostId();
            $current = AP_Popular_Posts_Kit::currentPost();
            $public = $current !== null && $current->post_status === 'publish' && (string) ($current->post_password ?? '') === '';
            $skipUser = AP_Popular_Posts_Kit::currentUserId() > 0
                && AP_Popular_Posts_Store::getSetting('count_logged_in', $db, '0') !== '1';
            if ($postId > 0 && $public && !$skipUser && !AP_Popular_Posts_Ranker::isBot($_SERVER['HTTP_USER_AGENT'] ?? '')) {
                $ip = function_exists('ap_client_ip') ? ap_client_ip() : (string) ($_SERVER['REMOTE_ADDR'] ?? '');
                $visitor = substr(hash('sha256', $ip . '|' . (string) ($_SERVER['HTTP_USER_AGENT'] ?? '')), 0, 32);
                if (!AP_Popular_Posts_Store::seen($visitor, $postId, time(), $db)) {
                    AP_Popular_Posts_Store::hit($postId, gmdate('Y-m-d'), $db);
                    AP_Popular_Posts_Store::maybePrune(gmdate('Y-m-d'), $db);
                }
            }
        }
    }

    public static function deleted(int $postId): void {
        if (!function_exists('ap_db')) {
            return;
        }
        $db = ap_db();
        if ($db !== null) {
            AP_Popular_Posts_Store::deletePost($postId, $db);
        }
    }
}
