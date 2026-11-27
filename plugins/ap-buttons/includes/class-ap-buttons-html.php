<?php
declare(strict_types=1);

class AP_Buttons_Html {

    public static function render(array $atts, AP_DB $db, bool $inlineHtml = false): string {
        $defaultStyle = AP_Buttons_Store::get('default_style', $db, 'primary');
        $defaultSize = AP_Buttons_Store::get('default_size', $db, 'md');
        $relExternal = AP_Buttons_Store::get('rel_external', $db, '1');

        $norm = AP_Buttons_Attrs::normalize($atts, $defaultStyle, $defaultSize);

        $url = self::escUrl($norm['url']);
        $text = self::escHtml($norm['text'] ?? '');
        if ($inlineHtml) {
            $text = self::inlineTags($text);
        }
        $style = self::escAttr($norm['style']);
        $size = self::escAttr($norm['size']);

        $html = '<a class="ap-button ap-button-' . $style . ' ap-button-' . $size . '" href="' . $url . '"';

        if ($norm['new_tab']) {
            $html .= ' target="_blank"';
            if ($relExternal !== '0') {
                $html .= ' rel="noopener noreferrer"';
            }
        }

        $html .= '>' . $text . '</a>';

        return $html;
    }

    public static function shortcode(array $atts, ?string $content = null): string {
        $atts = AP_Buttons_Kit::atts($atts);
        $content = AP_Buttons_Kit::content($content);
        $inlineHtml = false;
        if (empty($atts['text']) && $content !== '') {
            $atts['text'] = $content;
            $inlineHtml = true;
        }
        $db = function_exists('ap_db') ? ap_db() : null;
        if ($db === null) {
            return '';
        }
        return self::render($atts, $db, $inlineHtml);
    }

    private static function inlineTags(string $escaped): string {
        foreach (['em', 'strong', 'b', 'i'] as $t) {
            $open = '&lt;' . $t . '&gt;';
            $close = '&lt;/' . $t . '&gt;';
            if (substr_count($escaped, $open) === substr_count($escaped, $close)) {
                $escaped = str_replace([$open, $close], ['<' . $t . '>', '</' . $t . '>'], $escaped);
            }
        }
        return $escaped;
    }

    private static function escHtml(string $s): string {
        if (function_exists('ap_esc_html')) {
            return ap_esc_html($s);
        }
        return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    }

    private static function escAttr(string $s): string {
        if (function_exists('ap_esc_attr')) {
            return ap_esc_attr($s);
        }
        return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    }

    private static function escUrl(string $s): string {
        if (function_exists('ap_esc_url')) {
            return ap_esc_url($s);
        }
        return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    }
}
