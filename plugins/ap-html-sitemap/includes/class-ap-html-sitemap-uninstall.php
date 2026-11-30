<?php
declare(strict_types=1);

class AP_Html_Sitemap_Uninstall {
    public static function run(AP_DB $db): bool {
        return AP_Html_Sitemap_Kit::uninstall($db, ['html_sitemap_settings'], 'html_sitemap_', ['html_sitemap_kit_schema']);
    }
}
