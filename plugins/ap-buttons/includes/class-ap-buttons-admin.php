<?php
declare(strict_types=1);

class AP_Buttons_Admin {
    public static function render(AP_DB $db, array $errors = []): void {
        $esc = static function(string $s): string {
            if (function_exists('ap_esc_html')) {
                return ap_esc_html($s);
            }
            return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
        };

        echo '<h1>Button Settings</h1>';

        foreach ($errors as $err) {
            echo '<p class="ap-buttons-error">' . $esc($err) . '</p>';
        }

        $defaultStyle = AP_Buttons_Store::get('default_style', $db, 'primary');
        $defaultSize = AP_Buttons_Store::get('default_size', $db, 'md');
        $relExternal = AP_Buttons_Store::get('rel_external', $db, '1');

        echo '<form method="post">';
        echo '<input type="hidden" name="ap_action" value="buttons_save">';

        echo '<p>';
        echo '<label for="default_style">Default Style</label><br>';
        echo '<select id="default_style" name="default_style">';
        foreach (['primary', 'secondary', 'outline'] as $opt) {
            $selected = ($defaultStyle === $opt) ? ' selected' : '';
            echo '<option value="' . $esc($opt) . '"' . $selected . '>' . $esc($opt) . '</option>';
        }
        echo '</select>';
        echo '</p>';

        echo '<p>';
        echo '<label for="default_size">Default Size</label><br>';
        echo '<select id="default_size" name="default_size">';
        foreach (['sm', 'md', 'lg'] as $opt) {
            $selected = ($defaultSize === $opt) ? ' selected' : '';
            echo '<option value="' . $esc($opt) . '"' . $selected . '>' . $esc($opt) . '</option>';
        }
        echo '</select>';
        echo '</p>';

        echo '<p>';
        $checked = ($relExternal === '1') ? ' checked' : '';
        echo '<input type="checkbox" id="rel_external" name="rel_external" value="1"' . $checked . '>';
        echo ' <label for="rel_external">Add rel="noopener noreferrer" to external links</label>';
        echo '</p>';

        echo '<p><button type="submit">Save Changes</button></p>';
        echo '</form>';
    }

    public static function handle(array $post, AP_DB $db, bool $nonceOk): array {
        if (!$nonceOk) {
            return ['ok' => false, 'errors' => ['Security check failed.']];
        }

        $errors = [];
        $validStyles = ['primary', 'secondary', 'outline'];
        $validSizes = ['sm', 'md', 'lg'];

        $style = $post['default_style'] ?? '';
        $size = $post['default_size'] ?? '';
        $relExt = $post['rel_external'] ?? '';

        if (!in_array($style, $validStyles, true)) {
            $errors[] = 'Invalid default style.';
        }
        if (!in_array($size, $validSizes, true)) {
            $errors[] = 'Invalid default size.';
        }

        if (!empty($errors)) {
            return ['ok' => false, 'errors' => $errors];
        }

        $relExtVal = ($relExt === '1') ? '1' : '0';
        AP_Buttons_Store::set('default_style', $style, $db);
        AP_Buttons_Store::set('default_size', $size, $db);
        AP_Buttons_Store::set('rel_external', $relExtVal, $db);

        return ['ok' => true, 'errors' => []];
    }

    public static function page(): void {
        AP_Buttons_Kit::adminPage('ap-buttons-save', [self::class, 'render'], [self::class, 'handle']);
    }
}
