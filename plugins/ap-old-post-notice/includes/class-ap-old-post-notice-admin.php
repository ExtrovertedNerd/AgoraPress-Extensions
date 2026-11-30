<?php
declare(strict_types=1);

class AP_Old_Post_Notice_Admin
{
    private static function esc(string $s): string
    {
        return function_exists('ap_esc_html') ? ap_esc_html($s) : htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    }

    private static function escAttr(string $s): string
    {
        return function_exists('ap_esc_attr') ? ap_esc_attr($s) : htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    }

    public static function render(AP_DB $db, array $errors = []): void
    {
        foreach ($errors as $err) {
            echo '<p class="ap-old-post-notice-error">' . self::esc($err) . '</p>';
        }

        echo '<h1>Old Post Notice Settings</h1>';

        $enabled = AP_Old_Post_Notice_Kit::old('enabled', AP_Old_Post_Notice_Store::get('enabled', $db, '0'));
        $days = AP_Old_Post_Notice_Kit::old('days', AP_Old_Post_Notice_Store::get('days', $db, '730'));
        $message = AP_Old_Post_Notice_Kit::old('message', AP_Old_Post_Notice_Store::get('message', $db, 'This article is over {years} years old.'));

        echo '<form method="post">';
        echo '<input type="hidden" name="ap_action" value="old_post_notice_save">';

        echo '<p>';
        echo '<label>';
        echo '<input type="checkbox" name="enabled" value="1" ' . ($enabled === '1' ? 'checked' : '') . '>';
        echo ' Enable old post notice';
        echo '</label>';
        echo '</p>';

        echo '<p>';
        echo '<label for="days">Days threshold:</label> ';
        echo '<input type="number" id="days" name="days" value="' . self::escAttr($days) . '">';
        echo '</p>';

        echo '<p>';
        echo '<label for="message">Notice message:</label> ';
        echo '<input type="text" id="message" name="message" maxlength="300" value="' . self::escAttr($message) . '">';
        echo '</p>';

        echo '<p><button type="submit">Save Changes</button></p>';
        echo '</form>';
    }

    public static function handle(array $post, AP_DB $db, bool $nonceOk): array
    {
        if (!$nonceOk) {
            return ['ok' => false, 'errors' => ['Security check failed.']];
        }

        $errors = [];
        $days = $post['days'] ?? '';
        $message = trim($post['message'] ?? '');
        $enabled = $post['enabled'] ?? '0';

        if (!AP_Old_Post_Notice_Age::validDays($days)) {
            $errors[] = 'Invalid days threshold.';
        }

        if ($message === '') {
            $errors[] = 'Message is required.';
        } elseif (mb_strlen($message) > 300) {
            $errors[] = 'Message too long (max 300 chars).';
        }

        if (!empty($errors)) {
            return ['ok' => false, 'errors' => $errors];
        }

        AP_Old_Post_Notice_Store::set('enabled', (string) $enabled, $db);
        AP_Old_Post_Notice_Store::set('days', (string) $days, $db);
        AP_Old_Post_Notice_Store::set('message', $message, $db);

        return ['ok' => true, 'errors' => []];
    }

    public static function page(): void
    {
        AP_Old_Post_Notice_Kit::adminPage('ap-old-post-notice-save', [self::class, 'render'], [self::class, 'handle']);
    }
}
