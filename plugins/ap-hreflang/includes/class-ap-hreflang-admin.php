<?php
declare(strict_types=1);

class AP_Hreflang_Admin {
    public static function handle(array $post, AP_DB $db, bool $nonceOk): array {
        if (!$nonceOk) {
            return ['ok' => false, 'errors' => ['Security check failed.']];
        }

        $errors = [];
        $postId = filter_var($post['post_id'] ?? '', FILTER_VALIDATE_INT);
        if ($postId === false || $postId <= 0) {
            $errors[] = 'Invalid post ID.';
        } elseif (!AP_Hreflang_Store::postExists($postId, $db)) {
            $errors[] = 'No post with that ID.';
        }

        $lang = is_string($post['lang'] ?? null) ? $post['lang'] : '';
        if (!AP_Hreflang_Groups::validLang($lang)) {
            $errors[] = 'Invalid language code.';
        }

        // An empty group id means "start a new group". Anything else must be an existing group (QA AP-103).
        $rawGroup = is_string($post['group_id'] ?? null) ? trim($post['group_id']) : '';
        $groupId = 0;
        if ($rawGroup !== '') {
            $groupId = filter_var($rawGroup, FILTER_VALIDATE_INT);
            if ($groupId === false || $groupId <= 0 || !AP_Hreflang_Store::groupExists($groupId, $db)) {
                $errors[] = 'No group with that ID.';
            }
        }

        if (!empty($errors)) {
            return ['ok' => false, 'errors' => $errors];
        }

        $created = false;
        if ($groupId === 0) {
            $groupId = AP_Hreflang_Store::newGroup($db);
            if ($groupId === false) {
                return ['ok' => false, 'errors' => ['Failed to create group.']];
            }
            $created = true;
        }

        $ok = AP_Hreflang_Store::link($groupId, $postId, $lang, $db);
        if (!$ok) {
            if ($created) {
                AP_Hreflang_Store::deleteGroup($groupId, $db);
            }
            return ['ok' => false, 'errors' => ['Language already used in this group.']];
        }

        return ['ok' => true, 'errors' => []];
    }

    public static function render(AP_DB $db, array $errors = []): void {
        echo '<h1>Hreflang Settings</h1>';

        foreach ($errors as $error) {
            $safe = function_exists('ap_esc_html') ? ap_esc_html($error) : htmlspecialchars($error, ENT_QUOTES, 'UTF-8');
            echo '<p class="ap-hreflang-error">' . $safe . '</p>';
        }

        $esc = function_exists('ap_esc_attr') ? 'ap_esc_attr' : fn($s) => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
        echo '<form method="post">';
        echo '<input type="hidden" name="ap_action" value="hreflang_save">';

        echo '<label for="post_id">Post ID</label> ';
        echo '<input type="number" id="post_id" name="post_id" value="' . $esc(AP_Hreflang_Kit::old('post_id', '')) . '" min="1">';
        echo '<br>';

        echo '<label for="lang">Language</label> ';
        echo '<input type="text" id="lang" name="lang" value="' . $esc(AP_Hreflang_Kit::old('lang', '')) . '">';
        echo '<br>';

        echo '<label for="group_id">Group ID (optional)</label> ';
        echo '<input type="number" id="group_id" name="group_id" value="' . $esc(AP_Hreflang_Kit::old('group_id', '')) . '">';
        echo '<br>';

        echo '<button type="submit">Save</button>';
        echo '</form>';
    }

    public static function page(): void {
        AP_Hreflang_Kit::adminPage('ap-hreflang-save', [self::class, 'render'], [self::class, 'handle']);
    }
}
