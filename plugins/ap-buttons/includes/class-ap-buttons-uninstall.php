<?php
declare(strict_types=1);

class AP_Buttons_Uninstall {
    public static function run(AP_DB $db): bool {
        return AP_Buttons_Kit::uninstall($db, ['buttons_settings'], 'buttons_', ['buttons_kit_schema']);
    }
}
