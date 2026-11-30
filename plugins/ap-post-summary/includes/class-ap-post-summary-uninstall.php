<?php
declare(strict_types=1);

class AP_Post_Summary_Uninstall
{
    public static function run(AP_DB $db): bool
    {
        return AP_Post_Summary_Kit::uninstall($db, ['post_summary_items'], 'post_summary_', ['post_summary_kit_schema']);
    }
}
