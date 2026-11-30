<?php
declare(strict_types=1);

class AP_Cache_Headers_Summary
{
    public static function render(AP_DB $db): string
    {
        $guestMaxAge = (int) AP_Cache_Headers_Store::get('guest_max_age', $db, '300');
        $swr = (int) AP_Cache_Headers_Store::get('swr', $db, '60');
        $noCacheRaw = AP_Cache_Headers_Store::get('no_cache_paths', $db, '');

        $noCacheList = array_filter(array_map('trim', explode("\n", $noCacheRaw)));

        $guestHeader = AP_Cache_Headers_Rules::header('/', false, $guestMaxAge, $swr, $noCacheList);
        $loggedHeader = AP_Cache_Headers_Rules::header('/', true, $guestMaxAge, $swr, $noCacheList);

        $esc = function($s) {
            return function_exists('ap_esc_html') ? ap_esc_html($s) : htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
        };

        $noCacheDisplay = $noCacheRaw !== '' ? $esc($noCacheRaw) : '<em>None</em>';

        $html = '<div class="ap-cache-headers-summary">';
        $html .= '<h3 class="ap-cache-headers-title">Cache Headers Summary</h3>';
        $html .= '<dl class="ap-cache-headers-list">';
        $html .= '<dt class="ap-cache-headers-label">Guest (/)</dt>';
        $html .= '<dd class="ap-cache-headers-value">' . $esc($guestHeader) . '</dd>';
        $html .= '<dt class="ap-cache-headers-label">Logged-in (/)</dt>';
        $html .= '<dd class="ap-cache-headers-value">' . $esc($loggedHeader) . '</dd>';
        $html .= '<dt class="ap-cache-headers-label">No-cache paths</dt>';
        $html .= '<dd class="ap-cache-headers-value">' . $noCacheDisplay . '</dd>';
        $html .= '</dl>';
        $html .= '</div>';

        return $html;
    }
}
