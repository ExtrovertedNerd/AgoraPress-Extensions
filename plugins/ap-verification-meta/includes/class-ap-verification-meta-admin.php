<?php
declare(strict_types=1);

class AP_Verification_Meta_Admin {

    public static function render(AP_DB $db, array $errors = []): void {
        foreach ($errors as $err) {
            $safeErr = function_exists('ap_esc_html') ? ap_esc_html($err) : htmlspecialchars($err, ENT_QUOTES, 'UTF-8');
            echo '<p class="ap-verification-meta-error">', $safeErr, '</p>';
        }

        echo '<h2>Site Verification</h2>';
        echo '<form method="post">';
        echo '<input type="hidden" name="ap_action" value="verification_meta_save">';

        $fields = ['google', 'bing', 'yandex', 'pinterest', 'facebook', 'baidu'];
        foreach ($fields as $field) {
            $val = AP_Verification_Meta_Store::get($field, $db);
            $safeVal = function_exists('ap_esc_attr') ? ap_esc_attr(AP_Verification_Meta_Kit::old($field, $val)) : htmlspecialchars(AP_Verification_Meta_Kit::old($field, $val), ENT_QUOTES, 'UTF-8');
            $safeLabel = function_exists('ap_esc_html') ? ap_esc_html(ucwords($field)) : htmlspecialchars(ucwords($field), ENT_QUOTES, 'UTF-8');
            echo '<p>';
            echo '<label for="vm_' . $field . '">' . $safeLabel . '</label> ';
            echo '<input type="text" id="vm_' . $field . '" name="' . $field . '" value="' . $safeVal . '">';
            echo '</p>';
        }

        echo '<p><button type="submit">Save</button></p>';
        echo '</form>';
    }

    public static function handle(array $post, AP_DB $db, bool $nonceOk): array {
        if (!$nonceOk) {
            return ['ok' => false, 'errors' => ['Security check failed.']];
        }

        $fields = ['google', 'bing', 'yandex', 'pinterest', 'facebook', 'baidu'];
        $errors = [];
        $cleaned = [];

        foreach ($fields as $field) {
            $raw = $post[$field] ?? '';
            $val = AP_Verification_Meta_Tags::clean($raw);
            if ($val === null) {
                $errors[] = ucwords($field) . ' verification code is invalid.';
            } else {
                $cleaned[$field] = $val;
            }
        }

        if (!empty($errors)) {
            return ['ok' => false, 'errors' => $errors];
        }

        foreach ($cleaned as $field => $val) {
            AP_Verification_Meta_Store::set($field, $val, $db);
        }

        return ['ok' => true, 'errors' => []];
    }

    public static function page(): void {
        AP_Verification_Meta_Kit::adminPage('ap-verification-meta-save', [self::class, 'render'], [self::class, 'handle']);
    }
}
