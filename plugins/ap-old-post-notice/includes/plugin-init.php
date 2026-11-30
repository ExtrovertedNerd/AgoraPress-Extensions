<?php

declare(strict_types=1);

// Written by Hand (AgoraPress plugin kit 1.1.1). Not an Eddie target.
foreach (glob(__DIR__ . '/class-*.php') ?: [] as $file) {
    require_once $file;
}

if (function_exists('ap_add_action') && class_exists('AP_Old_Post_Notice_Hooks')) {
    AP_Old_Post_Notice_Hooks::register();
}

if (class_exists('AP_Old_Post_Notice_Kit')) {
    AP_Old_Post_Notice_Kit::boot(
        dirname(__DIR__) . '/ap-old-post-notice.php',
        'old_post_notice_kit_schema',
        defined('AP_OLD_POST_NOTICE_VERSION') ? (string) AP_OLD_POST_NOTICE_VERSION : '0',
        static function (AP_DB $db): bool {
            $ok = true;
            $ok = (!class_exists('AP_Old_Post_Notice_Store') || AP_Old_Post_Notice_Store::install($db) !== false) && $ok;
            return $ok;
        }
    );
}
