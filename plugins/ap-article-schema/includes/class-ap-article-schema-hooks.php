<?php
declare(strict_types=1);

class AP_Article_Schema_Hooks {
    public static function register(): bool {
        if (function_exists('ap_add_action')) {
            ap_add_action('ap_head', [self::class, 'head']);
        }
        if (function_exists('ap_register_admin_page')) {
            ap_register_admin_page(self::adminPage());
        }
        return true;
    }

    public static function adminPage(): array {
        return [
            'id' => 'ap-article-schema',
            'parent' => 'settings',
            'title' => 'Article Schema',
            'menu' => 'Article Schema',
            'capability' => 'manage_options',
            'callback' => [AP_Article_Schema_Admin::class, 'page'],
            'plugin' => 'ap-article-schema/ap-article-schema.php',
        ];
    }

    /** The published post being viewed on a single-post page, or null (home, archives, pages, search, 404). */
    public static function currentPost(): ?AP_Post {
        if (!function_exists('ap_query')) {
            return null;
        }
        $q = ap_query();
        if (!$q->is_single || $q->is_page || $q->is_404) {
            return null;
        }
        $post = $q->post ?? ($q->posts[0] ?? null);
        if (!$post instanceof AP_Post || $post->post_type !== 'post' || $post->post_status !== 'publish' || $post->post_password !== '') {
            return null;
        }
        return $post;
    }

    /** Map an AP_Post (post_title, post_date_gmt, ...) to the array the builder reads. */
    public static function postData(AP_Post $post, ?AP_DB $db = null): array {
        $gmt = static function (string $v): string {
            return ($v === '' || str_starts_with($v, '0000')) ? '' : $v . ' UTC';
        };
        $excerpt = trim(preg_replace('/\s+/', ' ', strip_tags((string) ($post->post_excerpt ?? ''))) ?? '');
        $data = [
            'title' => (string) ($post->post_title ?? ''),
            'url' => function_exists('ap_get_permalink') ? (string) ap_get_permalink($post, $db) : '',
            'published' => $gmt((string) ($post->post_date_gmt ?? '')),
            'modified' => $gmt((string) ($post->post_modified_gmt ?? '')),
            'author' => function_exists('ap_get_the_author') ? ap_get_the_author($post, $db) : '',
            'excerpt' => mb_substr($excerpt, 0, 300),
        ];
        return array_filter($data, static fn($v) => $v !== '');
    }

    public static function head(): void {
        $post = self::currentPost();
        if ($post === null || !function_exists('ap_db')) {
            return;
        }
        $db = ap_db();
        if (!$db) {
            return;
        }
        echo AP_Article_Schema_Head::html(self::postData($post, $db), $db);
    }
}
