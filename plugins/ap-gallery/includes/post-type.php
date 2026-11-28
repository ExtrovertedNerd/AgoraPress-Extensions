<?php

/**
 * Custom post type + album queries.
 *
 * @package AP_Gallery
 */

declare(strict_types=1);

if (!defined('AP_ABSPATH')) {
    exit;
}

function apg_register_post_type(): void
{
    if (!function_exists('ap_register_post_type')) {
        return;
    }
    ap_register_post_type(APG_TYPE, [
        'label' => 'Galleries',
        'public' => true,
        'hierarchical' => true,
        'has_archive' => false,
        'supports' => ['title', 'excerpt', 'thumbnail', 'page-attributes'],
        'exclude_from_search' => true,
        'publicly_queryable' => false,
        'show_ui' => false,
        'capability_type' => 'post',
        'rewrite' => false,
    ]);
}

/**
 * @param array<string, mixed> $args
 * @return list<AP_Post>
 */
function apg_query_albums(array $args = []): array
{
    if (!class_exists('AP_Post', false)) {
        return [];
    }
    $q = [
        'post_type' => APG_TYPE,
        'post_status' => $args['post_status'] ?? ['publish', 'draft'],
        'orderby' => (string) ($args['orderby'] ?? 'post_title'),
        'order' => (string) ($args['order'] ?? 'ASC'),
        'limit' => isset($args['limit']) ? (int) $args['limit'] : 50,
        'offset' => max(0, (int) ($args['offset'] ?? 0)),
    ];
    if (array_key_exists('post_parent', $args) && $args['post_parent'] !== null && $args['post_parent'] !== '') {
        $q['post_parent'] = (int) $args['post_parent'];
    }
    $search = trim((string) ($args['s'] ?? ''));
    if ($search === '') {
        return AP_Post::query($q);
    }

    $db = $GLOBALS['apdb'] ?? null;
    if (!$db instanceof AP_DB) {
        return AP_Post::query($q);
    }
    $table = $db->quoteIdentifier($db->table('posts'));
    $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search) . '%';
    $sql = 'SELECT * FROM ' . $table
        . ' WHERE post_type = ? AND (post_title LIKE ? OR post_name LIKE ? OR post_excerpt LIKE ?)';
    $params = [APG_TYPE, $like, $like, $like];
    $status = $q['post_status'];
    if (is_string($status)) {
        $status = [$status];
    }
    if (is_array($status) && $status !== []) {
        $ph = implode(', ', array_fill(0, count($status), '?'));
        $sql .= ' AND post_status IN (' . $ph . ')';
        foreach ($status as $st) {
            $params[] = (string) $st;
        }
    }
    if (isset($q['post_parent'])) {
        $sql .= ' AND post_parent = ?';
        $params[] = (int) $q['post_parent'];
    }
    $orderby = in_array($q['orderby'], ['post_title', 'post_date', 'ID', 'post_name'], true)
        ? $q['orderby']
        : 'post_title';
    $order = strtoupper((string) $q['order']) === 'DESC' ? 'DESC' : 'ASC';
    $sql .= ' ORDER BY ' . $db->quoteIdentifier($orderby) . ' ' . $order;
    $limit = (int) $q['limit'];
    if ($limit > 0) {
        $sql .= ' LIMIT ' . $limit;
        $offset = (int) $q['offset'];
        if ($offset > 0) {
            $sql .= ' OFFSET ' . $offset;
        }
    }
    try {
        $rows = $db->getResults($sql, $params);
    } catch (Throwable) {
        return [];
    }
    $out = [];
    foreach ($rows as $row) {
        if (is_object($row) || is_array($row)) {
            $post = AP_Post::fromRow($row);
            if ($post instanceof AP_Post && $post->ID > 0) {
                $out[] = $post;
            }
        }
    }

    return $out;
}

/**
 * @return list<AP_Post>
 */
function apg_top_level_albums(): array
{
    return apg_query_albums([
        'post_parent' => 0,
        'post_status' => ['publish'],
        'limit' => 50,
        'orderby' => 'post_title',
        'order' => 'ASC',
    ]);
}

/**
 * @return list<AP_Post>
 */
function apg_child_albums(int $parentId): array
{
    if ($parentId < 1) {
        return [];
    }

    return apg_query_albums([
        'post_parent' => $parentId,
        'post_status' => ['publish'],
        'limit' => 50,
        'orderby' => 'post_title',
        'order' => 'ASC',
    ]);
}

/**
 * @return list<array{id:int,title:string,depth:int}>
 */
function apg_album_parent_choices(int $excludeId = 0): array
{
    $all = apg_query_albums([
        'post_status' => ['publish', 'draft'],
        'limit' => 200,
        'orderby' => 'post_title',
        'order' => 'ASC',
    ]);
    $byParent = [];
    foreach ($all as $album) {
        if ($excludeId > 0 && (int) $album->ID === $excludeId) {
            continue;
        }
        $byParent[(int) $album->post_parent][] = $album;
    }
    $out = [];
    $walk = static function (int $parent, int $depth) use (&$walk, &$out, $byParent): void {
        foreach ($byParent[$parent] ?? [] as $album) {
            $out[] = [
                'id' => (int) $album->ID,
                'title' => (string) $album->post_title,
                'depth' => $depth,
            ];
            $walk((int) $album->ID, $depth + 1);
        }
    };
    $walk(0, 0);

    return $out;
}
