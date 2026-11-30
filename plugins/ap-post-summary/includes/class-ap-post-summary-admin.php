<?php
declare(strict_types=1);

class AP_Post_Summary_Admin
{
    public static function render(AP_DB $db, array $errors = []): void
    {
        $esc = function_exists('ap_esc_html') ? 'ap_esc_html' : static function($s) {
            return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
        };

        foreach ($errors as $err) {
            echo '<p class="ap-post-summary-error">' . $esc($err) . '</p>';
        }

        echo '<h1>Key Takeaways</h1>';
        echo '<form method="post">';
        echo '<input type="hidden" name="ap_action" value="post_summary_save">';

        echo '<label for="post_id">Post ID</label>';
        echo '<input type="number" id="post_id" name="post_id" value="' . $esc(AP_Post_Summary_Kit::old('post_id', '')) . '">';
        echo '<label for="heading">Heading</label>';
        echo '<input type="text" id="heading" name="heading" value="' . $esc(AP_Post_Summary_Kit::old('heading', '')) . '">';
        echo '<label for="points">Points</label>';
        echo '<textarea id="points" name="points">' . $esc(AP_Post_Summary_Kit::old('points', '')) . '</textarea>';

        echo '<button type="submit">Save</button>';
        echo '</form>';
    }

    public static function page(): void
    {
        AP_Post_Summary_Kit::adminPage('ap-post-summary-save', [self::class, 'render'], [self::class, 'handle']);
    }

    public static function handle(array $post, AP_DB $db, bool $nonceOk): array
    {
        if (!$nonceOk) {
            return ['ok' => false, 'errors' => ['Security check failed.']];
        }

        $rawId = is_string($post['post_id'] ?? null) ? trim($post['post_id']) : '';
        $postId = preg_match('/^\d{1,10}$/', $rawId) === 1 ? (int) $rawId : 0;
        $heading = is_string($post['heading'] ?? null) ? $post['heading'] : '';
        $points = is_string($post['points'] ?? null) ? $post['points'] : '';

        $errors = AP_Post_Summary_Rules::validate($postId, $points, $heading);
        // The post must exist (QA AP-104).
        if ($postId > 0 && (!function_exists('ap_get_post') || ap_get_post($postId, $db) === null)) {
            $errors[] = 'No post with that ID.';
        }
        if (!empty($errors)) {
            return ['ok' => false, 'errors' => $errors];
        }

        AP_Post_Summary_Store::save($postId, $points, $heading, $db);
        return ['ok' => true, 'errors' => []];
    }
}
