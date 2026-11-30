<?php
declare(strict_types=1);

class AP_Welcome_Email_Admin {
    private static function esc($s) {
        return function_exists('ap_esc_html') ? ap_esc_html($s) : htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    }

    private static function escAttr($s) {
        return function_exists('ap_esc_attr') ? ap_esc_attr($s) : htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    }

    public static function render(AP_DB $db, array $errors = []): void {
        foreach ($errors as $err) {
            echo '<p class="ap-welcome-email-error">' . self::esc($err) . '</p>';
        }

        echo '<h1>Welcome Email Settings</h1>';

        $subject = AP_Welcome_Email_Kit::old('subject', AP_Welcome_Email_Store::get('subject', $db, ''));
        $body = AP_Welcome_Email_Kit::old('body', AP_Welcome_Email_Store::get('body', $db, ''));
        $testTo = AP_Welcome_Email_Kit::old('test_to', AP_Welcome_Email_Store::get('test_to', $db, ''));
        $enabled = AP_Welcome_Email_Kit::old('enabled', AP_Welcome_Email_Store::get('enabled', $db, ''));

        echo '<form method="post">';
        echo '<input type="hidden" name="ap_action" value="welcome_email_save">';

        echo '<label>';
        echo '<input type="checkbox" name="enabled" value="1"' . ($enabled === '1' ? ' checked' : '') . '>';
        echo ' ' . self::esc('Enable welcome email') . '</label><br>';

        echo '<label for="subject">Subject:</label><br>';
        echo '<input type="text" id="subject" name="subject" value="' . self::escAttr($subject) . '" maxlength="200"><br>';

        echo '<label for="body">Body:</label><br>';
        echo '<textarea id="body" name="body" rows="10" cols="50">' . self::esc($body) . '</textarea><br>';

        echo '<label for="test_to">Test To:</label><br>';
        echo '<input type="email" id="test_to" name="test_to" value="' . self::escAttr($testTo) . '"><br>';

        echo '<button type="submit">Save</button> ';
        echo '<button type="submit" name="send_test" value="1">Save and send test email</button>';
        echo '</form>';
    }

    public static function handle(array $post, AP_DB $db, bool $nonceOk): array {
        if (!$nonceOk) {
            return ['ok' => false, 'errors' => ['Security check failed.']];
        }

        $errors = [];
        $subject = $post['subject'] ?? '';
        $body = $post['body'] ?? '';
        $testTo = $post['test_to'] ?? '';
        $enabled = isset($post['enabled']) ? '1' : '0';

        // Lengths count characters, not bytes (QA AP-105).
        if (!is_string($subject) || mb_strlen($subject) < 1 || mb_strlen($subject) > 200) {
            $errors[] = 'Subject must be between 1 and 200 characters.';
        }
        if (is_string($subject) && (str_contains($subject, "\n") || str_contains($subject, "\r"))) {
            $errors[] = 'Subject must not contain newlines.';
        }
        if (!is_string($body) || mb_strlen($body) < 1 || mb_strlen($body) > 5000) {
            $errors[] = 'Body must be between 1 and 5000 characters.';
        }
        if (!is_string($testTo) || ($testTo !== '' && !filter_var($testTo, FILTER_VALIDATE_EMAIL))) {
            $errors[] = 'Test email address is invalid.';
        }
        // The test mail goes out only from its own button, never on a plain save (QA AP-109).
        $sendTest = ($post['send_test'] ?? '') === '1';
        if ($sendTest && $testTo === '') {
            $errors[] = 'Enter a Test To address before sending a test mail.';
        }

        if (!empty($errors)) {
            return ['ok' => false, 'errors' => $errors];
        }

        AP_Welcome_Email_Store::set('enabled', $enabled, $db);
        AP_Welcome_Email_Store::set('subject', $subject, $db);
        AP_Welcome_Email_Store::set('body', $body, $db);
        AP_Welcome_Email_Store::set('test_to', $testTo, $db);

        if ($sendTest) {
            $tpl = ['subject' => $subject, 'body' => $body];
            $vars = AP_Welcome_Email_Hooks::vars($db, 'Test User');
            AP_Welcome_Email_Mailer::send($testTo, $tpl, $vars);
        }

        return ['ok' => true, 'errors' => []];
    }

    public static function page(): void {
        AP_Welcome_Email_Kit::adminPage('ap-welcome-email-save', [self::class, 'render'], [self::class, 'handle']);
    }
}
