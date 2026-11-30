<?php
declare(strict_types=1);

class AP_Old_Post_Notice_Box
{
    public static function apply(string $html, string $published, AP_DB $db, ?string $now = null): string
    {
        if ($now === null) {
            $now = gmdate('Y-m-d H:i:s');
        }

        $enabled = AP_Old_Post_Notice_Store::get('enabled', $db, '0');
        if ($enabled !== '1') {
            return $html;
        }

        $days = (int) AP_Old_Post_Notice_Store::get('days', $db, '365');
        if (!AP_Old_Post_Notice_Age::isOld($published, $days, $now)) {
            return $html;
        }

        $tpl = AP_Old_Post_Notice_Store::get('message', $db, 'This article is over {years} years old.');
        $msg = AP_Old_Post_Notice_Age::message($tpl, $published, $now);

        if (function_exists('ap_esc_html')) {
            $escaped = ap_esc_html($msg);
        } else {
            $escaped = htmlspecialchars($msg, ENT_QUOTES, 'UTF-8');
        }

        return '<div class="ap-old-post-notice" role="note">' . $escaped . '</div>' . $html;
    }
}
