<?php
declare(strict_types=1);

class AP_Verification_Meta_Store {
    public static function install(AP_DB $db): bool {
        $sql = sprintf(
            "CREATE TABLE IF NOT EXISTS %s (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT NOT NULL UNIQUE, setting_value TEXT NOT NULL DEFAULT '')",
            $db->table('verification_meta_settings')
        );
        return AP_Verification_Meta_Kit::schema($db, $sql);
    }

    public static function set(string $name, string $value, AP_DB $db): bool {
        $table = $db->table('verification_meta_settings');
        $existing = $db->query("SELECT id FROM {$table} WHERE name = '{$name}'");
        
        if ($existing !== false && $existing->fetch()) {
            return (bool) $db->update('verification_meta_settings', ['setting_value' => $value], ['name' => $name]);
        }
        
        return (bool) $db->insert('verification_meta_settings', ['name' => $name, 'setting_value' => $value]);
    }

    public static function get(string $name, AP_DB $db, string $default = ''): string {
        $table = $db->table('verification_meta_settings');
        $row = $db->query("SELECT setting_value FROM {$table} WHERE name = '{$name}'");
        
        if ($row !== false) {
            $data = $row->fetch();
            if ($data) {
                return $data->setting_value ?? $default;
            }
        }
        return $default;
    }

    public static function all(AP_DB $db): array {
        $table = $db->table('verification_meta_settings');
        $rows = $db->query("SELECT name, setting_value FROM {$table}");
        
        $result = [];
        if ($rows !== false) {
            foreach ($rows as $row) {
                $result[$row->name] = $row->setting_value;
            }
        }
        return $result;
    }
}
