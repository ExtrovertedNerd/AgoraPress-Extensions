<?php
declare(strict_types=1);

class AP_Html_Sitemap_Store {
    public static function install(AP_DB $db): bool {
        $sql = sprintf(
            "CREATE TABLE IF NOT EXISTS %s (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL UNIQUE,
                setting_value TEXT NOT NULL DEFAULT ''
            )",
            $db->table('html_sitemap_settings')
        );
        return AP_Html_Sitemap_Kit::schema($db, $sql);
    }

    public static function set(string $name, string $value, AP_DB $db): bool {
        return AP_Html_Sitemap_Kit::upsert($db, 'html_sitemap_settings', ['name' => $name], ['setting_value' => $value]);
    }

    public static function get(string $name, AP_DB $db, string $default = ''): string {
        $sql = sprintf(
            "SELECT setting_value FROM %s WHERE name = '%s'",
            $db->table('html_sitemap_settings'),
            str_replace("'", "''", $name)
        );
        $stmt = $db->query($sql);
        if ($stmt === false) {
            return $default;
        }
        foreach ($stmt as $row) {
            return $row->setting_value;
        }
        return $default;
    }

    public static function all(AP_DB $db): array {
        $sql = sprintf(
            "SELECT name, setting_value FROM %s",
            $db->table('html_sitemap_settings')
        );
        $stmt = $db->query($sql);
        if ($stmt === false) {
            return [];
        }
        $result = [];
        foreach ($stmt as $row) {
            $result[$row->name] = $row->setting_value;
        }
        return $result;
    }
}
