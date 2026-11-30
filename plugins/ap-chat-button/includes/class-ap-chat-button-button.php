<?php
declare(strict_types=1);

class AP_Chat_Button_Button {
    public static function render(AP_DB $db, string $path, bool $isHome = true): string {
        $channel = AP_Chat_Button_Store::get('channel', $db, '');
        $target = AP_Chat_Button_Store::get('target', $db, '');
        $position = AP_Chat_Button_Store::get('position', $db, 'right');

        if ($target === '') {
            return '';
        }

        // Hide Paths: one path prefix per line; the button is not shown on those pages (and below them).
        $prefixes = [];
        foreach (explode("\n", AP_Chat_Button_Store::get('hide_paths', $db, '')) as $line) {
            $line = trim($line);
            if ($line !== '') {
                $prefixes[] = $line;
            }
        }
        if (AP_Chat_Button_Links::hidden($path, $prefixes, $isHome)) {
            return '';
        }

        $message = AP_Chat_Button_Store::get('message', $db, '');
        $url = AP_Chat_Button_Links::url($channel, $target, $message);
        if ($url === '') {
            return '';
        }

        $safeUrl = function_exists('ap_esc_url') ? ap_esc_url($url) : htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
        $safeChannel = function_exists('ap_esc_html') ? ap_esc_html($channel) : htmlspecialchars($channel, ENT_QUOTES, 'UTF-8');
        $safePos = function_exists('ap_esc_html') ? ap_esc_html($position) : htmlspecialchars($position, ENT_QUOTES, 'UTF-8');

        $ariaLabel = 'Chat with us on ' . $safeChannel;
        $class = 'ap-chat-button ap-chat-button-' . $safePos;

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>';

        $style = '<style>.ap-chat-button{position:fixed;bottom:20px;right:20px;z-index:9999;background:#0073aa;color:#fff;padding:12px;border-radius:50%;text-decoration:none;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 5px rgba(0,0,0,0.3)}.ap-chat-button:hover{background:#005a87}.ap-chat-button-left{left:20px;right:auto}</style>';

        return $style . '<a class="' . $class . '" href="' . $safeUrl . '" aria-label="' . $ariaLabel . '" target="_blank" rel="noopener noreferrer">' . $svg . '</a>';
    }
}
