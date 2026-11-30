<?php
declare(strict_types=1);

class AP_Old_Post_Notice_Store
{
    public static function install(AP_DB $db): bool
    {
        $sql = 'CREATE TABLE IF NOT EXISTS old_post_notice_settings (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT NOT NULL UNIQUE, setting_value TEXT NOT NULL DEFAULT \'\')';
        return AP_Old_Post_Notice_Kit::schema($db, $sql);
    }

    public static function set(string $name, string $value, AP_DB $db): bool
    {
        $table = 'old_post_notice_settings';
        $res = $db->query('SELECT id FROM ' . $db->table($table) . " WHERE name = '" . addslashes($name) . "'");
        $exists = false;
        if ($res !== false) {
            foreach ($res as $row) {
                $exists = true;
                break;
            }
        }
        if ($exists) {
            return $db->update($table, ['setting_value' => $value], ['name' => $name]) !== false;
        }
        return $db->insert($table, ['name' => $name, 'setting_value' => $value]) !== false;
    }

    public static function get(string $name, AP_DB $db, string $default = ''): string
    {
        $table = 'old_post_notice_settings';
        $res = $db->query('SELECT setting_value FROM ' . $db->table($table) . " WHERE name = '" . addslashes($name) . "'");
        if ($res !== false) {
            foreach ($res as $row) {
                return $row->setting_value ?? $default;
            }
        }
        return $default;
    }

    public static function all(AP_DB $db): array
    {
        $table = 'old_post_notice_settings';
        $res = $db->query('SELECT name, setting_value FROM ' . $db->table($table));
        if ($res === false) {
            return [];
        }
        $result = [];
        foreach ($res as $row) {
            $result[$row->name] = $row->setting_value;
        }
        return $result;
    }
}
