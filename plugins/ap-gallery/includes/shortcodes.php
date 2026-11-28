<?php

/**
 * [gallery] and [image] shortcodes: posts, pages, forum bodies.
 *
 * @package AP_Gallery
 */

declare(strict_types=1);

if (!defined('AP_ABSPATH')) {
    exit;
}

if (function_exists('ap_add_shortcode')) {
    ap_add_shortcode('gallery', 'apg_shortcode_gallery');
    ap_add_shortcode('image', 'apg_shortcode_image');
}

/**
 * @param array<string, mixed> $atts
 */
function apg_shortcode_gallery(array $atts = [], ?string $content = null, string $tag = 'gallery'): string
{
    $atts = AP_Gallery_Kit::atts($atts);
    $id = trim((string) ($atts['id'] ?? ''));
    $idsRaw = trim((string) ($atts['ids'] ?? ''));
    $display = (string) ($atts['display'] ?? '');
    $interval = (int) ($atts['interval'] ?? 0);
    $size = (string) ($atts['size'] ?? 'medium');
    $cap = (string) ($atts['cap'] ?? '1');
    $filmstrip = (string) ($atts['filmstrip'] ?? '1');
    $limit = (int) ($atts['limit'] ?? 0);
    $page = max(1, (int) ($_GET['apg_page'] ?? 1));

    $items = [];
    $album = null;
    $args = [
        'display' => $display !== '' ? $display : 'grid',
        'size' => $size,
        'cap' => $cap,
        'filmstrip' => $filmstrip,
        'limit' => $limit,
        'page' => $page,
        'per_page' => APG_PAGE,
    ];
    if ($interval > 0) {
        $args['interval'] = $interval;
    }

    if ($idsRaw !== '') {
        $ids = [];
        foreach (explode(',', $idsRaw) as $part) {
            $n = (int) trim($part);
            if ($n > 0) {
                $ids[] = $n;
            }
        }
        $items = apg_hydrate_items($ids);
        if ($display === '') {
            $args['display'] = 'grid';
        }
    } elseif ($id !== '') {
        $album = apg_get_gallery($id);
        if ($album === null || !apg_can_view($album)) {
            return '';
        }
        $items = apg_items_from_album($album);
        $args['album'] = $album;
        if ($display === '') {
            $layout = apg_meta((int) $album->ID, APG_META_LAYOUT, 'grid');
            $args['display'] = $layout !== '' ? $layout : 'grid';
        }
        if ($interval < 1) {
            $stored = (int) apg_meta((int) $album->ID, APG_META_INTERVAL, '0');
            if ($stored > 0) {
                $args['interval'] = $stored;
            }
        }
    } else {
        return '';
    }

    return apg_render_items($items, $args);
}

/**
 * @param array<string, mixed> $atts
 */
function apg_shortcode_image(array $atts = [], ?string $content = null, string $tag = 'image'): string
{
    $atts = AP_Gallery_Kit::atts($atts);
    $id = (int) ($atts['id'] ?? 0);
    if ($id < 1) {
        return '';
    }

    return apg_render_image($id, [
        'size' => (string) ($atts['size'] ?? 'large'),
        'link' => (string) ($atts['link'] ?? 'lightbox'),
        'cap' => (string) ($atts['cap'] ?? '1'),
    ]);
}
