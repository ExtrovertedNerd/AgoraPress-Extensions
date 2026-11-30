<?php
declare(strict_types=1);

class AP_Hreflang_Uninstall {
    public static function run(AP_DB $db): bool {
        return AP_Hreflang_Kit::uninstall($db, ['hreflang_groups', 'hreflang_members'], 'hreflang_', ['hreflang_kit_schema']);
    }
}
