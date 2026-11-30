<?php
declare(strict_types=1);

class AP_Cache_Headers_Admin
{
    public static function render(AP_DB $db, array $errors = []): void
    {
        $esc = static function($s) {
            if (function_exists('ap_esc_html')) {
                return ap_esc_html($s);
            }
            return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
        };

        foreach ($errors as $err) {
            echo '<p class="ap-cache-headers-error">' . $esc($err) . '</p>';
        }

        $guestMaxAge = AP_Cache_Headers_Store::get('guest_max_age', $db, '0');
        $swr = AP_Cache_Headers_Store::get('stale_while_revalidate', $db, '0');
        $noCachePaths = AP_Cache_Headers_Store::get('no_cache_paths', $db, '');

        echo '<h1>Cache Headers Settings</h1>';
        echo '<form method="post">';
        echo '<input type="hidden" name="ap_action" value="cache_headers_save">';

        echo '<label for="guest_max_age">Guest Max Age (0-31536000)</label><br>';
        echo '<input type="number" id="guest_max_age" name="guest_max_age" value="' . $esc(AP_Cache_Headers_Kit::old('guest_max_age', $guestMaxAge)) . '" min="0" max="31536000"><br>';

        echo '<label for="stale_while_revalidate">Stale While Revalidate (0-86400)</label><br>';
        echo '<input type="number" id="stale_while_revalidate" name="stale_while_revalidate" value="' . $esc(AP_Cache_Headers_Kit::old('stale_while_revalidate', $swr)) . '" min="0" max="86400"><br>';

        echo '<label for="no_cache_paths">No Cache Paths (one per line, must start with /)</label><br>';
        echo '<textarea id="no_cache_paths" name="no_cache_paths" rows="5" cols="40">' . $esc(AP_Cache_Headers_Kit::old('no_cache_paths', $noCachePaths)) . '</textarea><br>';

        echo '<button type="submit">Save Changes</button>';
        echo '</form>';
    }

    public static function handle(array $post, AP_DB $db, bool $nonceOk): array
    {
        if (!$nonceOk) {
            return ['ok' => false, 'errors' => ['Security check failed.']];
        }

        $errors = [];
        $guestMaxAge = $post['guest_max_age'] ?? '';
        $swr = $post['stale_while_revalidate'] ?? '';
        $noCachePaths = $post['no_cache_paths'] ?? '';

        if (!is_string($guestMaxAge) || !ctype_digit($guestMaxAge) || (int) $guestMaxAge > 31536000) {
            $errors[] = 'guest_max_age must be between 0 and 31536000.';
        }

        if (!is_string($swr) || !ctype_digit($swr) || (int) $swr > 86400) {
            $errors[] = 'stale_while_revalidate must be between 0 and 86400.';
        }

        $lines = explode("\n", $noCachePaths);
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line !== '' && strpos($line, '/') !== 0) {
                $errors[] = 'Each no_cache_paths line must start with /.';
                break;
            }
        }

        if (!empty($errors)) {
            return ['ok' => false, 'errors' => $errors];
        }

        AP_Cache_Headers_Store::set('guest_max_age', (string) (int) $guestMaxAge, $db);
        AP_Cache_Headers_Store::set('stale_while_revalidate', (string) (int) $swr, $db);
        AP_Cache_Headers_Store::set('no_cache_paths', $noCachePaths, $db);

        return ['ok' => true, 'errors' => []];
    }

    public static function page(): void
    {
        AP_Cache_Headers_Kit::adminPage('ap-cache-headers-save', [self::class, 'render'], [self::class, 'handle']);
    }
}
