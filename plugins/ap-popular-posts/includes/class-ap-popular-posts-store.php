<?php
declare(strict_types=1);

class AP_Popular_Posts_Store {
    public static function install($db): bool {
        $sqlDaily = "CREATE TABLE IF NOT EXISTS " . $db->table('popular_posts_daily') . " (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            post_id INTEGER NOT NULL,
            day TEXT NOT NULL,
            views INTEGER NOT NULL DEFAULT 0,
            UNIQUE(post_id, day)
        )";

        $sqlSettings = "CREATE TABLE IF NOT EXISTS " . $db->table('popular_posts_settings') . " (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT UNIQUE NOT NULL,
            setting_value TEXT NOT NULL
        )";

        // One row per visitor and post for the last half hour, so a refresh does not count twice (QA AP-102).
        $sqlSeen = "CREATE TABLE IF NOT EXISTS " . $db->table('popular_posts_seen') . " (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            visitor TEXT NOT NULL,
            post_id INTEGER NOT NULL,
            seen_at INTEGER NOT NULL,
            UNIQUE(visitor, post_id)
        )";

        return AP_Popular_Posts_Kit::schema($db, $sqlDaily, $sqlSettings, $sqlSeen);
    }

    public static function hit(int $postId, string $day, $db): bool {
        if ($postId < 1 || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $day)) {
            return false;
        }
        $table = 'popular_posts_daily';
        $safeDay = addslashes($day);
        $res = $db->query("SELECT views FROM " . $db->table($table) . " WHERE post_id = " . (int)$postId . " AND day = '{$safeDay}'");
        if ($res !== false) {
            $row = $res->fetch();
            if ($row !== false) {
                return $db->update($table, ['views' => (int)$row->views + 1], ['post_id' => $postId, 'day' => $day]) !== false;
            }
        }
        return $db->insert($table, ['post_id' => $postId, 'day' => $day, 'views' => 1]) !== false;
    }

    public static function views(int $postId, string $day, $db): int {
        $table = 'popular_posts_daily';
        $safeDay = addslashes($day);
        $res = $db->query("SELECT views FROM " . $db->table($table) . " WHERE post_id = " . (int)$postId . " AND day = '{$safeDay}'");
        if ($res === false) return 0;
        $row = $res->fetch();
        if ($row === false) return 0;
        return (int) $row->views;
    }

    public static function rows($db): int {
        $table = 'popular_posts_daily';
        $res = $db->query("SELECT COUNT(*) as cnt FROM " . $db->table($table));
        if ($res === false) return 0;
        $row = $res->fetch();
        if ($row === false) return 0;
        return (int) $row->cnt;
    }

    public static function prune(string $beforeDay, $db): int {
        $table = 'popular_posts_daily';
        $safeDay = addslashes($beforeDay);
        $res = $db->query("DELETE FROM " . $db->table($table) . " WHERE day < '{$safeDay}'");
        if ($res === false) return 0;
        return (int) $res->rowCount();
    }

    /** Days of history kept; the longest shortcode window is 365 days. */
    public const KEEP_DAYS = 366;
    /** Seconds a repeat view by the same visitor is ignored. */
    public const SEEN_WINDOW = 1800;

    /** Delete daily rows older than KEEP_DAYS, at most once per day. Returns the number of rows removed. */
    public static function maybePrune(string $today, $db): int {
        if (self::getSetting('last_prune', $db, '') === $today) {
            return 0;
        }
        self::setSetting('last_prune', $today, $db);
        return self::prune(gmdate('Y-m-d', strtotime($today . ' UTC') - self::KEEP_DAYS * 86400), $db);
    }

    /**
     * True when this visitor already viewed this post inside the window. Otherwise records the visit and returns false.
     * The visitor key is a one-way hash; rows older than the window are deleted here.
     */
    public static function seen(string $visitor, int $postId, int $now, $db): bool {
        $table = 'popular_posts_seen';
        $db->query('DELETE FROM ' . $db->table($table) . ' WHERE seen_at < ?', [$now - self::SEEN_WINDOW]);
        $at = $db->getVar('SELECT seen_at FROM ' . $db->table($table) . ' WHERE visitor = ? AND post_id = ?', [$visitor, $postId]);
        if ($at !== null && $at !== false) {
            return true;
        }
        AP_Popular_Posts_Kit::upsert($db, $table, ['visitor' => $visitor, 'post_id' => $postId], ['seen_at' => $now]);
        return false;
    }

    public static function deletePost(int $postId, $db): bool {
        $table = 'popular_posts_daily';
        return $db->delete($table, ['post_id' => $postId]) !== false;
    }

    public static function setSetting(string $name, string $value, $db): bool {
        $table = 'popular_posts_settings';
        $safeName = addslashes($name);
        $res = $db->query("SELECT id FROM " . $db->table($table) . " WHERE name = '{$safeName}'");
        if ($res !== false) {
            $row = $res->fetch();
            if ($row !== false) {
                return $db->update($table, ['setting_value' => $value], ['name' => $name]) !== false;
            }
        }
        return $db->insert($table, ['name' => $name, 'setting_value' => $value]) !== false;
    }

    public static function getSetting(string $name, $db, string $default = ''): string {
        $table = 'popular_posts_settings';
        $safeName = addslashes($name);
        $res = $db->query("SELECT setting_value FROM " . $db->table($table) . " WHERE name = '{$safeName}'");
        if ($res === false) return $default;
        $row = $res->fetch();
        if ($row === false) return $default;
        return (string) $row->setting_value;
    }
}
