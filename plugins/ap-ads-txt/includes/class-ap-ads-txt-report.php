<?php
declare(strict_types=1);

class AP_Ads_Txt_Report {
    public static function render(array $errors): string {
        if (empty($errors)) {
            return '<p>No problems found.</p>';
        }

        $html = '<ul class="ap-ads-txt-report">';
        foreach ($errors as $err) {
            $line = $err['line'] ?? 0;
            $text = $err['text'] ?? '';
            $html .= sprintf(
                '<li>Line %s: %s</li>',
                self::esc($line),
                self::esc($text)
            );
        }
        $html .= '</ul>';
        return $html;
    }

    private static function esc($value): string {
        $str = (string) $value;
        if (function_exists('ap_esc_html')) {
            return ap_esc_html($str);
        }
        return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
    }
}
