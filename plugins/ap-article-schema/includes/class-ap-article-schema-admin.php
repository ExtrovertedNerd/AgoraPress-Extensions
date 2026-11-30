<?php
declare(strict_types=1);

class AP_Article_Schema_Admin {
    public static function render(AP_DB $db, array $errors = []): void {
        $esc = static function($s) {
            return function_exists('ap_esc_html') ? ap_esc_html($s) : htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
        };
        $escAttr = static function($s) {
            return function_exists('ap_esc_attr') ? ap_esc_attr($s) : htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
        };

        echo '<h1>Article Schema Settings</h1>';

        foreach ($errors as $err) {
            echo '<p class="ap-article-schema-error">' . $esc($err) . '</p>';
        }

        $type = AP_Article_Schema_Kit::old('type', AP_Article_Schema_Store::get('type', $db, 'BlogPosting'));
        $publisherName = AP_Article_Schema_Kit::old('publisher_name', AP_Article_Schema_Store::get('publisher_name', $db, ''));
        $publisherLogo = AP_Article_Schema_Kit::old('publisher_logo', AP_Article_Schema_Store::get('publisher_logo', $db, ''));

        echo '<form method="post">';
        echo '<input type="hidden" name="ap_action" value="article_schema_save">';

        echo '<p><label for="as_type">Type</label><br>';
        echo '<select name="type" id="as_type">';
        $validTypes = ['Article', 'BlogPosting', 'NewsArticle'];
        foreach ($validTypes as $vt) {
            $selected = ($type === $vt) ? ' selected' : '';
            echo '<option value="' . $escAttr($vt) . '"' . $selected . '>' . $esc($vt) . '</option>';
        }
        echo '</select></p>';

        echo '<p><label for="as_publisher_name">Publisher Name</label><br>';
        echo '<input type="text" name="publisher_name" id="as_publisher_name" maxlength="100" value="' . $escAttr($publisherName) . '"></p>';

        echo '<p><label for="as_publisher_logo">Publisher Logo URL</label><br>';
        echo '<input type="url" name="publisher_logo" id="as_publisher_logo" value="' . $escAttr($publisherLogo) . '"></p>';

        echo '<p><button type="submit">Save Changes</button></p>';
        echo '</form>';
    }

    public static function handle(array $post, AP_DB $db, bool $nonceOk): array {
        if (!$nonceOk) {
            return ['ok' => false, 'errors' => ['Security check failed.']];
        }

        $errors = [];
        $type = $post['type'] ?? '';
        $publisherName = $post['publisher_name'] ?? '';
        $publisherLogo = $post['publisher_logo'] ?? '';

        if (!AP_Article_Schema_Builder::validType($type)) {
            $errors[] = 'Invalid type.';
        }

        if (mb_strlen($publisherName) > 100) {
            $errors[] = 'Publisher name must be 100 characters or less.';
        }

        if ($publisherLogo !== '' && !str_starts_with($publisherLogo, 'https://')) {
            $errors[] = 'Publisher logo must be a https:// URL.';
        }

        if (!empty($errors)) {
            return ['ok' => false, 'errors' => $errors];
        }

        AP_Article_Schema_Store::set('type', $type, $db);
        AP_Article_Schema_Store::set('publisher_name', $publisherName, $db);
        AP_Article_Schema_Store::set('publisher_logo', $publisherLogo, $db);

        return ['ok' => true, 'errors' => []];
    }

    public static function page(): void {
        AP_Article_Schema_Kit::adminPage('ap-article-schema-save', [self::class, 'render'], [self::class, 'handle']);
    }
}
