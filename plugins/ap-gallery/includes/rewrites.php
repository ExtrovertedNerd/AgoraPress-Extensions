<?php

/**
 * Public /gallery/ URLs. Core rewrite has no plugin hook, so pretty paths
 * are intercepted from pagename / REQUEST_URI. Plain: ?ap_gallery=
 *
 * @package AP_Gallery
 */

declare(strict_types=1);

if (!defined('AP_ABSPATH')) {
    exit;
}

/**
 * @return array{view: string, slug: string, segments: list<string>}
 */
function apg_current_request(): array
{
    $empty = ['view' => '', 'slug' => '', 'segments' => []];
    $base = apg_settings()['base'];

    if (isset($_GET['ap_gallery']) && is_scalar($_GET['ap_gallery'])) {
        $raw = (string) $_GET['ap_gallery'];
        $raw = str_replace('\\', '/', $raw);
        $raw = trim($raw, '/');
        if ($raw === '' || $raw === '0') {
            return ['view' => 'index', 'slug' => '', 'segments' => []];
        }
        $parts = [];
        foreach (explode('/', $raw) as $p) {
            $p = apg_clean_slug($p);
            if ($p !== '') {
                $parts[] = $p;
            }
        }
        if ($parts === []) {
            return ['view' => 'index', 'slug' => '', 'segments' => []];
        }

        return [
            'view' => 'album',
            'slug' => $parts[count($parts) - 1],
            'segments' => $parts,
        ];
    }

    $pagename = '';
    if (isset($GLOBALS['ap_query']) && $GLOBALS['ap_query'] instanceof AP_Query) {
        $pagename = trim((string) $GLOBALS['ap_query']->get('pagename', ''), '/');
    }
    if ($pagename === '') {
        $uri = (string) ($_SERVER['REQUEST_URI'] ?? '');
        $path = (string) (parse_url($uri, PHP_URL_PATH) ?? '');
        $pagename = trim(str_replace('\\', '/', $path), '/');
        if (class_exists('AP_Rewrite', false)) {
            try {
                $homePath = (string) parse_url((string) AP_Rewrite::homeUrl('/'), PHP_URL_PATH);
                $homePath = trim((string) $homePath, '/');
                if ($homePath !== '' && str_starts_with($pagename, $homePath . '/')) {
                    $pagename = substr($pagename, strlen($homePath) + 1);
                } elseif ($pagename === $homePath) {
                    $pagename = '';
                }
            } catch (Throwable) {
            }
        }
    }
    if ($pagename === $base) {
        return ['view' => 'index', 'slug' => '', 'segments' => []];
    }
    if (!str_starts_with($pagename, $base . '/')) {
        return $empty;
    }
    $rest = substr($pagename, strlen($base) + 1);
    $parts = [];
    foreach (explode('/', $rest) as $p) {
        $p = strtolower(preg_replace('/[^a-z0-9\-]/', '', $p) ?? '');
        if ($p !== '' && $p !== 'page' && !ctype_digit($p)) {
            $parts[] = $p;
        }
    }
    if ($parts === []) {
        return ['view' => 'index', 'slug' => '', 'segments' => []];
    }

    return [
        'view' => 'album',
        'slug' => $parts[count($parts) - 1],
        'segments' => $parts,
    ];
}

function apg_resolve_album_from_request(array $req): ?AP_Post
{
    if (($req['view'] ?? '') !== 'album') {
        return null;
    }
    $segments = is_array($req['segments'] ?? null) ? $req['segments'] : [];
    $slug = (string) ($req['slug'] ?? '');
    $album = $slug !== '' ? apg_get_gallery($slug) : null;
    if ($album instanceof AP_Post && count($segments) >= 2) {
        $parentSlug = (string) $segments[count($segments) - 2];
        $parent = apg_get_gallery($parentSlug);
        if ($parent instanceof AP_Post && (int) $album->post_parent !== (int) $parent->ID) {
            foreach (apg_child_albums((int) $parent->ID) as $child) {
                if ($child->post_name === $slug) {
                    return $child;
                }
            }
        }
    }

    return $album instanceof AP_Post ? $album : null;
}

/**
 * @param mixed $template
 * @param mixed $query
 */
function apg_filter_template_include($template, $query = null): string
{
    $req = apg_current_request();
    if (($req['view'] ?? '') === '') {
        return is_string($template) ? $template : '';
    }
    $q = $query instanceof AP_Query
        ? $query
        : (isset($GLOBALS['ap_query']) && $GLOBALS['ap_query'] instanceof AP_Query ? $GLOBALS['ap_query'] : null);
    if ($req['view'] === 'album') {
        $album = apg_resolve_album_from_request($req);
        if ($album === null || !apg_can_view($album)) {
            if ($q instanceof AP_Query) {
                $q->is_404 = true;
            }
            $located = apg_locate_view('gallery-album.php');
            $GLOBALS['apg_album'] = null;
            $GLOBALS['apg_view'] = '404';

            return $located !== '' ? $located : (is_string($template) ? $template : '');
        }
        $GLOBALS['apg_album'] = $album;
        $GLOBALS['apg_view'] = 'album';
        if ($q instanceof AP_Query) {
            $q->is_404 = false;
        }
        $located = apg_locate_view('gallery-album.php');

        return $located !== '' ? $located : (is_string($template) ? $template : '');
    }
    $GLOBALS['apg_view'] = 'index';
    $GLOBALS['apg_album'] = null;
    if ($q instanceof AP_Query) {
        $q->is_404 = false;
    }
    $located = apg_locate_view('gallery.php');

    return $located !== '' ? $located : (is_string($template) ? $template : '');
}

/**
 * @param list<string> $templates
 * @param mixed $query
 * @return list<string>
 */
function apg_filter_template_hierarchy(array $templates, $query = null): array
{
    $req = apg_current_request();
    if (($req['view'] ?? '') === '') {
        return $templates;
    }
    $prefix = $req['view'] === 'album'
        ? ['gallery-album.php', 'gallery.php']
        : ['gallery.php'];

    return array_values(array_unique(array_merge($prefix, $templates)));
}

function apg_locate_view(string $file): string
{
    $file = ltrim(str_replace('\\', '/', $file), '/');
    if ($file === '' || str_contains($file, '..')) {
        return '';
    }
    if (class_exists('AP_Theme', false)) {
        $located = AP_Theme::locateTemplate([$file], false);
        if (is_string($located) && $located !== '' && is_file($located)) {
            return $located;
        }
    }
    $plugin = APG_DIR . '/templates/' . $file;

    return is_file($plugin) ? $plugin : '';
}
