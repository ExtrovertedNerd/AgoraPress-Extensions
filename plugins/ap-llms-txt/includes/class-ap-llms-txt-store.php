<?php
declare(strict_types=1);

class AP_Llms_Txt_Store {
    public static function install($db): bool {
        $tSettings = $db->table('llms_txt_settings');
        $tLinks = $db->table('llms_txt_links');
        
        $sqlSettings = "CREATE TABLE IF NOT EXISTS {$tSettings} (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT UNIQUE NOT NULL,
            setting_value TEXT NOT NULL DEFAULT ''
        )";
        
        $sqlLinks = "CREATE TABLE IF NOT EXISTS {$tLinks} (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            section TEXT NOT NULL,
            title TEXT NOT NULL,
            url TEXT NOT NULL,
            note TEXT NOT NULL DEFAULT '',
            sort INTEGER NOT NULL DEFAULT 0
        )";
        
        return AP_Llms_Txt_Kit::schema($db, $sqlSettings, $sqlLinks);
    }

    public static function setSetting(string $name, string $value, $db): bool {
        return AP_Llms_Txt_Kit::upsert($db, 'llms_txt_settings', ['name' => $name], ['setting_value' => $value]);
    }

    public static function getSetting(string $name, $db, string $default = ''): string {
        $t = $db->table('llms_txt_settings');
        $val = $db->getVar("SELECT setting_value FROM {$t} WHERE name = ?", [$name]);
        return ($val !== false && $val !== null) ? (string) $val : $default;
    }

    public static function addLink(array $row, $db): int|false {
        $section = trim($row['section'] ?? '');
        $title = str_replace(["\r", "\n"], '', trim($row['title'] ?? ''));
        $url = trim($row['url'] ?? '');
        $note = str_replace(["\r", "\n"], '', ($row['note'] ?? ''));
        $sort = (int) ($row['sort'] ?? 0);

        if ($section === '' || $title === '' || (!str_starts_with($url, 'http://') && !str_starts_with($url, 'https://'))) {
            return false;
        }

        $ok = $db->insert('llms_txt_links', [
            'section' => $section,
            'title' => $title,
            'url' => $url,
            'note' => $note,
            'sort' => $sort
        ]);
        if ($ok === false) {
            return false;
        }
        return (int) $db->lastInsertId();
    }

    public static function getLink(int $id, $db): ?array {
        $t = $db->table('llms_txt_links');
        $r = $db->getRow("SELECT * FROM {$t} WHERE id = ?", [$id]);
        return $r ? (array) $r : null;
    }

    public static function links($db): array {
        $t = $db->table('llms_txt_links');
        $rows = $db->query("SELECT * FROM {$t} ORDER BY section, sort, id");
        if ($rows === false) {
            return [];
        }
        $res = [];
        foreach ($rows as $r) {
            $res[] = (array) $r;
        }
        return $res;
    }

    public static function deleteLink(int $id, $db): bool {
        return $db->delete('llms_txt_links', ['id' => $id]) !== false;
    }
}
