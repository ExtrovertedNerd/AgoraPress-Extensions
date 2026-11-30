<?php
declare(strict_types=1);

class AP_Ai_Crawler_Control_Admin {
    public static function render(AP_DB $db, array $errors = []): void {
        $esc = function_exists('ap_esc_html') ? 'ap_esc_html' : function($s) {
            return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
        };

        foreach ($errors as $err) {
            echo '<p class="ap-ai-crawler-control-error">' . $esc($err) . '</p>' . PHP_EOL;
        }

        echo '<h1>AI Crawler Control</h1>' . PHP_EOL;

        $blockedStr = (string) AP_Ai_Crawler_Control_Store::get('blocked', $db);
        $blockedArr = array_filter(array_map('trim', explode(',', $blockedStr)));
        $extraStr = (string) AP_Ai_Crawler_Control_Store::get('extra', $db);

        $known = AP_Ai_Crawler_Control_Rules::known();

        echo '<form method="post">' . PHP_EOL;
        echo '<input type="hidden" name="ap_action" value="ai_crawler_control_save">' . PHP_EOL;

        echo '<fieldset>' . PHP_EOL;
        echo '<legend>Blocked Crawlers</legend>' . PHP_EOL;
        foreach ($known as $token => $label) {
            $checked = in_array($token, $blockedArr, true) ? ' checked' : '';
            echo '<label>' . PHP_EOL;
            echo '<input type="checkbox" name="blocked[]" value="' . $esc($token) . '"' . $checked . '>' . PHP_EOL;
            echo $esc($label) . ' (' . $esc($token) . ')' . PHP_EOL;
            echo '</label>' . PHP_EOL;
        }
        echo '</fieldset>' . PHP_EOL;

        echo '<fieldset>' . PHP_EOL;
        echo '<legend>Extra Custom Tokens</legend>' . PHP_EOL;
        echo '<label for="ap-extra-tokens">Custom Tokens (one per line)</label>' . PHP_EOL;
        echo '<textarea id="ap-extra-tokens" name="extra" rows="5" cols="40">' . $esc(AP_Ai_Crawler_Control_Kit::old('extra', $extraStr)) . '</textarea>' . PHP_EOL;
        echo '</fieldset>' . PHP_EOL;

        echo '<button type="submit">Save Changes</button>' . PHP_EOL;
        echo '</form>' . PHP_EOL;
    }

    public static function handle(array $post, AP_DB $db, bool $nonceOk): array {
        if (!$nonceOk) {
            return ['ok' => false, 'errors' => ['Security check failed.']];
        }

        $errors = [];
        $known = AP_Ai_Crawler_Control_Rules::known();

        $blocked = $post['blocked'] ?? [];
        if (!is_array($blocked)) {
            $blocked = [];
        }

        foreach ($blocked as $token) {
            if (!isset($known[$token])) {
                $errors[] = 'Unknown blocked token: ' . $token;
            }
        }

        $extra = $post['extra'] ?? '';
        if (is_string($extra) && $extra !== '') {
            $lines = preg_split('/\r\n|\r|\n/', $extra);
            foreach ($lines as $line) {
                $trimmed = trim($line);
                if ($trimmed !== '' && !AP_Ai_Crawler_Control_Rules::validToken($trimmed)) {
                    $errors[] = 'Invalid extra token: ' . $trimmed;
                }
            }
        }

        if (!empty($errors)) {
            return ['ok' => false, 'errors' => $errors];
        }

        AP_Ai_Crawler_Control_Store::set('blocked', implode(',', $blocked), $db);
        AP_Ai_Crawler_Control_Store::set('extra', $extra, $db);

        return ['ok' => true, 'errors' => []];
    }

    public static function page(): void {
        AP_Ai_Crawler_Control_Kit::adminPage('ap-ai-crawler-control-save', [self::class, 'render'], [self::class, 'handle']);
    }
}
