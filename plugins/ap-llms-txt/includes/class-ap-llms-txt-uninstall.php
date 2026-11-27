<?php
declare(strict_types=1);

class AP_Llms_Txt_Uninstall {
    public static function run(AP_DB $db): bool {
        return AP_Llms_Txt_Kit::uninstall($db, ['llms_txt_settings', 'llms_txt_links'], 'llms_txt_', ['llms_txt_kit_schema']);
    }
}
