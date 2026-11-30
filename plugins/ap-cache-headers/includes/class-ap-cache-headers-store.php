<?php
declare(strict_types=1);

class AP_Cache_Headers_Store
{
    public static function install(AP_DB $db): bool
    {
        $sql = 'CREATE TABLE IF NOT EXISTS ' . $db->table('cache_headers_settings') . ' (' .
            'id INTEGER PRIMARY KEY AUTOINCREMENT, ' .
            'name TEXT NOT NULL UNIQUE, ' .
            "setting_value TEXT NOT NULL DEFAULT ''" .
        ')';
        return AP_Cache_Headers_Kit::schema($db, $sql);
    }

    public static function set(string $name, string $value, AP_DB $db): bool
    {
        $table = $db->table('cache_headers_settings');
        $safeName = str_replace("'", "''", $name);
        $stmt = $db->query("SELECT id FROM {$table} WHERE name = '{$safeName}'");
        $exists = ($stmt !== false && $stmt->fetch() !== false);

        if ($exists) {
            return $db->update('cache_headers_settings', ['setting_value' => $value], ['name' => $name]) !== false;
        }
        return $db->insert('cache_headers_settings', ['name' => $name, 'setting_value' => $value]) !== false;
    }

    public static function get(string $name, AP_DB $db, string $default = ''): string
    {
        $table = $db->table('cache_headers_settings');
        $safeName = str_replace("'", "''", $name);
        $stmt = $db->query("SELECT setting_value FROM {$table} WHERE name = '{$safeName}'");
        if ($stmt !== false) {
            $data = $stmt->fetch();
            if ($data) {
                return (string) $data->setting_value;
            }
        }
        return $default;
    }

    public static function all(AP_DB $db): array
    {
        $result = [];
        $table = $db->table('cache_headers_settings');
        $stmt = $db->query("SELECT name, setting_value FROM {$table}");
        if ($stmt !== false) {
            foreach ($stmt as $row) {
                $result[$row->name] = $row->setting_value;
            }
        }
        return $result;
    }
}
