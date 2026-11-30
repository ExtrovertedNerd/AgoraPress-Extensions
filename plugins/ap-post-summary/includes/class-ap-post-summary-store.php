<?php
declare(strict_types=1);

class AP_Post_Summary_Store {
    public static function install($db): bool {
        $sql = "CREATE TABLE IF NOT EXISTS " . $db->table('post_summary_items') . " (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            post_id INTEGER NOT NULL UNIQUE,
            heading TEXT NOT NULL,
            points TEXT NOT NULL,
            updated_at TEXT NOT NULL
        )";
        return AP_Post_Summary_Kit::schema($db, $sql);
    }

    public static function save(int $postId, string $points, string $heading, $db): bool {
        $existing = self::get($postId, $db);
        $now = date('c');
        if ($existing) {
            return (bool) $db->update('post_summary_items', [
                'points' => $points,
                'heading' => $heading,
                'updated_at' => $now
            ], ['post_id' => $postId]);
        }
        return (bool) $db->insert('post_summary_items', [
            'post_id' => $postId,
            'points' => $points,
            'heading' => $heading,
            'updated_at' => $now
        ]);
    }

    public static function get(int $postId, $db): ?array {
        $sql = "SELECT * FROM " . $db->table('post_summary_items') . " WHERE post_id = " . (int) $postId;
        $stmt = $db->query($sql);
        if ($stmt === false) {
            return null;
        }
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }
        return get_object_vars($row);
    }

    public static function count($db): int {
        $sql = "SELECT COUNT(*) as cnt FROM " . $db->table('post_summary_items');
        $stmt = $db->query($sql);
        if ($stmt === false) {
            return 0;
        }
        $row = $stmt->fetch();
        return (int) ($row->cnt ?? 0);
    }

    public static function delete(int $postId, $db): bool {
        return (bool) $db->delete('post_summary_items', ['post_id' => $postId]);
    }
}
