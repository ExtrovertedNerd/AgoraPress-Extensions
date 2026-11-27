<?php

declare(strict_types=1);

// Written by Hand (AgoraPress plugin kit 1.0.0). Not an Eddie target.
foreach (glob(__DIR__ . '/class-*.php') ?: [] as $file) {
    require_once $file;
}

if (function_exists('ap_add_action') && class_exists('AP_Callouts_Hooks')) {
    AP_Callouts_Hooks::register();
}

if (class_exists('AP_Callouts_Kit')) {
    AP_Callouts_Kit::boot(
        dirname(__DIR__) . '/ap-callouts.php',
        'callouts_kit_schema',
        defined('AP_CALLOUTS_VERSION') ? (string) AP_CALLOUTS_VERSION : '0',
        static function (AP_DB $db): bool {
            $ok = true;
            $ok = (!class_exists('AP_Callouts_Store') || AP_Callouts_Store::install($db) !== false) && $ok;
            return $ok;
        }
    );
}
