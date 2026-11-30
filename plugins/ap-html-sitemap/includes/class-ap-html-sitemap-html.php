<?php
declare(strict_types=1);

class AP_Html_Sitemap_Html {
    public static function render(array $groups): string {
        if (empty($groups)) {
            return '';
        }
        $out = '<nav class="ap-html-sitemap" aria-label="Sitemap">';
        foreach ($groups as $type => $items) {
            $label = match($type) {
                'page' => 'Pages',
                'post' => 'Posts',
                default => ucfirst($type) . 's'
            };
            $out .= '<h2>' . self::esc($label) . '</h2>';
            $out .= '<ul>';
            foreach ($items as $item) {
                $title = self::esc($item['title'] ?? '');
                $url = self::escUrl($item['url'] ?? '');
                $out .= '<li><a href="' . $url . '">' . $title . '</a></li>';
            }
            $out .= '</ul>';
        }
        $out .= '</nav>';
        return $out;
    }

    /**
     * Published, public rows of one post type from the core posts table (ID, post_title, post_name, post_type, ...).
     *
     * @param list<int> $excludeIds
     * @return list<array{id:int,title:string,url:string,type:string}>
     */
    public static function rows(AP_DB $db, string $type, array $excludeIds, int $limit): array {
        $not = $excludeIds ? ' AND ID NOT IN (' . implode(',', array_map('intval', $excludeIds)) . ')' : '';
        $order = $type === 'page' ? 'post_title ASC, ID ASC' : 'post_date_gmt DESC, ID DESC';
        $sql = sprintf(
            "SELECT ID, post_title, post_name, post_type, post_date, post_parent FROM %s WHERE post_status = 'publish' AND post_type = '%s' AND post_password = ''%s ORDER BY %s LIMIT %d",
            $db->table('posts'),
            $type === 'page' ? 'page' : 'post',
            $not,
            $order,
            max(1, $limit)
        );
        $stmt = $db->query($sql);
        if ($stmt === false) {
            return [];
        }
        $rows = [];
        foreach ($stmt as $row) {
            $id = (int) $row->ID;
            $url = '/?p=' . $id;
            if (function_exists('ap_get_permalink') && class_exists('AP_Post')) {
                $url = (string) ap_get_permalink(AP_Post::fromRow($row), $db);
            }
            $rows[] = ['id' => $id, 'title' => (string) $row->post_title, 'url' => $url, 'type' => (string) $row->post_type];
        }
        return $rows;
    }

    public static function shortcode(array $atts = []): string {
        $db = function_exists('ap_db') ? ap_db() : null;
        if (!$db) {
            return '';
        }

        $excludeIds = AP_Html_Sitemap_Tree::ids(AP_Html_Sitemap_Store::get('exclude_ids', $db, ''));
        $limit = (int) AP_Html_Sitemap_Store::get('post_limit', $db, '10');
        if ($limit <= 0) {
            $limit = 10;
        }

        $rows = [];
        if (AP_Html_Sitemap_Store::get('show_pages', $db, '1') === '1') {
            $rows = array_merge($rows, self::rows($db, 'page', $excludeIds, $limit));
        }
        if (AP_Html_Sitemap_Store::get('show_posts', $db, '1') === '1') {
            $rows = array_merge($rows, self::rows($db, 'post', $excludeIds, $limit));
        }

        return self::render(AP_Html_Sitemap_Tree::group($rows, $excludeIds, $limit));
    }

    private static function esc(string $s): string {
        if (function_exists('ap_esc_html')) {
            return ap_esc_html($s);
        }
        return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    }

    private static function escUrl(string $s): string {
        if (function_exists('ap_esc_url')) {
            return ap_esc_url($s);
        }
        return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    }
}
