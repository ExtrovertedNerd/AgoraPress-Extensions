<?php
declare(strict_types=1);

class AP_Chat_Button_Store {
    public static function install(AP_DB $db): bool {
        $sql = 'CREATE TABLE IF NOT EXISTS ' . $db->table('chat_button_settings') . ' (' .
            'id INTEGER PRIMARY KEY AUTOINCREMENT, ' .
            'name TEXT NOT NULL UNIQUE, ' .
            'setting_value TEXT NOT NULL DEFAULT \'\'' .
        ')';
        return AP_Chat_Button_Kit::schema($db, $sql);
    }

    public static function set(string $name, string $value, AP_DB $db): bool {
        $updated = $db->update('chat_button_settings', ['setting_value' => $value], ['name' => $name]);
        if ($updated === false) {
            return false;
        }
        if ($updated > 0) {
            return true;
        }
        return $db->insert('chat_button_settings', ['name' => $name, 'setting_value' => $value]) !== false;
    }

    public static function get(string $name, AP_DB $db, string $default = ''): string {
        $sql = 'SELECT setting_value FROM ' . $db->table('chat_button_settings') . ' WHERE name = ?';
        $stmt = $db->query($sql, [$name]);
        if ($stmt === false) {
            return $default;
        }
        foreach ($stmt as $row) {
            return (string) $row->setting_value;
        }
        return $default;
    }

    public static function all(AP_DB $db): array {
        $result = [];
        $sql = 'SELECT name, setting_value FROM ' . $db->table('chat_button_settings');
        $stmt = $db->query($sql);
        if ($stmt === false) {
            return $result;
        }
        foreach ($stmt as $row) {
            $result[(string) $row->name] = (string) $row->setting_value;
        }
        return $result;
    }
}
