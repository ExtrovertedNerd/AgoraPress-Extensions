<?php

declare(strict_types=1);

// Written by Hand (AgoraPress plugin kit 1.0.0). Not an Eddie target.
foreach (glob(__DIR__ . '/class-*.php') ?: [] as $file) {
    require_once $file;
}

if (function_exists('ap_add_action') && class_exists('AP_Ai_Crawler_Control_Hooks')) {
    AP_Ai_Crawler_Control_Hooks::register();
}

if (class_exists('AP_Ai_Crawler_Control_Kit')) {
    AP_Ai_Crawler_Control_Kit::boot(
        dirname(__DIR__) . '/ap-ai-crawler-control.php',
        'ai_crawler_control_kit_schema',
        defined('AP_AI_CRAWLER_CONTROL_VERSION') ? (string) AP_AI_CRAWLER_CONTROL_VERSION : '0',
        static function (AP_DB $db): bool {
            $ok = true;
            $ok = (!class_exists('AP_Ai_Crawler_Control_Store') || AP_Ai_Crawler_Control_Store::install($db) !== false) && $ok;
            return $ok;
        }
    );
}
