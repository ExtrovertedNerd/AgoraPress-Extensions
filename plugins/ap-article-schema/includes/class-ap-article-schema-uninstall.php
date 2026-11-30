<?php
declare(strict_types=1);

class AP_Article_Schema_Uninstall {
    public static function run(AP_DB $db): bool {
        return AP_Article_Schema_Kit::uninstall($db, ['article_schema_settings'], 'article_schema_', ['article_schema_kit_schema']);
    }
}
