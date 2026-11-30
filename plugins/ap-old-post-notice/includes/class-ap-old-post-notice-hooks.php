<?php
declare(strict_types=1);

class AP_Old_Post_Notice_Hooks
{
    public static function register(): bool
    {
        if (function_exists('ap_add_filter')) {
            ap_add_filter('ap_the_content', [self::class, 'content'], 10, 2);
        }

        if (function_exists('ap_register_admin_page')) {
            ap_register_admin_page(self::adminPage());
        }

        return true;
    }

    public static function adminPage(): array
    {
        return [
            'id' => 'ap-old-post-notice',
            'parent' => 'settings',
            'title' => 'Old Post Notice',
            'menu' => 'Old Post Notice',
            'capability' => 'manage_options',
            'callback' => [AP_Old_Post_Notice_Admin::class, 'page'],
            'plugin' => 'ap-old-post-notice/ap-old-post-notice.php',
        ];
    }

    /** The post this content belongs to: the filter's 2nd argument (AP_Post or id), else the current post of the main query. */
    public static function resolvePost(mixed $post): ?AP_Post
    {
        if (is_int($post) && $post > 0 && function_exists('ap_get_post')) {
            $post = ap_get_post($post);
        }
        if (!$post instanceof AP_Post) {
            $post = $GLOBALS['ap_post'] ?? (function_exists('ap_query') ? ap_query()->post : null);
        }

        return $post instanceof AP_Post ? $post : null;
    }

    public static function content(string $html, mixed $post = null): string
    {
        $post = self::resolvePost($post);
        if ($post === null || $post->post_type !== 'post' || $post->post_status !== 'publish') {
            return $html;
        }
        if (function_exists('ap_query') && !ap_query()->is_single) {
            return $html;
        }
        $published = $post->post_date_gmt;
        if ($published === '' || str_starts_with($published, '0000') || !function_exists('ap_db')) {
            return $html;
        }

        return AP_Old_Post_Notice_Box::apply($html, $published . ' UTC', ap_db());
    }
}
