<?php
declare(strict_types=1);

class AP_Security_Txt_Uninstall
{
    public static function run(AP_DB $db): bool
    {
        return AP_Security_Txt_Kit::uninstall($db, ['security_txt_settings'], 'security_txt_', ['security_txt_kit_schema']);
    }
}
