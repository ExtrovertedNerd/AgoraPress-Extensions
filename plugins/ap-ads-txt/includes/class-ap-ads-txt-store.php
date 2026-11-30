<?php
declare(strict_types=1);

class AP_Ads_Txt_Store {
    public static function install(AP_DB $db): bool {
        $sql = 'CREATE TABLE IF NOT EXISTS ' . $db->table('ads_txt_settings') . ' (' .
            'id INTEGER PRIMARY KEY AUTOINCREMENT, ' .
            'name TEXT NOT NULL UNIQUE, ' .
            "setting_value TEXT NOT NULL DEFAULT ''" .
        ')';
        return AP_Ads_Txt_Kit::schema($db, $sql);
    }

    public static function set(string $name, string $value, AP_DB $db): bool {
        $table = $db->table('ads_txt_settings');
        $row = $db->getRow("SELECT id FROM {$table} WHERE name = ?", [$name]);
        if ($row) {
            return (bool) $db->update('ads_txt_settings', ['setting_value' => $value], ['name' => $name]);
        }
        return (bool) $db->insert('ads_txt_settings', ['name' => $name, 'setting_value' => $value]);
    }

    public static function get(string $name, AP_DB $db, string $default = ''): string {
        $table = $db->table('ads_txt_settings');
        $row = $db->getRow("SELECT setting_value FROM {$table} WHERE name = ?", [$name]);
        return $row ? $row->setting_value : $default;
    }

    public static function all(AP_DB $db): array {
        $table = $db->table('ads_txt_settings');
        $rows = $db->query("SELECT name, setting_value FROM {$table}");
        if (!$rows) {
            return [];
        }
        $result = [];
        foreach ($rows as $row) {
            $result[$row->name] = $row->setting_value;
        }
        return $result;
    }
}
