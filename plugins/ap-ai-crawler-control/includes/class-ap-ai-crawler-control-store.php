<?php
declare(strict_types=1);

class AP_Ai_Crawler_Control_Store {
    private const TABLE = 'ai_crawler_control_settings';

    public static function install(AP_DB $db): bool {
        $sql = sprintf(
            "CREATE TABLE IF NOT EXISTS %s (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL UNIQUE,
                setting_value TEXT NOT NULL DEFAULT ''
            )",
            $db->table(self::TABLE)
        );
        return AP_Ai_Crawler_Control_Kit::schema($db, $sql);
    }

    public static function set(string $name, string $value, AP_DB $db): bool {
        $table = $db->table(self::TABLE);
        $rows = $db->query("SELECT id FROM {$table} WHERE name = '" . addslashes($name) . "'");
        if ($rows !== false) {
            foreach ($rows as $row) {
                return $db->update(self::TABLE, ['setting_value' => $value], ['name' => $name]) !== false;
            }
        }
        return $db->insert(self::TABLE, ['name' => $name, 'setting_value' => $value]) !== false;
    }

    public static function get(string $name, AP_DB $db, string $default = ''): string {
        $table = $db->table(self::TABLE);
        $rows = $db->query("SELECT setting_value FROM {$table} WHERE name = '" . addslashes($name) . "'");
        if ($rows !== false) {
            foreach ($rows as $row) {
                return $row->setting_value ?? $default;
            }
        }
        return $default;
    }

    public static function all(AP_DB $db): array {
        $table = $db->table(self::TABLE);
        $rows = $db->query("SELECT name, setting_value FROM {$table}");
        if ($rows === false) {
            return [];
        }
        $result = [];
        foreach ($rows as $row) {
            $result[$row->name] = $row->setting_value;
        }
        return $result;
    }
}
