<?php
declare(strict_types=1);

class AP_Callouts_Uninstall
{
    public static function run(AP_DB $db): bool
    {
        return AP_Callouts_Kit::uninstall($db, ['callouts_settings'], 'callouts_', ['callouts_kit_schema']);
    }
}
