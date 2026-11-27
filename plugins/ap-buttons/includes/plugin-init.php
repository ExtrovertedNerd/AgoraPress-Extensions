<?php

declare(strict_types=1);

// Written by Hand (AgoraPress plugin kit 1.0.0). Not an Eddie target.
foreach (glob(__DIR__ . '/class-*.php') ?: [] as $file) {
    require_once $file;
}

if (function_exists('ap_add_action') && class_exists('AP_Buttons_Hooks')) {
    AP_Buttons_Hooks::register();
}

if (class_exists('AP_Buttons_Kit')) {
    AP_Buttons_Kit::boot(
        dirname(__DIR__) . '/ap-buttons.php',
        'buttons_kit_schema',
        defined('AP_BUTTONS_VERSION') ? (string) AP_BUTTONS_VERSION : '0',
        static function (AP_DB $db): bool {
            $ok = true;
            $ok = (!class_exists('AP_Buttons_Store') || AP_Buttons_Store::install($db) !== false) && $ok;
            return $ok;
        }
    );
}
