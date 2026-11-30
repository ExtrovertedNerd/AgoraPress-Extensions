<?php
declare(strict_types=1);

class AP_Welcome_Email_Store {
    public static function install(AP_DB $db): bool {
        $table = $db->table('welcome_email_settings');
        $sql = "CREATE TABLE IF NOT EXISTS {$table} (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL UNIQUE,
            setting_value TEXT NOT NULL DEFAULT ''
        )";
        return AP_Welcome_Email_Kit::schema($db, $sql);
    }

    public static function set(string $name, string $value, AP_DB $db): bool {
        $table = $db->table('welcome_email_settings');
        $stmt = $db->query("SELECT id FROM {$table} WHERE name = '{$name}'");
        if ($stmt === false) {
            return false;
        }
        $row = $stmt->fetch();
        if ($row) {
            return (bool) $db->update('welcome_email_settings', ['setting_value' => $value], ['name' => $name]);
        }
        return (bool) $db->insert('welcome_email_settings', ['name' => $name, 'setting_value' => $value]);
    }

    public static function get(string $name, AP_DB $db, string $default = ''): string {
        $table = $db->table('welcome_email_settings');
        $stmt = $db->query("SELECT setting_value FROM {$table} WHERE name = '{$name}'");
        if ($stmt === false) {
            return $default;
        }
        $row = $stmt->fetch();
        return $row ? $row->setting_value : $default;
    }

    public static function all(AP_DB $db): array {
        $table = $db->table('welcome_email_settings');
        $stmt = $db->query("SELECT name, setting_value FROM {$table}");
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
