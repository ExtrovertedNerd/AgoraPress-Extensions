<?php
declare(strict_types=1);

class AP_Popular_Posts_Ranker {
    public static function top(int $days, int $limit, AP_DB $db, ?string $today = null): array {
        $days = min($days, 365);
        $limit = min($limit, 50);
        
        if ($today === null) {
            $today = date('Y-m-d');
        }
        
        $cutoff = date('Y-m-d', strtotime("-{$days} days", strtotime($today)));
        $table = $db->table('popular_posts_daily');
        
        $sql = "SELECT post_id, SUM(views) AS total_views FROM {$table} WHERE day > '" . addslashes($cutoff) . "' GROUP BY post_id ORDER BY total_views DESC, post_id ASC LIMIT " . (int)$limit;
        
        $res = $db->query($sql);
        if ($res === false) {
            return [];
        }
        
        $results = [];
        foreach ($res as $row) {
            $results[] = [
                'post_id' => (int) $row->post_id,
                'views' => (int) $row->total_views,
            ];
        }
        
        return $results;
    }

    public static function isBot(string $ua): bool {
        return (bool) preg_match('/bot|crawl|spider|slurp|curl|wget/i', $ua);
    }
}
