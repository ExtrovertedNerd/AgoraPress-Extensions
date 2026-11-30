<?php

declare(strict_types=1);

// Written by Hand (AgoraPress plugin kit 1.1.1). Not an Eddie target.
foreach (glob(__DIR__ . '/class-*.php') ?: [] as $file) {
    require_once $file;
}

if (function_exists('ap_add_action') && class_exists('AP_Popular_Posts_Hooks')) {
    AP_Popular_Posts_Hooks::register();
}

if (class_exists('AP_Popular_Posts_Kit')) {
    AP_Popular_Posts_Kit::boot(
        dirname(__DIR__) . '/ap-popular-posts.php',
        'popular_posts_kit_schema',
        defined('AP_POPULAR_POSTS_VERSION') ? (string) AP_POPULAR_POSTS_VERSION : '0',
        static function (AP_DB $db): bool {
            $ok = true;
            $ok = (!class_exists('AP_Popular_Posts_Store') || AP_Popular_Posts_Store::install($db) !== false) && $ok;
            return $ok;
        }
    );
}
