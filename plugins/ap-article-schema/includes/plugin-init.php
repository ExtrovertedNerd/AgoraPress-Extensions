<?php

declare(strict_types=1);

// Written by Hand (AgoraPress plugin kit 1.1.1). Not an Eddie target.
foreach (glob(__DIR__ . '/class-*.php') ?: [] as $file) {
    require_once $file;
}

if (function_exists('ap_add_action') && class_exists('AP_Article_Schema_Hooks')) {
    AP_Article_Schema_Hooks::register();
}

if (class_exists('AP_Article_Schema_Kit')) {
    AP_Article_Schema_Kit::boot(
        dirname(__DIR__) . '/ap-article-schema.php',
        'article_schema_kit_schema',
        defined('AP_ARTICLE_SCHEMA_VERSION') ? (string) AP_ARTICLE_SCHEMA_VERSION : '0',
        static function (AP_DB $db): bool {
            $ok = true;
            $ok = (!class_exists('AP_Article_Schema_Store') || AP_Article_Schema_Store::install($db) !== false) && $ok;
            return $ok;
        }
    );
}
