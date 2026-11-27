<?php
declare(strict_types=1);

class AP_Security_Txt_Preview
{
    public static function render(AP_DB $db): string
    {
        $body = AP_Security_Txt_Body::build($db);
        $escaped = self::esc($body);
        return '<pre class="ap-security-txt-preview">' . $escaped . '</pre>';
    }

    private static function esc(string $s): string
    {
        if (function_exists('ap_esc_html')) {
            return ap_esc_html($s);
        }
        return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    }
}
