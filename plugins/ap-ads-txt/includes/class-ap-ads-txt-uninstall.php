<?php
declare(strict_types=1);

class AP_Ads_Txt_Uninstall {
    public static function run(AP_DB $db): bool {
        return AP_Ads_Txt_Kit::uninstall($db, ['ads_txt_settings'], 'ads_txt_', ['ads_txt_kit_schema']);
    }
}
