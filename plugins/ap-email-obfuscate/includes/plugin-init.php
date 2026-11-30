<?php

declare(strict_types=1);

// Written by Hand (AgoraPress plugin kit 1.1.1). Not an Eddie target.
foreach (glob(__DIR__ . '/class-*.php') ?: [] as $file) {
    require_once $file;
}

if (function_exists('ap_add_action') && class_exists('AP_Email_Obfuscate_Hooks')) {
    AP_Email_Obfuscate_Hooks::register();
}

if (class_exists('AP_Email_Obfuscate_Kit')) {
    AP_Email_Obfuscate_Kit::boot(
        dirname(__DIR__) . '/ap-email-obfuscate.php',
        'email_obfuscate_kit_schema',
        defined('AP_EMAIL_OBFUSCATE_VERSION') ? (string) AP_EMAIL_OBFUSCATE_VERSION : '0',
        static function (AP_DB $db): bool {
            $ok = true;
            $ok = (!class_exists('AP_Email_Obfuscate_Store') || AP_Email_Obfuscate_Store::install($db) !== false) && $ok;
            return $ok;
        }
    );
}
