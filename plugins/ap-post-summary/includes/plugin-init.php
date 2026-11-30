<?php

declare(strict_types=1);

// Written by Hand (AgoraPress plugin kit 1.1.1). Not an Eddie target.
foreach (glob(__DIR__ . '/class-*.php') ?: [] as $file) {
    require_once $file;
}

if (function_exists('ap_add_action') && class_exists('AP_Post_Summary_Hooks')) {
    AP_Post_Summary_Hooks::register();
}

if (class_exists('AP_Post_Summary_Kit')) {
    AP_Post_Summary_Kit::boot(
        dirname(__DIR__) . '/ap-post-summary.php',
        'post_summary_kit_schema',
        defined('AP_POST_SUMMARY_VERSION') ? (string) AP_POST_SUMMARY_VERSION : '0',
        static function (AP_DB $db): bool {
            $ok = true;
            $ok = (!class_exists('AP_Post_Summary_Store') || AP_Post_Summary_Store::install($db) !== false) && $ok;
            return $ok;
        }
    );
}
