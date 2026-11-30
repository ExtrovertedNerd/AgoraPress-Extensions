<?php
declare(strict_types=1);

class AP_Ai_Crawler_Control_Uninstall {
    public static function run(AP_DB $db): bool {
        return AP_Ai_Crawler_Control_Kit::uninstall($db, ['ai_crawler_control_settings'], 'ai_crawler_control_', ['ai_crawler_control_kit_schema']);
    }
}
