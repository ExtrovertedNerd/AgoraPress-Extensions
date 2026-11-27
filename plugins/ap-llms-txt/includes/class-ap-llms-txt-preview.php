<?php
declare(strict_types=1);

class AP_Llms_Txt_Preview {
    public static function render(AP_DB $db): string {
        $content = AP_Llms_Txt_Builder::build($db);
        $escaped = function_exists('ap_esc_html') ? ap_esc_html($content) : htmlspecialchars($content, ENT_QUOTES, 'UTF-8');
        return '<pre class="ap-llms-txt-preview">' . $escaped . '</pre>';
    }
}
