<?php
declare(strict_types=1);

class AP_Email_Obfuscate_Admin
{
    public static function render(AP_DB $db, array $errors = []): void
    {
        $esc = static function(string $s): string {
            return function_exists('ap_esc_html') ? ap_esc_html($s) : htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
        };

        foreach ($errors as $err) {
            echo '<p class="ap-email-obfuscate-error">' . $esc($err) . '</p>';
        }

        $enabled = AP_Email_Obfuscate_Store::get('enabled', $db, '1');
        $mode    = AP_Email_Obfuscate_Store::get('mode', $db, 'entities');

        echo '<h1>Email Obfuscator Settings</h1>';
        echo '<form method="post">';
        echo '<input type="hidden" name="ap_action" value="email_obfuscate_save">';

        echo '<p>';
        echo '<label for="ap_email_obfuscate_enabled">Enabled</label><br>';
        $enabledVal = AP_Email_Obfuscate_Kit::old('enabled', $enabled);
        echo '<input type="checkbox" id="ap_email_obfuscate_enabled" name="enabled" value="1" ' . ($enabledVal === '1' ? 'checked' : '') . '>';
        echo '</p>';

        echo '<p>';
        echo '<label for="ap_email_obfuscate_mode">Mode</label><br>';
        $modeVal = AP_Email_Obfuscate_Kit::old('mode', $mode);
        echo '<select id="ap_email_obfuscate_mode" name="mode">';
        echo '<option value="entities"' . ($modeVal === 'entities' ? ' selected' : '') . '>Entities</option>';
        echo '<option value="reverse"' . ($modeVal === 'reverse' ? ' selected' : '') . '>Reverse</option>';
        echo '</select>';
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
        $enabled = $post['enabled'] ?? '0';
        $mode = $post['mode'] ?? 'entities';

        if ($enabled !== '1' && $enabled !== '0') {
            $errors[] = 'Invalid enabled value.';
        }

        if ($mode !== 'entities' && $mode !== 'reverse') {
            $errors[] = 'Invalid mode value.';
        }

        if (!empty($errors)) {
            return ['ok' => false, 'errors' => $errors];
        }

        AP_Email_Obfuscate_Store::set('enabled', $enabled, $db);
        AP_Email_Obfuscate_Store::set('mode', $mode, $db);

        return ['ok' => true, 'errors' => []];
    }

    public static function page(): void
    {
        AP_Email_Obfuscate_Kit::adminPage('ap-email-obfuscate-save', [self::class, 'render'], [self::class, 'handle']);
    }
}
