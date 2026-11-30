<?php

declare(strict_types=1);

// Written by Hand (AgoraPress plugin kit 1.1.1). Not an Eddie target.
foreach (glob(__DIR__ . '/class-*.php') ?: [] as $file) {
    require_once $file;
}

if (function_exists('ap_add_action') && class_exists('AP_Html_Sitemap_Hooks')) {
    AP_Html_Sitemap_Hooks::register();
}

if (class_exists('AP_Html_Sitemap_Kit')) {
    AP_Html_Sitemap_Kit::boot(
        dirname(__DIR__) . '/ap-html-sitemap.php',
        'html_sitemap_kit_schema',
        defined('AP_HTML_SITEMAP_VERSION') ? (string) AP_HTML_SITEMAP_VERSION : '0',
        static function (AP_DB $db): bool {
            $ok = true;
            $ok = (!class_exists('AP_Html_Sitemap_Store') || AP_Html_Sitemap_Store::install($db) !== false) && $ok;
            return $ok;
        }
    );
}
