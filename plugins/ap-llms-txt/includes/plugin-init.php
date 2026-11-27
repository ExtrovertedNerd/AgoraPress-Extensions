<?php

declare(strict_types=1);

// Written by Hand (AgoraPress plugin kit 1.0.0). Not an Eddie target.
foreach (glob(__DIR__ . '/class-*.php') ?: [] as $file) {
    require_once $file;
}

if (function_exists('ap_add_action') && class_exists('AP_Llms_Txt_Hooks')) {
    AP_Llms_Txt_Hooks::register();
}

if (class_exists('AP_Llms_Txt_Kit')) {
    AP_Llms_Txt_Kit::boot(
        dirname(__DIR__) . '/ap-llms-txt.php',
        'llms_txt_kit_schema',
        defined('AP_LLMS_TXT_VERSION') ? (string) AP_LLMS_TXT_VERSION : '0',
        static function (AP_DB $db): bool {
            $ok = true;
            $ok = (!class_exists('AP_Llms_Txt_Store') || AP_Llms_Txt_Store::install($db) !== false) && $ok;
            return $ok;
        }
    );
}
