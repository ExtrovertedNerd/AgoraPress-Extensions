<?php
declare(strict_types=1);

class AP_Verification_Meta_Head {

    public static function html(AP_DB $db): string {
        $tags = AP_Verification_Meta_Tags::tags($db);
        $lines = [];
        foreach ($tags as $name => $value) {
            $escName  = function_exists('ap_esc_attr') ? ap_esc_attr($name) : htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
            $escValue = function_exists('ap_esc_attr') ? ap_esc_attr($value) : htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
            $lines[] = sprintf('<meta name="%s" content="%s">', $escName, $escValue);
        }
        return implode("\n", $lines);
    }

    public static function output(): void {
        if (function_exists('ap_db')) {
            echo self::html(ap_db());
        }
    }
}
