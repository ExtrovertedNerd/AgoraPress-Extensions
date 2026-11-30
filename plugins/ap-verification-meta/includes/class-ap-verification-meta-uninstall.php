<?php
declare(strict_types=1);

class AP_Verification_Meta_Uninstall {
    public static function run(AP_DB $db): bool {
        return AP_Verification_Meta_Kit::uninstall($db, ['verification_meta_settings'], 'verification_meta_', ['verification_meta_kit_schema']);
    }
}
