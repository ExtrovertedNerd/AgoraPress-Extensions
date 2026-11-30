<?php
declare(strict_types=1);

class AP_Email_Obfuscate_Store
{
    public static function install(AP_DB $db): bool
    {
        $sql = sprintf(
            "CREATE TABLE IF NOT EXISTS %s (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL UNIQUE,
                setting_value TEXT NOT NULL DEFAULT ''
            )",
            $db->table('email_obfuscate_settings')
        );
        return AP_Email_Obfuscate_Kit::schema($db, $sql);
    }

    public static function set(string $name, string $value, AP_DB $db): bool
    {
        $table = $db->table('email_obfuscate_settings');
        $stmt = $db->query("SELECT id FROM {$table} WHERE name = ?", [$name]);
        if ($stmt !== false) {
            $row = $stmt->fetch();
            if ($row !== false) {
                return $db->update('email_obfuscate_settings', ['setting_value' => $value], ['name' => $name]) !== false;
            }
        }
        return $db->insert('email_obfuscate_settings', ['name' => $name, 'setting_value' => $value]) !== false;
    }

    public static function get(string $name, AP_DB $db, string $default = ''): string
    {
        $table = $db->table('email_obfuscate_settings');
        $stmt = $db->query("SELECT setting_value FROM {$table} WHERE name = ?", [$name]);
        if ($stmt !== false) {
            $row = $stmt->fetch();
            if ($row !== false) {
                return is_object($row) ? (string) $row->setting_value : (string) ($row['setting_value'] ?? $default);
            }
        }
        return $default;
    }

    public static function all(AP_DB $db): array
    {
        $table = $db->table('email_obfuscate_settings');
        $stmt = $db->query("SELECT name, setting_value FROM {$table}");
        
        $result = [];
        if ($stmt !== false) {
            while ($row = $stmt->fetch()) {
                if ($row === false) break;
                if (is_object($row)) {
                    $result[$row->name] = $row->setting_value;
                } elseif (is_array($row)) {
                    $result[$row['name']] = $row['setting_value'];
                }
            }
        }
        return $result;
    }
}
