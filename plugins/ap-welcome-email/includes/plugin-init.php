<?php

declare(strict_types=1);

// Written by Hand (AgoraPress plugin kit 1.1.1). Not an Eddie target.
foreach (glob(__DIR__ . '/class-*.php') ?: [] as $file) {
    require_once $file;
}

if (function_exists('ap_add_action') && class_exists('AP_Welcome_Email_Hooks')) {
    AP_Welcome_Email_Hooks::register();
}

if (class_exists('AP_Welcome_Email_Kit')) {
    AP_Welcome_Email_Kit::boot(
        dirname(__DIR__) . '/ap-welcome-email.php',
        'welcome_email_kit_schema',
        defined('AP_WELCOME_EMAIL_VERSION') ? (string) AP_WELCOME_EMAIL_VERSION : '0',
        static function (AP_DB $db): bool {
            $ok = true;
            $ok = (!class_exists('AP_Welcome_Email_Store') || AP_Welcome_Email_Store::install($db) !== false) && $ok;
            return $ok;
        }
    );
}
