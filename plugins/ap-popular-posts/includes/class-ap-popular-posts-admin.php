<?php
declare(strict_types=1);

class AP_Popular_Posts_Admin {
    public static function render(AP_DB $db, array $errors = []): void {
        $escHtml = function_exists('ap_esc_html') ? 'ap_esc_html' : function($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); };
        $escAttr = function_exists('ap_esc_attr') ? 'ap_esc_attr' : function($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); };

        foreach ($errors as $err) {
            echo '<p class="ap-popular-posts-error">' . $escHtml($err) . '</p>';
        }

        echo '<h2>' . $escHtml('Popular Posts Settings') . '</h2>';
        echo '<form method="post">';
        echo '<input type="hidden" name="ap_action" value="popular_posts_save">';

        $settings = [];
        $res = $db->query("SELECT name, setting_value FROM " . $db->table('popular_posts_settings'));
        if ($res !== false) {
            foreach ($res as $row) {
                $settings[$row->name] = $row->setting_value;
            }
        }

        $days = AP_Popular_Posts_Kit::old('default_days', $settings['default_days'] ?? '7');
        $limit = AP_Popular_Posts_Kit::old('default_limit', $settings['default_limit'] ?? '5');
        // After a failed save show what was posted: an unticked box is simply missing from the POST (QA AP-101).
        $posted = AP_Popular_Posts_Kit::old('ap_action', '') !== '';
        $showViews = $posted ? AP_Popular_Posts_Kit::old('show_views', '0') === '1' : ($settings['show_views'] ?? '1') === '1';
        $countLoggedIn = $posted ? AP_Popular_Posts_Kit::old('count_logged_in', '0') === '1' : ($settings['count_logged_in'] ?? '0') === '1';

        echo '<p><label for="default_days">Default Days: </label>';
        echo '<input type="number" id="default_days" name="default_days" value="' . $escAttr($days) . '" min="1" max="365"></p>';

        echo '<p><label for="default_limit">Default Limit: </label>';
        echo '<input type="number" id="default_limit" name="default_limit" value="' . $escAttr($limit) . '" min="1" max="50"></p>';

        echo '<p><label for="show_views"><input type="checkbox" id="show_views" name="show_views" value="1"' . ($showViews ? ' checked' : '') . '> Show Views</label></p>';

        echo '<p><label for="count_logged_in"><input type="checkbox" id="count_logged_in" name="count_logged_in" value="1"' . ($countLoggedIn ? ' checked' : '') . '> Count Logged In Users</label></p>';

        echo '<p><button type="submit">Save Changes</button></p>';
        echo '</form>';
    }

    public static function handle(array $post, AP_DB $db, bool $nonceOk): array {
        if (!$nonceOk) {
            return ['ok' => false, 'errors' => ['Security check failed.']];
        }

        $errors = [];
        // Whole numbers only: 2.5 and 7abc are refused, not cut to 2 and 7 (QA AP-100).
        $rawDays = is_string($post['default_days'] ?? null) ? trim($post['default_days']) : '';
        $rawLimit = is_string($post['default_limit'] ?? null) ? trim($post['default_limit']) : '';
        $days = preg_match('/^\d{1,4}$/', $rawDays) === 1 ? (int) $rawDays : 0;
        $limit = preg_match('/^\d{1,4}$/', $rawLimit) === 1 ? (int) $rawLimit : 0;

        if ($days < 1 || $days > 365) {
            $errors[] = 'Default days must be between 1 and 365.';
        }
        if ($limit < 1 || $limit > 50) {
            $errors[] = 'Default limit must be between 1 and 50.';
        }

        if (!empty($errors)) {
            return ['ok' => false, 'errors' => $errors];
        }

        $showViews = isset($post['show_views']) && $post['show_views'] === '1' ? '1' : '0';
        $countLoggedIn = isset($post['count_logged_in']) && $post['count_logged_in'] === '1' ? '1' : '0';

        AP_Popular_Posts_Store::setSetting('default_days', (string)$days, $db);
        AP_Popular_Posts_Store::setSetting('default_limit', (string)$limit, $db);
        AP_Popular_Posts_Store::setSetting('show_views', $showViews, $db);
        AP_Popular_Posts_Store::setSetting('count_logged_in', $countLoggedIn, $db);

        return ['ok' => true, 'errors' => []];
    }

    public static function page(): void {
        AP_Popular_Posts_Kit::adminPage('ap-popular-posts-save', [self::class, 'render'], [self::class, 'handle']);
    }
}
