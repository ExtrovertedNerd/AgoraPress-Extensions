<?php
declare(strict_types=1);

class AP_Chat_Button_Admin {
    private static function esc(string $s): string {
        return function_exists('ap_esc_html') ? ap_esc_html($s) : htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    }

    public static function render(AP_DB $db, array $errors = []): void {
        echo '<h2>Chat Button Settings</h2>';
        foreach ($errors as $err) {
            echo '<p class="ap-chat-button-error">' . self::esc($err) . '</p>';
        }

        $channel = AP_Chat_Button_Kit::old('channel', AP_Chat_Button_Store::get('channel', $db, ''));
        $target = AP_Chat_Button_Kit::old('target', AP_Chat_Button_Store::get('target', $db, ''));
        $message = AP_Chat_Button_Kit::old('message', AP_Chat_Button_Store::get('message', $db, ''));
        $position = AP_Chat_Button_Kit::old('position', AP_Chat_Button_Store::get('position', $db, 'right'));
        $hide_paths = AP_Chat_Button_Kit::old('hide_paths', AP_Chat_Button_Store::get('hide_paths', $db, ''));

        echo '<form method="post">';
        echo '<input type="hidden" name="ap_action" value="chat_button_save">';

        echo '<label for="cb_channel">Channel</label>';
        echo '<select name="channel" id="cb_channel">';
        foreach (['whatsapp', 'telegram', 'signal', 'messenger', 'sms', 'email'] as $opt) {
            $sel = ($channel === $opt) ? ' selected' : '';
            echo '<option value="' . self::esc($opt) . '"' . $sel . '>' . self::esc($opt) . '</option>';
        }
        echo '</select>';

        echo '<label for="cb_target">Target</label>';
        echo '<input type="text" name="target" id="cb_target" value="' . self::esc($target) . '">';

        echo '<label for="cb_message">Message</label>';
        echo '<input type="text" name="message" id="cb_message" value="' . self::esc($message) . '">';

        echo '<label for="cb_position">Position</label>';
        echo '<select name="position" id="cb_position">';
        foreach (['right', 'left'] as $opt) {
            $sel = ($position === $opt) ? ' selected' : '';
            echo '<option value="' . self::esc($opt) . '"' . $sel . '>' . self::esc($opt) . '</option>';
        }
        echo '</select>';

        echo '<label for="cb_hide_paths">Hide Paths</label>';
        echo '<textarea name="hide_paths" id="cb_hide_paths">' . self::esc($hide_paths) . '</textarea>';

        echo '<button type="submit">Save</button>';
        echo '</form>';
    }

    public static function handle(array $post, AP_DB $db, bool $nonceOk): array {
        if (!$nonceOk) {
            return ['ok' => false, 'errors' => ['Security check failed.']];
        }

        $errors = [];
        $channel = $post['channel'] ?? '';
        $target = $post['target'] ?? '';
        $message = $post['message'] ?? '';
        $position = $post['position'] ?? '';
        $hidePaths = $post['hide_paths'] ?? '';

        $allowedChannels = ['whatsapp', 'telegram', 'signal', 'messenger', 'sms', 'email'];
        if (!in_array($channel, $allowedChannels, true)) {
            $errors[] = 'Invalid channel.';
        }

        if (AP_Chat_Button_Links::url($channel, $target, $message) === '') {
            $errors[] = 'Invalid target.';
        }

        if (mb_strlen($message) > 200) {
            $errors[] = 'Message too long.';
        }

        if (!in_array($position, ['right', 'left'], true)) {
            $errors[] = 'Invalid position.';
        }

        if ($hidePaths !== '') {
            $lines = explode("\n", $hidePaths);
            foreach ($lines as $line) {
                $trimmed = trim($line);
                if ($trimmed !== '' && strpos($trimmed, '/') !== 0) {
                    $errors[] = 'Hide paths must start with /.';
                    break;
                }
            }
        }

        if (!empty($errors)) {
            return ['ok' => false, 'errors' => $errors];
        }

        AP_Chat_Button_Store::set('channel', $channel, $db);
        AP_Chat_Button_Store::set('target', $target, $db);
        AP_Chat_Button_Store::set('message', $message, $db);
        AP_Chat_Button_Store::set('position', $position, $db);
        AP_Chat_Button_Store::set('hide_paths', $hidePaths, $db);

        return ['ok' => true, 'errors' => []];
    }

    public static function page(): void {
        AP_Chat_Button_Kit::adminPage('ap-chat-button-save', [self::class, 'render'], [self::class, 'handle']);
    }
}
