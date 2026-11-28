<?php

/**
 * Shared helpers, settings, and theme-facing API.
 *
 * @package AP_Gallery
 */

declare(strict_types=1);

if (!defined('AP_ABSPATH')) {
    exit;
}

function apg_esc(string $text): string
{
    return function_exists('ap_esc_html')
        ? ap_esc_html($text)
        : htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function apg_esc_attr(string $text): string
{
    return function_exists('ap_esc_attr')
        ? ap_esc_attr($text)
        : htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function apg_esc_url(string $url): string
{
    return function_exists('ap_esc_url')
        ? ap_esc_url($url)
        : htmlspecialchars($url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function apg_cap(): string
{
    return apg_cap_exists('upload_files') ? 'upload_files' : 'manage_options';
}

function apg_cap_exists(string $cap): bool
{
    if (!class_exists('AP_Roles', false)) {
        return $cap === 'manage_options';
    }
    try {
        $role = AP_Roles::getRole('administrator');
        if (is_array($role) && isset($role['capabilities']) && is_array($role['capabilities'])) {
            return array_key_exists($cap, $role['capabilities']);
        }
    } catch (Throwable) {
    }

    return $cap === 'manage_options';
}

function apg_user_can(): bool
{
    if (!function_exists('ap_current_user_can')) {
        return false;
    }

    return ap_current_user_can(apg_cap()) || ap_current_user_can('manage_options');
}

/** @return array{interval: int, filmstrip: string, base: string, sitemap: string} */
function apg_default_settings(): array
{
    return [
        'interval' => 5,
        'filmstrip' => 'md',
        'base' => 'gallery',
        'sitemap' => '0',
    ];
}

function apg_ensure_settings(): void
{
    if (!function_exists('ap_get_option') || !function_exists('ap_add_option')) {
        return;
    }
    $raw = ap_get_option(APG_OPTION, null);
    if (!is_array($raw)) {
        ap_add_option(APG_OPTION, apg_default_settings());
    }
}

/** @return array{interval: int, filmstrip: string, base: string, sitemap: string} */
function apg_settings(): array
{
    $defaults = apg_default_settings();
    $raw = function_exists('ap_get_option') ? ap_get_option(APG_OPTION, $defaults) : $defaults;
    if (!is_array($raw)) {
        return $defaults;
    }
    $base = apg_sanitize_base((string) ($raw['base'] ?? $defaults['base']));
    $strip = (string) ($raw['filmstrip'] ?? 'md');
    if ($strip !== 'sm' && $strip !== 'md') {
        $strip = 'md';
    }
    $interval = max(1, min(60, (int) ($raw['interval'] ?? 5)));

    return [
        'interval' => $interval,
        'filmstrip' => $strip,
        'base' => $base,
        'sitemap' => ((string) ($raw['sitemap'] ?? '0')) === '1' ? '1' : '0',
    ];
}

/**
 * A URL slug: lower case first, then only a-z, 0-9 and hyphen. Lowering first keeps capitals
 * ("My-Trip" becomes "my-trip") where the old order stripped them ("y-rip").
 */
function apg_clean_slug(string $slug): string
{
    return preg_replace('/[^a-z0-9\-]/', '', strtolower($slug)) ?? '';
}

function apg_sanitize_base(string $base): string
{
    $base = strtolower(trim($base, "/ \t\n\r\0\x0B"));
    $base = preg_replace('/[^a-z0-9\-]/', '', $base) ?? '';

    return $base !== '' ? $base : 'gallery';
}

function apg_plugin_asset(string $rel): string
{
    $rel = ltrim(str_replace('\\', '/', $rel), '/');
    if (function_exists('ap_plugin_url')) {
        $url = ap_plugin_url('ap-gallery/ap-gallery.php', $rel);
        if (is_string($url) && $url !== '') {
            return $url;
        }
    }

    return '/ap-content/plugins/ap-gallery/' . $rel;
}

function apg_admin_url(array $query = []): string
{
    if (class_exists('AP_Admin', false)) {
        return AP_Admin::pageUrl('ap-gallery', $query);
    }

    return 'admin.php?page=ap-gallery';
}

function apg_public_url(string $slug = ''): string
{
    $settings = apg_settings();
    $base = $settings['base'];
    $slug = trim($slug, '/');
    $pretty = class_exists('AP_Rewrite', false) && AP_Rewrite::usingPermalinks();
    $home = function_exists('ap_home_url') ? rtrim((string) ap_home_url('/'), '/') . '/' : '/';
    if ($pretty) {
        return $slug === ''
            ? $home . rawurlencode($base) . '/'
            : $home . rawurlencode($base) . '/' . implode('/', array_map('rawurlencode', explode('/', $slug))) . '/';
    }

    return $slug === ''
        ? $home . '?ap_gallery='
        : $home . '?ap_gallery=' . rawurlencode($slug);
}

function apg_enqueue_public_assets(): void
{
    if (!function_exists('ap_enqueue_style')) {
        return;
    }
    $ver = APG_VERSION;
    ap_enqueue_style('ap-gallery', apg_plugin_asset('assets/css/ap-gallery.css'), [], $ver);
    if (function_exists('ap_enqueue_script')) {
        ap_enqueue_script('ap-gallery', apg_plugin_asset('assets/js/ap-gallery.js'), [], $ver, true);
    }
}

/**
 * ap_format_content filter. Core passes ($html, $content, $mode, $context, $args).
 *
 * The visual editor formats stored content with context "editor". That text goes back into the
 * editor and is saved again, so the [gallery] and [image] shortcodes must stay as text there.
 * Only display contexts expand them.
 *
 * @param mixed $html
 * @param mixed $content
 * @param mixed $mode
 * @param mixed $context
 * @param mixed $args
 */
function apg_filter_format_content($html, $content = '', $mode = '', $context = '', $args = []): string
{
    $raw = is_string($html) ? $html : '';
    $ctx = is_string($context) ? $context : '';
    if ($ctx === '' && is_array($args) && isset($args['context']) && is_string($args['context'])) {
        $ctx = $args['context'];
    }
    if ($ctx === 'editor') {
        return $raw;
    }
    if ($raw === '' || !function_exists('ap_do_shortcode')) {
        return $raw;
    }
    if (!str_contains($raw, '[gallery') && !str_contains($raw, '[image')) {
        return $raw;
    }

    return ap_do_shortcode($raw);
}

/**
 * @param mixed $allowed
 * @return array<string, array<string, bool>>
 */
function apg_filter_allowed_html($allowed): array
{
    $tags = is_array($allowed) ? $allowed : [];
    $common = ['class' => true, 'id' => true, 'title' => true];
    $data = $common + [
        'data-apg' => true,
        'data-apg-play' => true,
        'data-apg-open' => true,
        'data-apg-mode' => true,
        'data-interval' => true,
        'data-full' => true,
        'data-thumb' => true,
        'data-caption' => true,
        'data-alt' => true,
        'role' => true,
        'aria-label' => true,
        'aria-hidden' => true,
    ];
    foreach (['div', 'figure', 'figcaption', 'span', 'ul', 'ol', 'li', 'a', 'p', 'h1', 'h2'] as $tag) {
        $prev = isset($tags[$tag]) && is_array($tags[$tag]) ? $tags[$tag] : [];
        $tags[$tag] = $prev + $data;
    }
    $img = isset($tags['img']) && is_array($tags['img']) ? $tags['img'] : [];
    $tags['img'] = $img + $common + [
        'src' => true,
        'alt' => true,
        'width' => true,
        'height' => true,
        'loading' => true,
        'srcset' => true,
        'sizes' => true,
        'data-full' => true,
        'data-thumb' => true,
        'data-caption' => true,
    ];

    return $tags;
}

function apg_can_view(?AP_Post $album): bool
{
    if ($album === null || $album->post_type !== APG_TYPE) {
        return false;
    }
    if ($album->post_status === 'publish') {
        return true;
    }

    return apg_user_can();
}

function apg_get_gallery(int|string $idOrSlug): ?AP_Post
{
    if (!class_exists('AP_Post', false)) {
        return null;
    }
    if (is_int($idOrSlug) || (is_string($idOrSlug) && ctype_digit($idOrSlug))) {
        $post = AP_Post::get((int) $idOrSlug);
    } else {
        $slug = strtolower(trim((string) $idOrSlug));
        $slug = preg_replace('/[^a-z0-9\-]/', '', $slug) ?? '';
        $post = $slug !== '' ? AP_Post::getBySlug($slug, APG_TYPE) : null;
    }
    if (!$post instanceof AP_Post || $post->post_type !== APG_TYPE) {
        return null;
    }

    return $post;
}

/**
 * @return list<array{id: int, caption: string, alt: string, url: string, thumb: string, medium: string, srcset: string}>
 */
function apg_get_items(int|string $idOrSlug): array
{
    $album = apg_get_gallery($idOrSlug);
    if ($album === null) {
        return [];
    }

    return apg_items_from_album($album);
}

function apg_render(int|string $idOrSlug, array $args = []): string
{
    $album = apg_get_gallery($idOrSlug);
    if ($album === null || !apg_can_view($album)) {
        return '';
    }
    $args['album'] = $album;

    return apg_render_items(apg_items_from_album($album), $args);
}

function apg_meta(int $postId, string $key, string $default = ''): string
{
    if (!function_exists('ap_get_post_meta')) {
        return $default;
    }
    $val = ap_get_post_meta($postId, $key, true);

    return is_string($val) && $val !== '' ? $val : $default;
}

function apg_set_meta(int $postId, string $key, string $value): void
{
    if (function_exists('ap_update_post_meta')) {
        ap_update_post_meta($postId, $key, $value);
    }
}

/**
 * @return list<array{id: int, caption: string, alt: string}>
 */
function apg_decode_items(string $json): array
{
    $decoded = json_decode($json, true);
    if (!is_array($decoded)) {
        return [];
    }
    $out = [];
    $seen = [];
    foreach ($decoded as $row) {
        if (!is_array($row)) {
            continue;
        }
        $id = (int) ($row['id'] ?? 0);
        if ($id < 1 || isset($seen[$id])) {
            continue;
        }
        $seen[$id] = true;
        $out[] = [
            'id' => $id,
            'caption' => is_string($row['caption'] ?? null) ? (string) $row['caption'] : '',
            'alt' => is_string($row['alt'] ?? null) ? (string) $row['alt'] : '',
        ];
    }

    return $out;
}

/**
 * @param list<array{id: int, caption?: string, alt?: string}> $items
 */
function apg_encode_items(array $items): string
{
    $clean = [];
    $seen = [];
    foreach ($items as $row) {
        $id = (int) ($row['id'] ?? 0);
        if ($id < 1 || isset($seen[$id])) {
            continue;
        }
        $seen[$id] = true;
        $entry = ['id' => $id];
        $cap = trim((string) ($row['caption'] ?? ''));
        $alt = trim((string) ($row['alt'] ?? ''));
        if ($cap !== '') {
            $entry['caption'] = $cap;
        }
        if ($alt !== '') {
            $entry['alt'] = $alt;
        }
        $clean[] = $entry;
    }

    return (string) json_encode($clean, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

function apg_attachment_alt(int $id): string
{
    if (function_exists('ap_get_attachment_alt')) {
        return (string) ap_get_attachment_alt($id);
    }

    return '';
}

function apg_attachment_caption(AP_Post $att): string
{
    $excerpt = trim((string) $att->post_excerpt);
    if ($excerpt !== '') {
        return $excerpt;
    }

    return trim((string) $att->post_title);
}

function apg_image_url(int $id, string $size = 'full'): string
{
    if (class_exists('AP_Media', false)) {
        return (string) AP_Media::getAttachmentImageUrl($id, $size);
    }
    if (function_exists('ap_get_attachment_url')) {
        return (string) ap_get_attachment_url($id);
    }

    return '';
}

function apg_srcset(int $id): string
{
    if (!class_exists('AP_Media', false)) {
        return '';
    }
    $meta = AP_Media::getMetadata($id);
    $parts = [];
    $full = apg_image_url($id, 'full');
    $w = (int) ($meta['width'] ?? 0);
    if ($full !== '' && $w > 0) {
        $parts[] = $full . ' ' . $w . 'w';
    }
    $sizes = is_array($meta['sizes'] ?? null) ? $meta['sizes'] : [];
    // Core keys the sizes by name ("thumbnail", "medium", ...). The name, not a field inside
    // the entry, is what getAttachmentImageUrl() needs.
    foreach ($sizes as $name => $info) {
        if (!is_array($info) || !is_string($name) || $name === '') {
            continue;
        }
        $sw = (int) ($info['width'] ?? 0);
        $file = (string) ($info['file'] ?? '');
        if ($sw < 1 || $file === '') {
            continue;
        }
        $url = AP_Media::getAttachmentImageUrl($id, $name);
        if ($url === '') {
            continue;
        }
        $parts[] = $url . ' ' . $sw . 'w';
    }

    return implode(', ', array_unique($parts));
}

/**
 * @return list<array{id: int, caption: string, alt: string, url: string, thumb: string, medium: string, srcset: string}>
 */
function apg_items_from_album(AP_Post $album): array
{
    $raw = apg_decode_items(apg_meta((int) $album->ID, APG_META_ITEMS, '[]'));

    return apg_hydrate_items($raw);
}

/**
 * @param list<int>|list<array{id: int, caption?: string, alt?: string}> $ids
 * @return list<array{id: int, caption: string, alt: string, url: string, thumb: string, medium: string, srcset: string}>
 */
function apg_hydrate_items(array $ids): array
{
    $out = [];
    foreach ($ids as $row) {
        $id = is_array($row) ? (int) ($row['id'] ?? 0) : (int) $row;
        if ($id < 1 || !class_exists('AP_Post', false)) {
            continue;
        }
        $att = AP_Post::get($id);
        if (!$att instanceof AP_Post || $att->post_type !== 'attachment') {
            continue;
        }
        $mime = (string) $att->post_mime_type;
        if ($mime !== '' && !str_starts_with($mime, 'image/')) {
            continue;
        }
        $url = apg_image_url($id, 'full');
        if ($url === '') {
            continue;
        }
        $overrideCap = is_array($row) ? trim((string) ($row['caption'] ?? '')) : '';
        $overrideAlt = is_array($row) ? trim((string) ($row['alt'] ?? '')) : '';
        $caption = $overrideCap !== '' ? $overrideCap : apg_attachment_caption($att);
        $alt = $overrideAlt !== '' ? $overrideAlt : apg_attachment_alt($id);
        if ($alt === '') {
            $alt = $caption;
        }
        $out[] = [
            'id' => $id,
            'caption' => $caption,
            'alt' => $alt,
            'url' => $url,
            'thumb' => apg_image_url($id, 'thumbnail') ?: $url,
            'medium' => apg_image_url($id, 'medium') ?: $url,
            'srcset' => apg_srcset($id),
        ];
    }

    return $out;
}

function apg_cover_id(AP_Post $album): int
{
    $thumb = (int) apg_meta((int) $album->ID, '_thumbnail_id', '0');
    if ($thumb > 0) {
        return $thumb;
    }
    $items = apg_decode_items(apg_meta((int) $album->ID, APG_META_ITEMS, '[]'));

    return (int) ($items[0]['id'] ?? 0);
}

function apg_item_count(AP_Post $album): int
{
    return count(apg_decode_items(apg_meta((int) $album->ID, APG_META_ITEMS, '[]')));
}

/**
 * A request value as a string. Arrays and objects (for example ?s[]=x) read as the default, so
 * they never raise "Array to string conversion".
 *
 * @param array<mixed> $src $_GET or $_POST
 */
function apg_req_str(array $src, string $key, string $default = ''): string
{
    $v = $src[$key] ?? null;

    return is_scalar($v) ? (string) $v : $default;
}
