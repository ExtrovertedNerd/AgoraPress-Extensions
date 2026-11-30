<?php

declare(strict_types=1);

// Written by Hand (AgoraPress plugin kit 1.1.1). Not an Eddie target.
foreach (glob(__DIR__ . '/class-*.php') ?: [] as $file) {
    require_once $file;
}

if (function_exists('ap_add_action') && class_exists('AP_Cache_Headers_Hooks')) {
    AP_Cache_Headers_Hooks::register();
}

if (class_exists('AP_Cache_Headers_Kit')) {
    AP_Cache_Headers_Kit::boot(
        dirname(__DIR__) . '/ap-cache-headers.php',
        'cache_headers_kit_schema',
        defined('AP_CACHE_HEADERS_VERSION') ? (string) AP_CACHE_HEADERS_VERSION : '0',
        static function (AP_DB $db): bool {
            $ok = true;
            $ok = (!class_exists('AP_Cache_Headers_Store') || AP_Cache_Headers_Store::install($db) !== false) && $ok;
            return $ok;
        }
    );
}
