<?php
declare(strict_types=1);

class AP_Ai_Crawler_Control_Table {
    public static function render(array $known, array $blocked): string {
        $esc = function_exists('ap_esc_html') ? 'ap_esc_html' : function($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); };
        $escAttr = function_exists('ap_esc_attr') ? 'ap_esc_attr' : function($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); };

        $html = '<table class="ap-ai-crawler-control-table">' . PHP_EOL;
        $html .= '<thead><tr><th class="ap-ai-crawler-control-header">Block</th><th class="ap-ai-crawler-control-header">Bot</th><th class="ap-ai-crawler-control-header">Operator</th></tr></thead>' . PHP_EOL;
        $html .= '<tbody>' . PHP_EOL;

        foreach ($known as $token => $label) {
            $isChecked = in_array($token, $blocked, true) ? ' checked' : '';
            $safeToken = $esc($token);
            $safeLabel = $esc($label);
            $safeTokenAttr = $escAttr($token);

            $html .= '<tr class="ap-ai-crawler-control-row">' . PHP_EOL;
            $html .= '<td><input type="checkbox" name="blocked[]" value="' . $safeTokenAttr . '"' . $isChecked . ' /></td>' . PHP_EOL;
            $html .= '<td class="ap-ai-crawler-control-token">' . $safeToken . '</td>' . PHP_EOL;
            $html .= '<td class="ap-ai-crawler-control-operator">' . $safeLabel . '</td>' . PHP_EOL;
            $html .= '</tr>' . PHP_EOL;
        }

        $html .= '</tbody>' . PHP_EOL;
        $html .= '</table>';

        return $html;
    }
}
