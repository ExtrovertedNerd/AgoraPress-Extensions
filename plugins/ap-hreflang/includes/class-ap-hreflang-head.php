<?php
declare(strict_types=1);

class AP_Hreflang_Head {
    public static function html(array $alternates): string {
        if (count($alternates) < 2) {
            return '';
        }

        $tags = [];
        foreach ($alternates as $lang => $url) {
            $safeLang = function_exists('ap_esc_attr') ? ap_esc_attr($lang) : htmlspecialchars((string) $lang, ENT_QUOTES, 'UTF-8');
            $safeUrl  = function_exists('ap_esc_url') ? ap_esc_url($url) : htmlspecialchars((string) $url, ENT_QUOTES, 'UTF-8');
            $tags[] = '<link rel="alternate" hreflang="' . $safeLang . '" href="' . $safeUrl . '">';
        }

        return implode("\n", $tags);
    }
}
