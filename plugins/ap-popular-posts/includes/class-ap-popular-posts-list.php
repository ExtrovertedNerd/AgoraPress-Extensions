<?php
declare(strict_types=1);

class AP_Popular_Posts_List {
    public static function render(array $rows, bool $showViews): string {
        if (empty($rows)) {
            return '';
        }

        $escHtml = function_exists('ap_esc_html') ? 'ap_esc_html' : function($s) {
            return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
        };
        $escAttr = function_exists('ap_esc_attr') ? 'ap_esc_attr' : function($s) {
            return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
        };

        $html = '<ol class="ap-popular-posts">';
        foreach ($rows as $row) {
            $title = $escHtml($row['title'] ?? '');
            $url = $escAttr($row['url'] ?? '#');
            $views = (int) ($row['views'] ?? 0);

            $html .= '<li><a href="' . $url . '">' . $title . '</a>';
            if ($showViews) {
                $html .= ' <span>' . $views . ' views</span>';
            }
            $html .= '</li>';
        }
        $html .= '</ol>';

        return $html;
    }

    public static function shortcode(array $atts): string {
        $db = function_exists('ap_db') ? ap_db() : null;
        if (!$db) {
            return '';
        }

        // The editor stores quotes as &quot; or curly quotes; strip them first (QA AP-098).
        $atts = AP_Popular_Posts_Kit::atts($atts);
        // Defaults come from the settings page; shortcode attributes override them.
        $atts = array_merge([
            'days' => AP_Popular_Posts_Store::getSetting('default_days', $db, '7'),
            'limit' => AP_Popular_Posts_Store::getSetting('default_limit', $db, '5'),
            'show_views' => AP_Popular_Posts_Store::getSetting('show_views', $db, '1'),
        ], $atts);
        $days = max(1, min(365, (int) $atts['days']));
        $limit = max(1, min(50, (int) $atts['limit']));
        $showViews = !in_array(strtolower(trim((string) $atts['show_views'])), ['0', 'false', 'no', 'off', ''], true);

        $top = AP_Popular_Posts_Ranker::top($days, 50, $db, gmdate('Y-m-d'));
        if (empty($top)) {
            return '';
        }

        // Only published posts without a password are listed (drafts, private and protected posts never appear).
        $postIds = array_map('intval', array_column($top, 'post_id'));
        $idsStr = implode(',', $postIds);
        $sql = "SELECT ID, post_title FROM " . $db->table('posts')
            . " WHERE ID IN ({$idsStr}) AND post_status = 'publish' AND (post_password IS NULL OR post_password = '')";
        $stmt = $db->query($sql);

        $postsMap = [];
        if ($stmt !== false) {
            foreach ($stmt as $post) {
                $postsMap[(int) $post->ID] = (string) $post->post_title;
            }
        }

        $rows = [];
        foreach ($top as $item) {
            $pid = (int) $item['post_id'];
            if (!isset($postsMap[$pid])) {
                continue;
            }
            $rows[] = [
                'post_id' => $pid,
                'title' => $postsMap[$pid],
                'url' => function_exists('ap_get_permalink') ? ap_get_permalink($pid, $db) : '#' . $pid,
                'views' => (int) $item['views'],
            ];
            if (count($rows) >= $limit) {
                break;
            }
        }

        // A block: the kit closes the editor's <p> around it (QA AP-099).
        return AP_Popular_Posts_Kit::block(self::render($rows, $showViews));
    }
}
