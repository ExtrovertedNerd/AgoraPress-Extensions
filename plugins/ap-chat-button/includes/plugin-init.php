<?php

declare(strict_types=1);

// Written by Hand (AgoraPress plugin kit 1.1.1). Not an Eddie target.
foreach (glob(__DIR__ . '/class-*.php') ?: [] as $file) {
    require_once $file;
}

if (function_exists('ap_add_action') && class_exists('AP_Chat_Button_Hooks')) {
    AP_Chat_Button_Hooks::register();
}

if (class_exists('AP_Chat_Button_Kit')) {
    AP_Chat_Button_Kit::boot(
        dirname(__DIR__) . '/ap-chat-button.php',
        'chat_button_kit_schema',
        defined('AP_CHAT_BUTTON_VERSION') ? (string) AP_CHAT_BUTTON_VERSION : '0',
        static function (AP_DB $db): bool {
            $ok = true;
            $ok = (!class_exists('AP_Chat_Button_Store') || AP_Chat_Button_Store::install($db) !== false) && $ok;
            return $ok;
        }
    );
}
