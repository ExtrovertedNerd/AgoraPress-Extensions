<?php
declare(strict_types=1);

class AP_Cache_Headers_Uninstall
{
    public static function run(AP_DB $db): bool
    {
        return AP_Cache_Headers_Kit::uninstall($db, ['cache_headers_settings'], 'cache_headers_', ['cache_headers_kit_schema']);
    }
}
