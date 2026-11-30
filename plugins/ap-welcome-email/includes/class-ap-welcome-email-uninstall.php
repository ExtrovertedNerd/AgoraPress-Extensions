<?php
declare(strict_types=1);

class AP_Welcome_Email_Uninstall {
    public static function run(AP_DB $db): bool {
        return AP_Welcome_Email_Kit::uninstall($db, ['welcome_email_settings'], 'welcome_email_', ['welcome_email_kit_schema']);
    }
}
