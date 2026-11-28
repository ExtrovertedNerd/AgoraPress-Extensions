<?php

/**
 * Front-end markup for albums, grids, and embeds.
 *
 * @package AP_Gallery
 */

declare(strict_types=1);

if (!defined('AP_ABSPATH')) {
    exit;
}

/**
 * @param list<array{id: int, caption: string, alt: string, url: string, thumb: string, medium: string, srcset: string}> $items
 * @param array<string, mixed> $args
 */
function apg_render_items(array $items, array $args = []): string
{
    if ($items === []) {
        return '';
    }
    $display = (string) ($args['display'] ?? 'grid');
    if (!in_array($display, ['single', 'grid', 'justified', 'slideshow'], true)) {
        $display = 'grid';
    }
    $cap = !isset($args['cap']) || (string) $args['cap'] !== '0';
    $filmstrip = !isset($args['filmstrip']) || (string) $args['filmstrip'] !== '0';
    $size = (string) ($args['size'] ?? 'medium');
    if (!in_array($size, ['thumb', 'thumbnail', 'medium', 'large', 'full'], true)) {
        $size = 'medium';
    }
    if ($size === 'thumb') {
        $size = 'thumbnail';
    }
    $limit = (int) ($args['limit'] ?? 0);
    if ($limit > 0) {
        $items = array_slice($items, 0, $limit);
    }
    $page = max(1, (int) ($args['page'] ?? 1));
    $per = (int) ($args['per_page'] ?? APG_PAGE);
    $total = count($items);
    if ($display !== 'slideshow' && $per > 0 && $total > $per) {
        $items = array_slice($items, ($page - 1) * $per, $per);
    }
    $interval = max(1, min(60, (int) ($args['interval'] ?? apg_settings()['interval'])));
    $strip = apg_settings()['filmstrip'];
    $album = isset($args['album']) && $args['album'] instanceof AP_Post ? $args['album'] : null;

    if ($display === 'single') {
        $items = array_slice($items, 0, 1);
    }

    $srcKey = match ($size) {
        'thumbnail' => 'thumb',
        'large', 'full' => 'url',
        default => 'medium',
    };

    $classes = 'ap-gallery ap-gallery--' . $display . ' ap-gallery--strip-' . $strip;
    $html = '<div class="' . apg_esc_attr($classes) . '" data-apg data-apg-mode="'
        . apg_esc_attr($display) . '" data-interval="' . (int) $interval . '">';

    if ($album instanceof AP_Post && $display !== 'single') {
        $html .= '<p class="ap-gallery__toolbar"><a class="ap-gallery__play" href="#apg-play" data-apg-play>Play album</a></p>';
    }

    if ($display === 'slideshow') {
        $first = $items[0];
        $html .= '<figure class="ap-gallery__stage">';
        $html .= apg_img_tag($first, $srcKey, $cap, 0, false);
        $html .= '</figure>';
        if ($filmstrip) {
            $html .= apg_filmstrip_html($items, $cap);
        }
    } else {
        $html .= '<ul class="ap-gallery__list">';
        foreach ($items as $i => $item) {
            $html .= '<li class="ap-gallery__cell">';
            $html .= apg_img_tag($item, $srcKey, $cap, $i, $i >= 4, $display === 'justified' ? APG_SIZES_JUSTIFIED : APG_SIZES_GRID);
            $html .= '</li>';
        }
        $html .= '</ul>';
    }

    $html .= '</div>';

    if ($display !== 'slideshow' && $per > 0 && $total > $per) {
        $pages = (int) ceil($total / $per);
        $html .= apg_pager_html($page, $pages, $album);
    }

    return AP_Gallery_Kit::block($html);
}

/**
 * `$sizes` is the browser's hint for how wide the picture is drawn. Grid cells are 10rem or a bit more
 * (two across on a phone), so they must not claim 40rem and pull the large file for a thumbnail slot.
 *
 * @param array{id: int, caption: string, alt: string, url: string, thumb: string, medium: string, srcset: string} $item
 */
function apg_img_tag(array $item, string $srcKey, bool $cap, int $index, bool $lazy, string $sizes = APG_SIZES_STAGE): string
{
    $src = (string) ($item[$srcKey] ?? $item['medium'] ?? $item['url']);
    $full = (string) $item['url'];
    $thumb = (string) $item['thumb'];
    $alt = (string) $item['alt'];
    $caption = (string) $item['caption'];
    $srcset = (string) $item['srcset'];
    $html = '<a class="ap-gallery__item" href="' . apg_esc_url($full) . '"'
        . ' data-apg-open="' . (int) $index . '"'
        . ' data-full="' . apg_esc_attr($full) . '"'
        . ' data-thumb="' . apg_esc_attr($thumb) . '"'
        . ' data-caption="' . apg_esc_attr($caption) . '"'
        . ' data-alt="' . apg_esc_attr($alt) . '">';
    $html .= '<img src="' . apg_esc_url($src) . '" alt="' . apg_esc_attr($alt) . '"';
    if ($srcset !== '') {
        $html .= ' srcset="' . apg_esc_attr($srcset) . '" sizes="' . apg_esc_attr($sizes) . '"';
    }
    $html .= $lazy ? ' loading="lazy"' : ' loading="eager"';
    $html .= '>';
    $html .= '</a>';
    if ($cap && $caption !== '') {
        $html .= '<span class="ap-gallery__cap">' . apg_esc($caption) . '</span>';
    }

    return $html;
}

/**
 * @param list<array{id: int, caption: string, alt: string, url: string, thumb: string, medium: string, srcset: string}> $items
 */
function apg_filmstrip_html(array $items, bool $cap): string
{
    $html = '<ol class="ap-gallery__strip" aria-label="Film strip">';
    foreach ($items as $i => $item) {
        $html .= '<li>';
        $html .= '<a class="ap-gallery__frame" href="' . apg_esc_url($item['url']) . '"'
            . ' data-apg-open="' . (int) $i . '"'
            . ' data-full="' . apg_esc_attr($item['url']) . '"'
            . ' data-thumb="' . apg_esc_attr($item['thumb']) . '"'
            . ' data-caption="' . apg_esc_attr($item['caption']) . '"'
            . ' data-alt="' . apg_esc_attr($item['alt']) . '">';
        $html .= '<img src="' . apg_esc_url($item['thumb']) . '" alt="' . apg_esc_attr($item['alt']) . '" loading="lazy">';
        $html .= '</a></li>';
    }
    $html .= '</ol>';

    return $html;
}

function apg_pager_html(int $page, int $pages, ?AP_Post $album): string
{
    if ($pages < 2) {
        return '';
    }
    $base = $album instanceof AP_Post
        ? apg_public_url((string) $album->post_name)
        : apg_public_url('');
    $sep = str_contains($base, '?') ? '&' : '?';
    $html = '<nav class="ap-gallery__pager" aria-label="Album pages">';
    for ($i = 1; $i <= $pages; $i++) {
        $url = $base . $sep . 'apg_page=' . $i;
        if ($i === $page) {
            $html .= '<span class="is-current" aria-current="page">' . $i . '</span>';
        } else {
            $html .= '<a href="' . apg_esc_url($url) . '">' . $i . '</a>';
        }
    }
    $html .= '</nav>';

    return $html;
}

function apg_render_image(int $id, array $args = []): string
{
    $items = apg_hydrate_items([$id]);
    if ($items === []) {
        return '';
    }
    $item = $items[0];
    $size = (string) ($args['size'] ?? 'large');
    $srcKey = match ($size) {
        'thumb', 'thumbnail' => 'thumb',
        'medium' => 'medium',
        default => 'url',
    };
    $cap = !isset($args['cap']) || (string) $args['cap'] !== '0';
    $link = (string) ($args['link'] ?? 'lightbox');
    $src = (string) ($item[$srcKey] ?? $item['url']);
    $img = '<img src="' . apg_esc_url($src) . '" alt="' . apg_esc_attr($item['alt']) . '"';
    if ($item['srcset'] !== '') {
        $img .= ' srcset="' . apg_esc_attr($item['srcset']) . '" sizes="(max-width: 48rem) 100vw, 48rem"';
    }
    $img .= ' loading="lazy">';
    $inner = $img;
    if ($link === 'file') {
        $inner = '<a href="' . apg_esc_url($item['url']) . '">' . $img . '</a>';
    } elseif ($link === 'album') {
        $inner = '<a href="' . apg_esc_url(apg_public_url('')) . '">' . $img . '</a>';
    } elseif ($link === 'lightbox') {
        $inner = '<span class="ap-gallery ap-gallery--single" data-apg data-interval="'
            . (int) apg_settings()['interval'] . '">'
            . apg_img_tag($item, $srcKey, false, 0, true)
            . '</span>';
        if ($cap && $item['caption'] !== '') {
            $inner .= '<span class="ap-gallery__cap">' . apg_esc($item['caption']) . '</span>';
        }

        return AP_Gallery_Kit::block('<figure class="ap-gallery-image">' . $inner . '</figure>');
    }
    $html = '<figure class="ap-gallery-image">' . $inner;
    if ($cap && $item['caption'] !== '') {
        $html .= '<figcaption>' . apg_esc($item['caption']) . '</figcaption>';
    }
    $html .= '</figure>';

    return AP_Gallery_Kit::block($html);
}
