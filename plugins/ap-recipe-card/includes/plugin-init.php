<?php

declare(strict_types=1);

// Written by Hand (AgoraPress plugin kit 1.0.0). Not an Eddie target.
foreach (glob(__DIR__ . '/class-*.php') ?: [] as $file) {
    require_once $file;
}

if (function_exists('ap_add_action') && class_exists('AP_Recipe_Card_Hooks')) {
    AP_Recipe_Card_Hooks::register();
}

if (class_exists('AP_Recipe_Card_Kit')) {
    AP_Recipe_Card_Kit::boot(
        dirname(__DIR__) . '/ap-recipe-card.php',
        'recipe_card_kit_schema',
        defined('AP_RECIPE_CARD_VERSION') ? (string) AP_RECIPE_CARD_VERSION : '0',
        static function (AP_DB $db): bool {
            $ok = true;
            $ok = (!class_exists('AP_Recipe_Card_Store') || AP_Recipe_Card_Store::install($db) !== false) && $ok;
            return $ok;
        }
    );
}
