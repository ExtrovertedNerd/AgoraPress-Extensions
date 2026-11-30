<?php
declare(strict_types=1);

class AP_Old_Post_Notice_Uninstall
{
    public static function run(AP_DB $db): bool
    {
        return AP_Old_Post_Notice_Kit::uninstall($db, ['old_post_notice_settings'], 'old_post_notice_', ['old_post_notice_kit_schema']);
    }
}
