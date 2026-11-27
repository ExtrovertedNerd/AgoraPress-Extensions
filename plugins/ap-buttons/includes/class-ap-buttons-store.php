<?php
declare(strict_types=1);

class AP_Buttons_Store {
    public static function install(AP_DB $db): bool {
        $sql = "CREATE TABLE IF NOT EXISTS " . $db->table('buttons_settings') . " (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL UNIQUE,
            setting_value TEXT NOT NULL DEFAULT ''
        )";
        return AP_Buttons_Kit::schema($db, $sql);
    }

    public static function set(string $name, string $value, AP_DB $db): bool {
        $table = 'buttons_settings';
        $exists = $db->getVar("SELECT id FROM " . $db->table($table) . " WHERE name = '" . addslashes($name) . "' LIMIT 1");
        if ($exists !== false && $exists !== null) {
            return $db->update($table, ['setting_value' => $value], ['name' => $name]) !== false;
        }
        return $db->insert($table, ['name' => $name, 'setting_value' => $value]) !== false;
    }

    public static function get(string $name, AP_DB $db, string $default = ''): string {
        $val = $db->getVar("SELECT setting_value FROM " . $db->table('buttons_settings') . " WHERE name = '" . addslashes($name) . "' LIMIT 1");
        return ($val !== false && $val !== null) ? (string) $val : $default;
    }

    public static function all(AP_DB $db): array {
        $rows = $db->query("SELECT name, setting_value FROM " . $db->table('buttons_settings'));
        if ($rows === false) {
            return [];
        }
        $result = [];
        foreach ($rows as $row) {
            if (is_object($row)) {
                $result[$row->name] = $row->setting_value;
            } elseif (is_array($row)) {
                $result[$row['name']] = $row['setting_value'];
            }
        }
        return $result;
    }
}
