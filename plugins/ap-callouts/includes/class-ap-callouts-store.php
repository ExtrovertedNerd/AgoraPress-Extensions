<?php
declare(strict_types=1);

class AP_Callouts_Store
{
    public static function install(AP_DB $db): bool
    {
        $sql = "CREATE TABLE IF NOT EXISTS " . $db->table('callouts_settings') . " (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL UNIQUE,
            setting_value TEXT NOT NULL DEFAULT ''
        )";
        return AP_Callouts_Kit::schema($db, $sql);
    }

    public static function set(string $name, string $value, AP_DB $db): bool
    {
        $table = $db->table('callouts_settings');
        $row = $db->getRow("SELECT id FROM {$table} WHERE name = ?", [$name]);
        if ($row) {
            return $db->update('callouts_settings', ['setting_value' => $value], ['name' => $name]) !== false;
        }
        return $db->insert('callouts_settings', ['name' => $name, 'setting_value' => $value]) !== false;
    }

    public static function get(string $name, AP_DB $db, string $default = ''): string
    {
        $table = $db->table('callouts_settings');
        $row = $db->getRow("SELECT setting_value FROM {$table} WHERE name = ?", [$name]);
        if ($row) {
            return (string) $row->setting_value;
        }
        return $default;
    }

    public static function all(AP_DB $db): array
    {
        $table = $db->table('callouts_settings');
        $rows = $db->query("SELECT name, setting_value FROM {$table}");
        $result = [];
        if ($rows !== false) {
            foreach ($rows as $r) {
                $result[$r->name] = $r->setting_value;
            }
        }
        return $result;
    }
}
