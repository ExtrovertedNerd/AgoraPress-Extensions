<?php
declare(strict_types=1);

class AP_Email_Obfuscate_Uninstall
{
    public static function run(AP_DB $db): bool
    {
        return AP_Email_Obfuscate_Kit::uninstall($db, ['email_obfuscate_settings'], 'email_obfuscate_', ['email_obfuscate_kit_schema']);
    }
}
