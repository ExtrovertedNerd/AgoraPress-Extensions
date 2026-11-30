<?php
declare(strict_types=1);

class AP_Hreflang_Store {
    public static function install($db): bool {
        return AP_Hreflang_Kit::schema($db,
            "CREATE TABLE IF NOT EXISTS " . $db->table('hreflang_groups') . " (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                created_at TEXT NOT NULL
            )",
            "CREATE TABLE IF NOT EXISTS " . $db->table('hreflang_members') . " (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                group_id INTEGER NOT NULL,
                post_id INTEGER NOT NULL UNIQUE,
                lang TEXT NOT NULL
            )"
        );
    }

    public static function newGroup($db): int|false {
        $res = $db->insert('hreflang_groups', ['created_at' => date('Y-m-d H:i:s')]);
        if ($res === false) {
            return false;
        }
        return (int) $db->lastInsertId();
    }

    /** True for a post that exists and is not in the trash (any other status may be linked). */
    public static function postExists(int $postId, $db): bool {
        $post = function_exists('ap_get_post') ? ap_get_post($postId, $db) : null;
        return $post !== null && !in_array((string) $post->post_status, ['trash', 'auto-draft'], true);
    }

    public static function groupExists(int $group, $db): bool {
        return (int) $db->getVar('SELECT COUNT(*) FROM ' . $db->table('hreflang_groups') . ' WHERE id = ?', [$group]) > 0;
    }

    /** Remove a group that has no members (used when a save fails after the group was created). */
    public static function deleteGroup(int $group, $db): bool {
        if ((int) $db->getVar('SELECT COUNT(*) FROM ' . $db->table('hreflang_members') . ' WHERE group_id = ?', [$group]) > 0) {
            return false;
        }
        return $db->delete('hreflang_groups', ['id' => $group]) !== false;
    }

    public static function link(int $group, int $postId, string $lang, $db): bool {
        if (!AP_Hreflang_Groups::validLang($lang)) {
            return false;
        }

        $sql = "SELECT id FROM " . $db->table('hreflang_members') . " WHERE group_id = " . (int)$group . " AND lang = '" . $lang . "' AND post_id != " . (int)$postId;
        $res = $db->query($sql);
        if ($res === false) {
            return false;
        }
        if ($res->fetchObject()) {
            return false;
        }

        $sql = "SELECT id FROM " . $db->table('hreflang_members') . " WHERE post_id = " . (int)$postId;
        $res = $db->query($sql);
        if ($res === false) {
            return false;
        }
        $exists = $res->fetchObject();
        if ($exists) {
            return $db->update('hreflang_members', ['group_id' => $group, 'lang' => $lang], ['post_id' => $postId]) !== false;
        }
        return $db->insert('hreflang_members', ['group_id' => $group, 'post_id' => $postId, 'lang' => $lang]) !== false;
    }

    public static function members(int $group, $db): array {
        $sql = "SELECT * FROM " . $db->table('hreflang_members') . " WHERE group_id = " . (int)$group . " ORDER BY lang";
        $res = $db->query($sql);
        if ($res === false) {
            return [];
        }
        $rows = [];
        foreach ($res as $row) {
            $rows[] = get_object_vars($row);
        }
        return $rows;
    }

    public static function groupOf(int $postId, $db): ?int {
        $sql = "SELECT group_id FROM " . $db->table('hreflang_members') . " WHERE post_id = " . (int)$postId;
        $res = $db->query($sql);
        if ($res === false) {
            return null;
        }
        $row = $res->fetchObject();
        if ($row === false) {
            return null;
        }
        return (int) $row->group_id;
    }

    public static function unlink(int $postId, $db): bool {
        return $db->delete('hreflang_members', ['post_id' => $postId]) !== false;
    }
}
