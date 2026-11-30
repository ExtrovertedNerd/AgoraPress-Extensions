<?php
declare(strict_types=1);

class AP_Post_Summary_Hooks
{
    public static function register(): bool
    {
        if (function_exists('ap_add_filter')) {
            ap_add_filter('ap_the_content', [self::class, 'content'], 10, 2);
        }
        if (function_exists('ap_add_action')) {
            ap_add_action('ap_post_deleted', [self::class, 'deleted']);
        }
        if (function_exists('ap_register_admin_page')) {
            ap_register_admin_page(self::adminPage());
        }
        return true;
    }

    public static function adminPage(): array
    {
        return [
            'id' => 'ap-post-summary',
            'parent' => 'settings',
            'title' => 'Key Takeaways',
            'menu' => 'Key Takeaways',
            'capability' => 'manage_options',
            'callback' => [AP_Post_Summary_Admin::class, 'page'],
            'plugin' => 'ap-post-summary/ap-post-summary.php',
        ];
    }

    public static function content(string $html, mixed $post = null): string
    {
        // Core passes the post the content belongs to as the second filter argument (AP_Post or id), else the main query's post.
        $postId = $post instanceof AP_Post ? (int) $post->ID : (is_int($post) ? $post : 0);
        if ($postId < 1 && AP_Post_Summary_Kit::isSingular()) {
            $postId = AP_Post_Summary_Kit::currentPostId();
        }
        if ($postId < 1) {
            return $html;
        }
        if (!function_exists('ap_db')) {
            return $html;
        }
        $db = ap_db();
        if (!$db) {
            return $html;
        }
        return AP_Post_Summary_Box::render((int) $postId, $db) . $html;
    }

    public static function deleted(int $postId): void
    {
        if (!function_exists('ap_db')) {
            return;
        }
        $db = ap_db();
        if (!$db) {
            return;
        }
        AP_Post_Summary_Store::delete($postId, $db);
    }
}
