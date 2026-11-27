<?php
declare(strict_types=1);

class AP_Callouts_Html
{
    private static function esc(string $s): string
    {
        if (function_exists('ap_esc_html')) {
            return ap_esc_html($s);
        }
        return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    }

    public static function render(array $atts, string $content, AP_DB $db): string
    {
        $type = AP_Callouts_Types::normalize($atts['type'] ?? 'info');
        $label = AP_Callouts_Types::label($type, $db);
        $title = $atts['title'] ?? '';

        $out = '<aside class="ap-callout ap-callout-' . self::esc($type) . '" role="note">';
        $out .= '<strong class="ap-callout-label">' . self::esc($label);
        if ($title !== '') {
            $out .= ': ' . self::esc($title);
        }
        $out .= '</strong>';
        $out .= '<div class="ap-callout-body">' . $content . '</div>';
        $out .= '</aside>';

        return AP_Callouts_Kit::block($out);
    }

    public static function shortcode(array $atts, ?string $content = null): string
    {
        $atts = AP_Callouts_Kit::atts($atts);
        $content = AP_Callouts_Kit::content($content);
        $db = ap_db();
        return self::render($atts, $content, $db);
    }
}
