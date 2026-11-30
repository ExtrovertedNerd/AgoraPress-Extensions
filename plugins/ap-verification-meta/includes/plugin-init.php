<?php

declare(strict_types=1);

// Written by Hand (AgoraPress plugin kit 1.1.1). Not an Eddie target.
foreach (glob(__DIR__ . '/class-*.php') ?: [] as $file) {
    require_once $file;
}

if (function_exists('ap_add_action') && class_exists('AP_Verification_Meta_Hooks')) {
    AP_Verification_Meta_Hooks::register();
}

if (class_exists('AP_Verification_Meta_Kit')) {
    AP_Verification_Meta_Kit::boot(
        dirname(__DIR__) . '/ap-verification-meta.php',
        'verification_meta_kit_schema',
        defined('AP_VERIFICATION_META_VERSION') ? (string) AP_VERIFICATION_META_VERSION : '0',
        static function (AP_DB $db): bool {
            $ok = true;
            $ok = (!class_exists('AP_Verification_Meta_Store') || AP_Verification_Meta_Store::install($db) !== false) && $ok;
            return $ok;
        }
    );
}
