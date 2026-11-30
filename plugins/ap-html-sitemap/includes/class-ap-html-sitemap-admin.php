<?php
declare(strict_types=1);

class AP_Html_Sitemap_Admin {
    private static function esc(string $s): string {
        if (function_exists('ap_esc_html')) {
            return ap_esc_html($s);
        }
        return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    }

    private static function escAttr(string $s): string {
        if (function_exists('ap_esc_attr')) {
            return ap_esc_attr($s);
        }
        return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    }

    public static function render(AP_DB $db, array $errors = []): void {
        foreach ($errors as $err) {
            echo '<p class="ap-html-sitemap-error">' . self::esc($err) . '</p>';
        }

        $excludeIds = AP_Html_Sitemap_Store::get('exclude_ids', $db, '');
        $postLimit = AP_Html_Sitemap_Store::get('post_limit', $db, '10');
        $showPages = AP_Html_Sitemap_Store::get('show_pages', $db, '1');
        $showPosts = AP_Html_Sitemap_Store::get('show_posts', $db, '1');

        echo '<h1>HTML Sitemap Settings</h1>';
        echo '<form method="post">';
        echo '<input type="hidden" name="ap_action" value="html_sitemap_save">';

        echo '<p><label for="exclude_ids">Exclude IDs (comma separated):</label><br>';
        echo '<input type="text" id="exclude_ids" name="exclude_ids" value="' . self::escAttr(AP_Html_Sitemap_Kit::old('exclude_ids', $excludeIds)) . '"></p>';

        echo '<p><label for="post_limit">Post Limit (1-1000):</label><br>';
        echo '<input type="number" id="post_limit" name="post_limit" min="1" max="1000" value="' . self::escAttr(AP_Html_Sitemap_Kit::old('post_limit', $postLimit)) . '"></p>';

        // After a failed save show what was ticked (an unticked box is simply absent from the post).
        $failed = AP_Html_Sitemap_Kit::old('ap_action', '') !== '';
        $pagesOn = $failed ? AP_Html_Sitemap_Kit::old('show_pages', '') === '1' : $showPages === '1';
        $postsOn = $failed ? AP_Html_Sitemap_Kit::old('show_posts', '') === '1' : $showPosts === '1';
        echo '<p><label for="show_pages"><input type="checkbox" id="show_pages" name="show_pages" value="1"' . ($pagesOn ? ' checked' : '') . '> Show Pages</label></p>';
        echo '<p><label for="show_posts"><input type="checkbox" id="show_posts" name="show_posts" value="1"' . ($postsOn ? ' checked' : '') . '> Show Posts</label></p>';

        echo '<p><button type="submit">Save Settings</button></p>';
        echo '</form>';
    }

    public static function handle(array $post, AP_DB $db, bool $nonceOk): array {
        if (!$nonceOk) {
            return ['ok' => false, 'errors' => ['Security check failed.']];
        }

        $errors = [];
        $excludeIds = $post['exclude_ids'] ?? '';
        $postLimit = $post['post_limit'] ?? '';
        $showPages = isset($post['show_pages']) && $post['show_pages'] === '1' ? '1' : '0';
        $showPosts = isset($post['show_posts']) && $post['show_posts'] === '1' ? '1' : '0';

        if ($excludeIds !== '') {
            $parts = array_map('trim', explode(',', $excludeIds));
            foreach ($parts as $part) {
                if ($part !== '' && filter_var($part, FILTER_VALIDATE_INT) === false) {
                    $errors[] = 'exclude_ids contains non-integer tokens.';
                    break;
                }
            }
            $excludeIds = implode(',', array_filter($parts, fn($p) => $p !== ''));
        }

        $limitInt = filter_var($postLimit, FILTER_VALIDATE_INT);
        if ($limitInt === false || $limitInt < 1 || $limitInt > 1000) {
            $errors[] = 'post_limit must be between 1 and 1000.';
        }

        if (!empty($errors)) {
            return ['ok' => false, 'errors' => $errors];
        }

        AP_Html_Sitemap_Store::set('exclude_ids', $excludeIds, $db);
        AP_Html_Sitemap_Store::set('post_limit', (string) $limitInt, $db);
        AP_Html_Sitemap_Store::set('show_pages', $showPages, $db);
        AP_Html_Sitemap_Store::set('show_posts', $showPosts, $db);

        return ['ok' => true, 'errors' => []];
    }

    public static function page(): void {
        AP_Html_Sitemap_Kit::adminPage('ap-html-sitemap-save', [self::class, 'render'], [self::class, 'handle']);
    }
}
