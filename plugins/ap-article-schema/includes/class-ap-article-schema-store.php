<?php
declare(strict_types=1);

class AP_Article_Schema_Store {
    public static function install(AP_DB $db): bool {
        $sql = sprintf(
            'CREATE TABLE IF NOT EXISTS %s (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT NOT NULL UNIQUE, setting_value TEXT NOT NULL DEFAULT \'\')',
            $db->table('article_schema_settings')
        );
        return AP_Article_Schema_Kit::schema($db, $sql);
    }

    public static function set(string $name, string $value, AP_DB $db): bool {
        $table = 'article_schema_settings';
        $sql = sprintf(
            "SELECT id FROM %s WHERE name = '%s'",
            $db->table($table),
            $name
        );
        $stmt = $db->query($sql);
        if ($stmt === false) {
            return false;
        }
        if ($stmt->fetch()) {
            return $db->update($table, ['setting_value' => $value], ['name' => $name]) !== false;
        }
        return $db->insert($table, ['name' => $name, 'setting_value' => $value]) !== false;
    }

    public static function get(string $name, AP_DB $db, string $default = ''): string {
        $sql = sprintf(
            "SELECT setting_value FROM %s WHERE name = '%s'",
            $db->table('article_schema_settings'),
            $name
        );
        $stmt = $db->query($sql);
        if ($stmt === false) {
            return $default;
        }
        $row = $stmt->fetch();
        return $row ? $row->setting_value : $default;
    }

    public static function all(AP_DB $db): array {
        $sql = sprintf(
            'SELECT name, setting_value FROM %s',
            $db->table('article_schema_settings')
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
