<?php

declare(strict_types=1);

// Written by Hand (AgoraPress plugin kit 1.1.1). Not an Eddie target.
foreach (glob(__DIR__ . '/class-*.php') ?: [] as $file) {
    require_once $file;
}

if (function_exists('ap_add_action') && class_exists('AP_Hreflang_Hooks')) {
    AP_Hreflang_Hooks::register();
}

if (class_exists('AP_Hreflang_Kit')) {
    AP_Hreflang_Kit::boot(
        dirname(__DIR__) . '/ap-hreflang.php',
        'hreflang_kit_schema',
        defined('AP_HREFLANG_VERSION') ? (string) AP_HREFLANG_VERSION : '0',
        static function (AP_DB $db): bool {
            $ok = true;
            $ok = (!class_exists('AP_Hreflang_Store') || AP_Hreflang_Store::install($db) !== false) && $ok;
            return $ok;
        }
    );
}
