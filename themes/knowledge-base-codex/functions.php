<?php

/**
 * Knowledge Base: Codex — a documentation theme.
 *
 * Left-hand contents tree, a prominent search field, readable code, and
 * previous/next between articles. Light and dark follow the device, with a
 * header toggle for system, light, or dark.
 *
 * @package Knowledge_Base_Codex
 */

declare(strict_types=1);

/** Option storing the site default appearance: system, light, or dark. */
const KNOWLEDGE_BASE_CODEX_COLOR_MODE_OPTION = 'knowledge_base_codex_color_mode';

/** Site default when the option is missing or invalid. */
const KNOWLEDGE_BASE_CODEX_DEFAULT_COLOR_MODE = 'system';

/** localStorage key shared with js/theme.js. */
const KNOWLEDGE_BASE_CODEX_THEME_STORAGE_KEY = 'knowledge-base-codex-color-mode';

/** Stylesheet version (fallback when style.css header is unavailable). */
const KNOWLEDGE_BASE_CODEX_THEME_VERSION = '1.0.0';

/**
 * Register nav locations and widget areas (idempotent).
 */
function knowledge_base_codex_register_theme_chrome(): void
{
    if (function_exists('ap_register_nav_menus')) {
        ap_register_nav_menus([
            'primary' => 'Primary',
            'footer' => 'Footer',
        ]);
    } elseif (class_exists('AP_Nav_Menu', false)) {
        AP_Nav_Menu::registerLocations([
            'primary' => 'Primary',
            'footer' => 'Footer',
        ]);
    }

    if (function_exists('ap_register_sidebar')) {
        ap_register_sidebar('sidebar-docs', [
            'name' => 'Docs sidebar',
            'description' => 'Widgets under the contents tree.',
            'before_widget' => '<section id="%1$s" class="widget %2$s">',
            'after_widget' => '</section>',
            'before_title' => '<h2 class="widget-title">',
            'after_title' => '</h2>',
        ]);
        ap_register_sidebar('footer-1', [
            'name' => 'Footer',
            'description' => 'Widgets under the colophon.',
            'before_widget' => '<section id="%1$s" class="widget widget--footer %2$s">',
            'after_widget' => '</section>',
            'before_title' => '<h2 class="widget-title">',
            'after_title' => '</h2>',
        ]);
    } elseif (class_exists('AP_Widgets', false)) {
        AP_Widgets::registerSidebar('sidebar-docs', [
            'name' => 'Docs sidebar',
            'description' => 'Widgets under the contents tree.',
        ]);
        AP_Widgets::registerSidebar('footer-1', [
            'name' => 'Footer',
            'description' => 'Widgets under the colophon.',
        ]);
    }
}

/**
 * Register theme hooks (safe to call again after ap_reset_hooks).
 */
function knowledge_base_codex_register_theme_hooks(): void
{
    knowledge_base_codex_register_theme_chrome();

    if (!function_exists('ap_add_action')) {
        return;
    }
    ap_add_action('ap_enqueue_scripts', 'knowledge_base_codex_enqueue_assets');
    if (function_exists('ap_add_filter')) {
        ap_add_filter('ap_template_hierarchy', 'knowledge_base_codex_forum_template_hierarchy', 10, 2);
        ap_add_filter('ap_body_class', 'knowledge_base_codex_filter_body_class', 10, 2);
    }
}

knowledge_base_codex_register_theme_hooks();
if (function_exists('ap_add_action')) {
    ap_add_action('ap_after_setup_theme', 'knowledge_base_codex_register_theme_hooks');
}

/**
 * Enqueue the theme stylesheet and the appearance script.
 */
function knowledge_base_codex_enqueue_assets(): void
{
    if (!function_exists('ap_enqueue_style')) {
        return;
    }

    $ver = KNOWLEDGE_BASE_CODEX_THEME_VERSION;
    if (class_exists('AP_Theme', false)) {
        $headers = AP_Theme::parseStyleCss(__DIR__ . '/style.css');
        if (!empty($headers['Version'])) {
            $ver = (string) $headers['Version'];
        }
    }

    $templateUri = function_exists('ap_get_template_uri') ? ap_get_template_uri() : '';
    $styleCss = function_exists('ap_get_style_css_uri')
        ? ap_get_style_css_uri()
        : (function_exists('ap_get_stylesheet_uri') ? ap_get_stylesheet_uri() . '/style.css' : '');

    $isChild = function_exists('ap_is_child_theme') && ap_is_child_theme();
    if ($isChild && $templateUri !== '') {
        ap_enqueue_style('knowledge-base-codex-parent', $templateUri . '/style.css', [], $ver);
        if ($styleCss !== '') {
            ap_enqueue_style('knowledge-base-codex-style', $styleCss, ['knowledge-base-codex-parent'], $ver);
        }
    } elseif ($styleCss !== '') {
        ap_enqueue_style('knowledge-base-codex-style', $styleCss, [], $ver);
    }

    if (!function_exists('ap_enqueue_script')) {
        return;
    }
    $js = function_exists('ap_get_stylesheet_directory_uri')
        ? ap_get_stylesheet_directory_uri() . '/js/theme.js'
        : '';
    if ($js === '' && $templateUri !== '') {
        $js = rtrim($templateUri, '/') . '/js/theme.js';
    }
    if ($js !== '') {
        ap_enqueue_script('knowledge-base-codex-theme', $js, [], $ver, true);
    }
}

/**
 * @return list<string>
 */
function knowledge_base_codex_color_modes(): array
{
    return ['system', 'light', 'dark'];
}

/**
 * Normalize a mode slug. Unknown values become the default (system).
 */
function knowledge_base_codex_sanitize_color_mode(string $mode): string
{
    $mode = strtolower(trim($mode));
    $mode = preg_replace('/[^a-z]/', '', $mode) ?? '';
    if (in_array($mode, knowledge_base_codex_color_modes(), true)) {
        return $mode;
    }

    return KNOWLEDGE_BASE_CODEX_DEFAULT_COLOR_MODE;
}

/**
 * Site default appearance. Does not read the device.
 */
function knowledge_base_codex_get_color_mode(?AP_DB $db = null): string
{
    return knowledge_base_codex_sanitize_color_mode(knowledge_base_codex_read_option(
        KNOWLEDGE_BASE_CODEX_COLOR_MODE_OPTION,
        KNOWLEDGE_BASE_CODEX_DEFAULT_COLOR_MODE,
        $db
    ));
}

/**
 * Persist the site default. Returns false for unknown modes.
 */
function knowledge_base_codex_set_color_mode(string $mode, ?AP_DB $db = null): bool
{
    $clean = strtolower(trim($mode));
    $clean = preg_replace('/[^a-z]/', '', $clean) ?? '';
    if (!in_array($clean, knowledge_base_codex_color_modes(), true)) {
        return false;
    }

    return knowledge_base_codex_write_option(KNOWLEDGE_BASE_CODEX_COLOR_MODE_OPTION, $clean, $db);
}

/**
 * Inline script: apply stored or system appearance before first paint.
 */
function knowledge_base_codex_color_mode_boot_script(): string
{
    $key = KNOWLEDGE_BASE_CODEX_THEME_STORAGE_KEY;
    $server = knowledge_base_codex_get_color_mode();

    return '(function(){var k=' . json_encode($key)
        . ',s=' . json_encode($server)
        . ',h=document.documentElement,m=null;'
        . 'try{m=localStorage.getItem(k);}catch(e){m=null;}'
        . 'if(m!=="light"&&m!=="dark"&&m!=="system"){m=s;}'
        . 'var dark=window.matchMedia&&window.matchMedia("(prefers-color-scheme: dark)").matches;'
        . 'var r=(m==="light"||m==="dark")?m:(dark?"dark":"light");'
        . 'h.setAttribute("data-theme",r);'
        . 'h.setAttribute("data-theme-pref",m);'
        . 'h.style.colorScheme=r;})();';
}

/**
 * Header control that cycles system, then light, then dark.
 */
function knowledge_base_codex_the_color_mode_toggle(): void
{
    $mode = knowledge_base_codex_get_color_mode();
    $label = $mode === 'system' ? 'Auto' : ucfirst($mode);

    echo '<div class="codex-theme-toggle" data-codex-theme-toggle>';
    echo '<button type="button" class="codex-theme-toggle__btn" data-codex-theme-cycle'
        . ' data-mode="' . knowledge_base_codex_esc_attr($mode) . '"'
        . ' aria-label="' . knowledge_base_codex_esc_attr('Color mode: ' . $label . '. Activate to change.') . '"'
        . ' title="' . knowledge_base_codex_esc_attr('Appearance: ' . $label) . '">';
    echo '<span class="codex-theme-toggle__icon codex-theme-toggle__icon--system" aria-hidden="true">'
        . '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">'
        . '<rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/>'
        . '</svg></span>';
    echo '<span class="codex-theme-toggle__icon codex-theme-toggle__icon--light" aria-hidden="true">'
        . '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round">'
        . '<circle cx="12" cy="12" r="4"/>'
        . '<path d="M12 3v2M12 19v2M4.2 4.2l1.4 1.4M18.4 18.4l1.4 1.4M3 12h2M19 12h2M4.2 19.8l1.4-1.4M18.4 5.6l1.4-1.4"/>'
        . '</svg></span>';
    echo '<span class="codex-theme-toggle__icon codex-theme-toggle__icon--dark" aria-hidden="true">'
        . '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">'
        . '<path d="M21 14.5A8.5 8.5 0 1 1 9.5 3 7 7 0 0 0 21 14.5z"/>'
        . '</svg></span>';
    echo '<span class="codex-theme-toggle__text" data-codex-theme-label>'
        . knowledge_base_codex_esc($label) . '</span>';
    echo '</button></div>';
}

/**
 * Space-separated theme body classes.
 */
function knowledge_base_codex_body_class(?AP_DB $db = null): string
{
    $mode = knowledge_base_codex_get_color_mode($db);
    $classes = [
        'knowledge-base-codex-theme',
        'knowledge-base-codex-mode-' . $mode,
    ];
    if ($mode === 'dark') {
        $classes[] = 'knowledge-base-codex-scheme-night';
    } elseif ($mode === 'light') {
        $classes[] = 'knowledge-base-codex-scheme-day';
    }
    if (knowledge_base_codex_is_wide()) {
        $classes[] = 'codex-layout-wide';
    }
    $forumView = knowledge_base_codex_get_forum_view();
    if ($forumView !== '') {
        $classes[] = 'knowledge-base-codex-forum';
        $classes[] = 'knowledge-base-codex-forum--' . $forumView;
        $classes[] = 'codex-layout-wide';
    }

    return implode(' ', $classes);
}

/**
 * Append theme classes (idempotent).
 *
 * @param list<string>  $classes
 * @param AP_Query|null $query
 *
 * @return list<string>
 */
function knowledge_base_codex_filter_body_class(array $classes, $query = null): array
{
    $add = preg_split('/\s+/', trim(knowledge_base_codex_body_class())) ?: [];
    $seen = array_fill_keys($classes, true);
    foreach ($add as $class) {
        if ($class !== '' && !isset($seen[$class])) {
            $classes[] = $class;
            $seen[$class] = true;
        }
    }

    return $classes;
}

/**
 * Full Width page template.
 */
function knowledge_base_codex_is_wide(?AP_Query $query = null): bool
{
    $q = $query;
    if (!$q instanceof AP_Query && isset($GLOBALS['ap_query']) && $GLOBALS['ap_query'] instanceof AP_Query) {
        $q = $GLOBALS['ap_query'];
    }
    if (!$q instanceof AP_Query || empty($q->is_page) || !$q->post instanceof AP_Post) {
        return false;
    }
    if (!function_exists('ap_get_page_template')) {
        return false;
    }

    return ap_get_page_template((int) $q->post->ID) === 'templates/full-width.php';
}

/**
 * Active forum view: index, forum, topic, search, or empty.
 */
function knowledge_base_codex_get_forum_view(?AP_Query $query = null): string
{
    $q = $query;
    if (!$q instanceof AP_Query && isset($GLOBALS['ap_query']) && $GLOBALS['ap_query'] instanceof AP_Query) {
        $q = $GLOBALS['ap_query'];
    }

    $view = '';
    if ($q instanceof AP_Query) {
        if (!empty($q->get('ap_forum_cannot_view', false))) {
            return '';
        }
        $view = strtolower(trim((string) $q->get('ap_forum_view', '')));
        if ($view === '' && (int) $q->get('topic_id', 0) > 0) {
            $view = 'topic';
        } elseif ($view === '' && (int) $q->get('forum_id', 0) > 0) {
            $view = 'forum';
        } elseif ($view === '') {
            $flag = $q->get('ap_forum', null);
            if ($flag !== null && $flag !== '' && $flag !== false && $flag !== 0 && $flag !== '0') {
                $view = 'index';
            }
        }
    }

    $view = preg_replace('/[^a-z0-9\-]/', '', $view) ?? '';
    if (!in_array($view, ['index', 'forum', 'topic', 'search'], true)) {
        return '';
    }

    return $view;
}

/**
 * Prepend forum templates for forum requests.
 *
 * @param list<string>  $templates
 * @param AP_Query|null $query
 *
 * @return list<string>
 */
function knowledge_base_codex_forum_template_hierarchy(array $templates, $query = null): array
{
    $view = knowledge_base_codex_get_forum_view($query instanceof AP_Query ? $query : null);
    if ($view === '') {
        return $templates;
    }

    $prefix = match ($view) {
        'topic' => ['topic.php', 'forum-topic.php', 'single-topic.php'],
        'forum' => ['forum-view.php', 'single-forum.php'],
        'search' => ['forum-search.php', 'search-forum.php', 'forum.php'],
        default => ['forum.php', 'forums.php'],
    };

    $merged = array_merge($prefix, $templates);
    $unique = [];
    $seen = [];
    foreach ($merged as $template) {
        $template = str_replace('\\', '/', (string) $template);
        $template = ltrim($template, '/');
        if ($template === '' || isset($seen[$template]) || str_contains($template, '..')) {
            continue;
        }
        $seen[$template] = true;
        $unique[] = $template;
    }

    return $unique;
}

function knowledge_base_codex_esc(string $text): string
{
    return function_exists('ap_esc_html')
        ? ap_esc_html($text)
        : htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function knowledge_base_codex_esc_attr(string $text): string
{
    return function_exists('ap_esc_attr')
        ? ap_esc_attr($text)
        : htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function knowledge_base_codex_esc_url(string $url): string
{
    return function_exists('ap_esc_url')
        ? ap_esc_url($url)
        : htmlspecialchars($url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function knowledge_base_codex_home_url(string $path = '/'): string
{
    if (function_exists('ap_home_url') && class_exists('AP_Rewrite', false)) {
        try {
            return ap_home_url($path);
        } catch (Throwable) {
            // fall through
        }
    }

    $base = '/';
    if (isset($GLOBALS['apdb']) && $GLOBALS['apdb'] instanceof AP_DB) {
        try {
            $val = $GLOBALS['apdb']->getVar(
                'SELECT option_value FROM ' . $GLOBALS['apdb']->quoteIdentifier($GLOBALS['apdb']->table('options'))
                . ' WHERE option_name = ? LIMIT 1',
                ['home']
            );
            if (is_string($val) && $val !== '') {
                $base = rtrim($val, '/');
            }
        } catch (Throwable) {
            $base = '/';
        }
    }
    if ($path === '' || $path === '/') {
        return $base === '/' ? '/' : $base . '/';
    }
    if ($path[0] !== '/') {
        $path = '/' . $path;
    }

    return ($base === '/' ? '' : $base) . $path;
}

function knowledge_base_codex_site_name(?AP_DB $db = null): string
{
    $name = knowledge_base_codex_read_option('blogname', '', $db);

    return $name !== '' ? $name : 'Knowledge Base: Codex';
}

function knowledge_base_codex_site_description(?AP_DB $db = null): string
{
    return knowledge_base_codex_read_option('blogdescription', '', $db);
}

function knowledge_base_codex_audience_line(): string
{
    return 'A reference for open-source projects, software products, and support hubs.';
}

/**
 * Home intro. Filter `knowledge_base_codex_intro`.
 *
 * @return array{kicker: string, title: string, dek: string}
 */
function knowledge_base_codex_intro(): array
{
    $description = knowledge_base_codex_site_description();
    $data = knowledge_base_codex_filter_map('knowledge_base_codex_intro', [
        'kicker' => 'Knowledge Base',
        'title' => 'The codex is open.',
        'dek' => $description !== '' ? $description : knowledge_base_codex_audience_line(),
    ]);

    return [
        'kicker' => trim((string) ($data['kicker'] ?? 'Knowledge Base')),
        'title' => trim((string) ($data['title'] ?? 'The codex is open.')),
        'dek' => trim((string) ($data['dek'] ?? '')),
    ];
}

function knowledge_base_codex_the_title(): void
{
    if (function_exists('ap_the_title')) {
        ap_the_title();

        return;
    }
    global $ap_post;
    $title = $ap_post instanceof AP_Post ? (string) $ap_post->post_title : '';
    echo knowledge_base_codex_esc($title);
}

function knowledge_base_codex_the_content(): void
{
    if (function_exists('ap_the_content')) {
        ap_the_content();

        return;
    }
    global $ap_post;
    $content = $ap_post instanceof AP_Post ? (string) $ap_post->post_content : '';
    if (function_exists('ap_format_content')) {
        echo ap_format_content($content, ['mode' => 'auto', 'context' => 'post']);

        return;
    }
    echo nl2br(knowledge_base_codex_esc($content), false);
}

function knowledge_base_codex_post_url(AP_Post $post): string
{
    if (function_exists('ap_get_permalink') && class_exists('AP_Rewrite', false)) {
        try {
            return (string) ap_get_permalink($post);
        } catch (Throwable) {
            // fall through
        }
    }

    return '?p=' . (int) $post->ID;
}

function knowledge_base_codex_plain_text(string $html): string
{
    $html = preg_replace('/<(br|\/p|\/div|\/li|\/h[1-6]|\/blockquote|\/pre)\b[^>]*>/i', ' ', $html) ?? $html;
    $plain = function_exists('ap_strip_all_tags') ? ap_strip_all_tags($html) : strip_tags($html);

    return trim(preg_replace('/\s+/u', ' ', $plain) ?? '');
}

/**
 * Card text. A manual excerpt wins; otherwise the opening of the body.
 * A password-protected post returns an empty string.
 */
function knowledge_base_codex_excerpt(int $words, ?AP_Post $post = null): string
{
    if ($words < 1 || !$post instanceof AP_Post) {
        return '';
    }
    if ($post->isPasswordProtected()) {
        return '';
    }
    $text = trim((string) $post->post_excerpt);
    if ($text === '') {
        $text = (string) $post->post_content;
    }
    $plain = knowledge_base_codex_plain_text($text);
    if ($plain === '') {
        return '';
    }
    $parts = preg_split('/\s+/u', $plain, $words + 1) ?: [];
    if (count($parts) > $words) {
        return implode(' ', array_slice($parts, 0, $words)) . '…';
    }

    return implode(' ', $parts);
}

function knowledge_base_codex_primary_category(AP_Post $post): string
{
    if (!function_exists('ap_get_the_category') || !class_exists('AP_Taxonomy', false)) {
        return '';
    }
    try {
        $terms = ap_get_the_category($post);
    } catch (Throwable) {
        return '';
    }
    foreach ($terms as $term) {
        if (!is_object($term)) {
            continue;
        }
        $name = trim((string) ($term->name ?? ''));
        if ($name !== '') {
            return $name;
        }
    }

    return '';
}

/**
 * @return list<AP_Post>
 */
function knowledge_base_codex_query_posts(string $type, string $orderby, string $order, int $limit): array
{
    if ($limit < 1 || !function_exists('ap_get_posts')) {
        return [];
    }
    try {
        $posts = ap_get_posts([
            'post_type' => $type,
            'post_status' => 'publish',
            'orderby' => $orderby,
            'order' => $order,
            'limit' => $limit,
        ]);
    } catch (Throwable) {
        return [];
    }
    $out = [];
    foreach ($posts as $post) {
        if ($post instanceof AP_Post) {
            $out[] = $post;
        }
    }

    return $out;
}

/**
 * @param list<AP_Post> $posts
 */
function knowledge_base_codex_sort_pages(array $posts): array
{
    usort($posts, static function (AP_Post $a, AP_Post $b): int {
        $order = $a->menu_order <=> $b->menu_order;
        if ($order !== 0) {
            return $order;
        }
        $title = strcasecmp($a->post_title, $b->post_title);
        if ($title !== 0) {
            return $title;
        }

        return $a->ID <=> $b->ID;
    });

    return $posts;
}

/**
 * @param AP_Post $post
 *
 * @return array{id: int, title: string, url: string, excerpt: string, children: list<array<string, mixed>>}
 */
function knowledge_base_codex_node_from_post(AP_Post $post): array
{
    return [
        'id' => (int) $post->ID,
        'title' => (string) $post->post_title,
        'url' => knowledge_base_codex_post_url($post),
        'excerpt' => knowledge_base_codex_excerpt(22, $post),
        'children' => [],
    ];
}

/**
 * Pages as a tree, then articles. Filter `knowledge_base_codex_tree`.
 *
 * @return array{tree: list<array<string, mixed>>, flat: list<array<string, mixed>>}
 */
function knowledge_base_codex_catalog(): array
{
    $pages = knowledge_base_codex_sort_pages(knowledge_base_codex_query_posts('page', 'menu_order', 'ASC', 200));
    $byParent = [];
    $known = [];
    foreach ($pages as $page) {
        $known[(int) $page->ID] = true;
    }
    foreach ($pages as $page) {
        $parent = (int) $page->post_parent;
        if ($parent > 0 && !isset($known[$parent])) {
            $parent = 0;
        }
        $byParent[$parent][] = $page;
    }

    $build = static function (int $parentId) use (&$build, &$byParent): array {
        $nodes = [];
        foreach ($byParent[$parentId] ?? [] as $page) {
            if (!$page instanceof AP_Post) {
                continue;
            }
            $node = knowledge_base_codex_node_from_post($page);
            $node['children'] = $build((int) $page->ID);
            $nodes[] = $node;
        }

        return $nodes;
    };
    $tree = $build(0);

    $groups = [];
    foreach (knowledge_base_codex_query_posts('post', 'post_date', 'ASC', 80) as $post) {
        $label = knowledge_base_codex_primary_category($post);
        if ($label === '') {
            $label = 'Articles';
        }
        $groups[$label][] = knowledge_base_codex_node_from_post($post);
    }
    if ($tree === [] && count($groups) === 1) {
        $tree = array_values($groups)[0];
    } else {
        foreach ($groups as $label => $nodes) {
            $tree[] = [
                'id' => 0,
                'title' => $label,
                'url' => '',
                'excerpt' => '',
                'children' => $nodes,
            ];
        }
    }

    $data = knowledge_base_codex_filter_map('knowledge_base_codex_tree', ['nodes' => $tree]);
    $nodes = $data['nodes'] ?? $tree;
    if (!is_array($nodes)) {
        $nodes = $tree;
    }
    $tree = array_values($nodes);

    $flat = [];
    $walk = static function (array $list) use (&$walk, &$flat): void {
        foreach ($list as $node) {
            if (!is_array($node)) {
                continue;
            }
            if ((int) ($node['id'] ?? 0) > 0 && trim((string) ($node['url'] ?? '')) !== '') {
                $flat[] = $node;
            }
            $children = $node['children'] ?? [];
            if (is_array($children) && $children !== []) {
                $walk($children);
            }
        }
    };
    $walk($tree);

    return ['tree' => $tree, 'flat' => $flat];
}

function knowledge_base_codex_current_id(): int
{
    $post = $GLOBALS['ap_post'] ?? null;
    if ($post instanceof AP_Post && (int) $post->ID > 0) {
        return (int) $post->ID;
    }
    $q = $GLOBALS['ap_query'] ?? null;
    if (!$q instanceof AP_Query) {
        return 0;
    }
    $singular = !empty($q->is_singular) || !empty($q->is_page) || !empty($q->is_single);
    if (!$singular) {
        return 0;
    }
    if ($q->post instanceof AP_Post && (int) $q->post->ID > 0) {
        return (int) $q->post->ID;
    }
    $pageId = (int) $q->get('page_id', 0);
    if ($pageId > 0) {
        return $pageId;
    }

    return max(0, (int) $q->get('p', 0));
}

/**
 * @param list<array<string, mixed>> $nodes
 */
function knowledge_base_codex_render_tree_nodes(array $nodes, int $depth = 0): void
{
    if ($nodes === [] || $depth > 6) {
        return;
    }
    $current = knowledge_base_codex_current_id();
    echo '<ul class="codex-tree__list">';
    foreach ($nodes as $node) {
        if (!is_array($node)) {
            continue;
        }
        $id = (int) ($node['id'] ?? 0);
        $title = trim((string) ($node['title'] ?? ''));
        $url = trim((string) ($node['url'] ?? ''));
        $children = $node['children'] ?? [];
        if (!is_array($children)) {
            $children = [];
        }
        $isCurrent = $id > 0 && $id === $current;
        echo '<li class="codex-tree__item' . ($isCurrent ? ' is-current' : '') . '">';
        if ($id > 0 && $url !== '') {
            echo '<a href="' . knowledge_base_codex_esc_url($url) . '"'
                . ($isCurrent ? ' aria-current="page"' : '') . '>'
                . knowledge_base_codex_esc($title) . '</a>';
        } elseif ($title !== '') {
            echo '<span class="codex-tree__label">' . knowledge_base_codex_esc($title) . '</span>';
        }
        if ($children !== []) {
            knowledge_base_codex_render_tree_nodes($children, $depth + 1);
        }
        echo '</li>';
    }
    echo '</ul>';
}

function knowledge_base_codex_the_tree(): void
{
    $catalog = knowledge_base_codex_catalog();
    echo '<nav class="codex-tree" id="codex-tree" aria-label="Documentation">';
    if ($catalog['tree'] === []) {
        echo '<p class="codex-tree__empty">Articles will be listed here.</p>';
    } else {
        knowledge_base_codex_render_tree_nodes($catalog['tree']);
    }
    echo '</nav>';
}

/**
 * Previous and next articles in contents order.
 *
 * @return array{prev: ?array<string, mixed>, next: ?array<string, mixed>}
 */
function knowledge_base_codex_neighbors(?int $id = null): array
{
    $id = $id ?? knowledge_base_codex_current_id();
    $flat = knowledge_base_codex_catalog()['flat'];
    $prev = null;
    $next = null;
    foreach ($flat as $index => $node) {
        if ((int) ($node['id'] ?? 0) !== $id) {
            continue;
        }
        $prev = $flat[$index - 1] ?? null;
        $next = $flat[$index + 1] ?? null;
        break;
    }
    $data = knowledge_base_codex_filter_map('knowledge_base_codex_neighbors', [
        'prev' => is_array($prev) ? $prev : null,
        'next' => is_array($next) ? $next : null,
    ]);
    $prevOut = is_array($data['prev'] ?? null) ? $data['prev'] : null;
    $nextOut = is_array($data['next'] ?? null) ? $data['next'] : null;

    return ['prev' => $prevOut, 'next' => $nextOut];
}

function knowledge_base_codex_the_pager(?int $id = null): void
{
    $pair = knowledge_base_codex_neighbors($id);
    if ($pair['prev'] === null && $pair['next'] === null) {
        return;
    }
    echo '<nav class="codex-pager" id="codex-pager" aria-label="Document pagination">';
    if (is_array($pair['prev'])) {
        $title = trim((string) ($pair['prev']['title'] ?? ''));
        $url = trim((string) ($pair['prev']['url'] ?? ''));
        if ($title !== '' && $url !== '') {
            echo '<a class="codex-pager__prev" rel="prev" href="' . knowledge_base_codex_esc_url($url) . '">';
            echo '<span class="codex-pager__label">Previous</span>';
            echo '<span class="codex-pager__title">' . knowledge_base_codex_esc($title) . '</span>';
            echo '</a>';
        }
    }
    if (is_array($pair['next'])) {
        $title = trim((string) ($pair['next']['title'] ?? ''));
        $url = trim((string) ($pair['next']['url'] ?? ''));
        if ($title !== '' && $url !== '') {
            echo '<a class="codex-pager__next" rel="next" href="' . knowledge_base_codex_esc_url($url) . '">';
            echo '<span class="codex-pager__label">Next</span>';
            echo '<span class="codex-pager__title">' . knowledge_base_codex_esc($title) . '</span>';
            echo '</a>';
        }
    }
    echo '</nav>';
}

/**
 * Prominent docs search. One field, id codex-search-field.
 */
function knowledge_base_codex_the_search(): void
{
    $value = '';
    $q = $GLOBALS['ap_query'] ?? null;
    if ($q instanceof AP_Query) {
        $value = (string) $q->get('s', '');
    }
    $home = knowledge_base_codex_home_url('/');
    echo '<form class="codex-search" role="search" method="get" action="' . knowledge_base_codex_esc_url($home) . '">';
    echo '<label class="screen-reader-text" for="codex-search-field">Search the docs</label>';
    echo '<input type="search" id="codex-search-field" name="s" placeholder="Search the docs" value="'
        . knowledge_base_codex_esc_attr($value) . '">';
    echo '<button type="submit">Search</button>';
    echo '</form>';
}

/**
 * @return array{id: int, title: string, url: string, excerpt: string}
 */
function knowledge_base_codex_item_from_post(AP_Post $post): array
{
    return [
        'id' => (int) $post->ID,
        'title' => (string) $post->post_title,
        'url' => knowledge_base_codex_post_url($post),
        'excerpt' => knowledge_base_codex_excerpt(28, $post),
    ];
}

/**
 * @return array{kicker: string, title: string}
 */
function knowledge_base_codex_archive_heading(): array
{
    $q = isset($GLOBALS['ap_query']) && $GLOBALS['ap_query'] instanceof AP_Query
        ? $GLOBALS['ap_query']
        : null;
    if (!$q instanceof AP_Query) {
        return ['kicker' => 'Archive', 'title' => 'Archive'];
    }
    if ($q->is_category) {
        $slug = (string) $q->get('category_name', '');
        if (str_contains($slug, '/')) {
            $parts = explode('/', trim($slug, '/'));
            $slug = (string) end($parts);
        }
        $name = $slug !== '' ? ucwords(str_replace('-', ' ', $slug)) : 'Section';

        return ['kicker' => 'Section', 'title' => $name];
    }
    if ($q->is_tag) {
        $tag = trim((string) $q->get('tag', ''));

        return ['kicker' => 'Tag', 'title' => $tag !== '' ? $tag : 'Tag'];
    }
    if ($q->is_author) {
        $author = trim((string) $q->get('author_name', ''));

        return ['kicker' => 'Author', 'title' => $author !== '' ? $author : 'Author'];
    }
    if ($q->is_search) {
        $term = trim((string) $q->get('s', ''));

        return ['kicker' => 'Search', 'title' => $term !== '' ? $term : 'Search'];
    }

    return ['kicker' => 'Archive', 'title' => 'Archive'];
}

function knowledge_base_codex_the_results_pager(?AP_Query $query = null): void
{
    $q = $query;
    if (!$q instanceof AP_Query && isset($GLOBALS['ap_query']) && $GLOBALS['ap_query'] instanceof AP_Query) {
        $q = $GLOBALS['ap_query'];
    }
    if (!$q instanceof AP_Query || $q->max_num_pages < 2) {
        return;
    }
    $current = max(1, (int) $q->get('paged', 1));
    $total = (int) $q->max_num_pages;
    $home = knowledge_base_codex_home_url('/');
    echo '<nav class="codex-pager" id="codex-results-pager" aria-label="Results pagination">';
    if ($current > 1) {
        $prev = $current - 1;
        $url = $prev <= 1 ? $home : rtrim($home, '/') . '/page/' . $prev . '/';
        echo '<a class="codex-pager__prev" rel="prev" href="' . knowledge_base_codex_esc_url($url) . '">';
        echo '<span class="codex-pager__label">Previous</span>';
        echo '<span class="codex-pager__title">Page ' . $prev . '</span>';
        echo '</a>';
    }
    if ($current < $total) {
        $next = $current + 1;
        $url = rtrim($home, '/') . '/page/' . $next . '/';
        echo '<a class="codex-pager__next" rel="next" href="' . knowledge_base_codex_esc_url($url) . '">';
        echo '<span class="codex-pager__label">Next</span>';
        echo '<span class="codex-pager__title">Page ' . $next . '</span>';
        echo '</a>';
    }
    echo '</nav>';
}

function knowledge_base_codex_read_option(string $name, string $default = '', ?AP_DB $db = null): string
{
    try {
        if ($db === null && function_exists('ap_db')) {
            $db = ap_db();
        }
        if (!$db instanceof AP_DB) {
            return $default;
        }
        $val = $db->getVar(
            'SELECT option_value FROM ' . $db->quoteIdentifier($db->table('options'))
            . ' WHERE option_name = ? LIMIT 1',
            [$name]
        );
        if ($val === null || $val === '') {
            return $default;
        }

        return (string) $val;
    } catch (Throwable) {
        return $default;
    }
}

function knowledge_base_codex_write_option(string $name, string $value, ?AP_DB $db = null): bool
{
    try {
        if ($db === null && function_exists('ap_db')) {
            $db = ap_db();
        }
        if (!$db instanceof AP_DB) {
            return false;
        }
        $existing = $db->getVar(
            'SELECT option_id FROM ' . $db->quoteIdentifier($db->table('options'))
            . ' WHERE option_name = ? LIMIT 1',
            [$name]
        );
        if ($existing !== null) {
            return $db->update(
                'options',
                ['option_value' => $value],
                ['option_name' => $name]
            ) !== false;
        }

        return $db->insert('options', [
            'option_name' => $name,
            'option_value' => $value,
            'autoload' => 'yes',
        ]) !== false;
    } catch (Throwable) {
        return false;
    }
}

/**
 * @param array<string, mixed> $query
 */
function knowledge_base_codex_admin_path_url(string $file, array $query = [], ?AP_DB $db = null): string
{
    $file = ltrim($file, '/');
    $url = '';

    if (class_exists('AP_Admin', false) && method_exists('AP_Admin', 'url')) {
        try {
            $url = (string) AP_Admin::url($file, $query);
        } catch (Throwable) {
            $url = '';
        }
    }
    if ($url === '' && function_exists('ap_site_url')) {
        try {
            $url = (string) ap_site_url('ap-admin/' . $file, $db);
        } catch (Throwable) {
            $url = '';
        }
    }
    if ($url === '') {
        $site = knowledge_base_codex_read_option('siteurl', '', $db);
        if ($site === '') {
            $site = knowledge_base_codex_read_option('home', '', $db);
        }
        $url = $site !== ''
            ? rtrim($site, '/') . '/ap-admin/' . $file
            : '/ap-admin/' . $file;
    }
    if ($query !== [] && !str_contains($url, '?')) {
        $qs = http_build_query($query);
        if ($qs !== '') {
            $url .= '?' . $qs;
        }
    }

    return $url;
}

function knowledge_base_codex_is_user_logged_in(?AP_DB $db = null): bool
{
    if (function_exists('ap_is_user_logged_in') && class_exists('AP_Session', false)) {
        try {
            return ap_is_user_logged_in($db);
        } catch (Throwable) {
            return false;
        }
    }

    return false;
}

function knowledge_base_codex_users_can_register(?AP_DB $db = null): bool
{
    if (function_exists('ap_users_can_register')) {
        try {
            return ap_users_can_register($db);
        } catch (Throwable) {
            // fall through
        }
    }
    $raw = knowledge_base_codex_read_option('users_can_register', '0', $db);

    return $raw === '1' || $raw === 'true' || $raw === 'yes' || $raw === 'on';
}

/**
 * @return array{login_url: string, register_url: string, can_register: bool}|null
 */
function knowledge_base_codex_get_guest_auth_links(?AP_DB $db = null): ?array
{
    if (knowledge_base_codex_is_user_logged_in($db)) {
        return null;
    }

    $loginUrl = '';
    if (class_exists('AP_Registration', false) && method_exists('AP_Registration', 'loginActionUrl')) {
        try {
            $loginUrl = (string) AP_Registration::loginActionUrl('login', [], $db);
        } catch (Throwable) {
            $loginUrl = '';
        }
    }
    if ($loginUrl === '') {
        $loginUrl = knowledge_base_codex_admin_path_url('login.php', [], $db);
    }

    $canRegister = knowledge_base_codex_users_can_register($db);
    $registerUrl = '';
    if ($canRegister) {
        if (class_exists('AP_Registration', false) && method_exists('AP_Registration', 'loginActionUrl')) {
            try {
                $registerUrl = (string) AP_Registration::loginActionUrl('register', [], $db);
            } catch (Throwable) {
                $registerUrl = '';
            }
        }
        if ($registerUrl === '') {
            $registerUrl = knowledge_base_codex_admin_path_url('login.php', ['action' => 'register'], $db);
        }
    }

    if ($loginUrl === '' && !($canRegister && $registerUrl !== '')) {
        return null;
    }

    return [
        'login_url' => $loginUrl,
        'register_url' => $canRegister ? $registerUrl : '',
        'can_register' => $canRegister && $registerUrl !== '',
    ];
}

/**
 * @return array{display_name: string, profile_url: string, logout_url: string}|null
 */
function knowledge_base_codex_get_account_indicator(?AP_DB $db = null): ?array
{
    if (!knowledge_base_codex_is_user_logged_in($db) || !function_exists('ap_get_current_user')) {
        return null;
    }
    try {
        $user = ap_get_current_user($db);
    } catch (Throwable) {
        return null;
    }
    if (!$user instanceof AP_User) {
        return null;
    }

    $displayName = trim((string) $user->display_name);
    if ($displayName === '') {
        $displayName = trim((string) $user->user_login);
    }
    if ($displayName === '') {
        $displayName = 'Member';
    }

    $logoutBase = knowledge_base_codex_admin_path_url('login.php', ['action' => 'logout'], $db);
    $logoutUrl = $logoutBase;
    if (function_exists('ap_nonce_url')) {
        try {
            $logoutUrl = ap_nonce_url($logoutBase, 'log-out', '_ap_nonce', (int) $user->ID);
        } catch (Throwable) {
            $logoutUrl = $logoutBase;
        }
    }

    return [
        'display_name' => $displayName,
        'profile_url' => knowledge_base_codex_admin_path_url('profile.php', [], $db),
        'logout_url' => $logoutUrl,
    ];
}

function knowledge_base_codex_the_account_indicator(?AP_DB $db = null): void
{
    $info = knowledge_base_codex_get_account_indicator($db);
    if ($info !== null) {
        echo '<div class="site-account site-account--user" role="navigation" aria-label="Account">';
        if ($info['profile_url'] !== '') {
            echo '<a class="site-account__name" href="' . knowledge_base_codex_esc_url($info['profile_url']) . '">'
                . knowledge_base_codex_esc($info['display_name']) . '</a>';
        } else {
            echo knowledge_base_codex_esc($info['display_name']);
        }
        if ($info['logout_url'] !== '') {
            echo '<a class="site-account__logout" href="' . knowledge_base_codex_esc_url($info['logout_url']) . '">Log out</a>';
        }
        echo '</div>';

        return;
    }

    $guest = knowledge_base_codex_get_guest_auth_links($db);
    if ($guest === null) {
        return;
    }

    echo '<div class="site-account site-account--guest" role="navigation" aria-label="Account">';
    if ($guest['login_url'] !== '') {
        echo '<a class="site-account__login" href="' . knowledge_base_codex_esc_url($guest['login_url']) . '">Log in</a>';
    }
    if ($guest['can_register'] && $guest['register_url'] !== '') {
        echo '<a class="site-account__register" href="' . knowledge_base_codex_esc_url($guest['register_url']) . '">Register</a>';
    }
    echo '</div>';
}

/**
 * @param array<string, mixed> $data
 *
 * @return array<string, mixed>
 */
function knowledge_base_codex_filter_map(string $hook, array $data): array
{
    if (!function_exists('ap_apply_filters')) {
        return $data;
    }
    $filtered = ap_apply_filters($hook, $data);
    if (!is_array($filtered)) {
        return $data;
    }

    return array_is_list($data) ? $filtered : array_merge($data, $filtered);
}

/**
 * @return list<array{name: string, forums: list<array<string, mixed>>}>
 */
function knowledge_base_codex_get_forum_index_data(): array
{
    $data = [];
    if (function_exists('ap_get_forum_index_data')) {
        try {
            $data = ap_get_forum_index_data();
        } catch (Throwable) {
            $data = [];
        }
    } elseif (class_exists('AP_Forum', false)) {
        try {
            $data = AP_Forum::getIndexData();
        } catch (Throwable) {
            $data = [];
        }
    }
    if (function_exists('ap_apply_filters')) {
        $filtered = ap_apply_filters('knowledge_base_codex_forum_index_data', $data);
        if (is_array($filtered)) {
            $data = $filtered;
        }
    }

    return array_values($data);
}

/**
 * @return list<array<string, mixed>>
 */
function knowledge_base_codex_get_forum_topics_data(int $forumId = 0): array
{
    $data = [];
    if ($forumId > 0) {
        $page = 1;
        if (isset($GLOBALS['ap_query']) && $GLOBALS['ap_query'] instanceof AP_Query) {
            $page = max(1, (int) $GLOBALS['ap_query']->get('paged', 1));
        }
        $args = ['per_page' => 20, 'page' => $page];
        if (function_exists('ap_get_forum_topics_data')) {
            try {
                $data = ap_get_forum_topics_data($forumId, $args);
            } catch (Throwable) {
                $data = [];
            }
        } elseif (class_exists('AP_Forum', false)) {
            try {
                $data = AP_Forum::getTopicsDisplayData($forumId, $args);
            } catch (Throwable) {
                $data = [];
            }
        }
    }
    if (function_exists('ap_apply_filters')) {
        $filtered = ap_apply_filters('knowledge_base_codex_forum_topics_data', $data, $forumId);
        if (is_array($filtered)) {
            $data = $filtered;
        }
    }

    return array_values($data);
}

/**
 * @return list<array<string, mixed>>
 */
function knowledge_base_codex_get_topic_posts_data(int $topicId = 0): array
{
    $data = [];
    if ($topicId > 0) {
        $page = 1;
        if (isset($GLOBALS['ap_query']) && $GLOBALS['ap_query'] instanceof AP_Query) {
            $page = max(1, (int) $GLOBALS['ap_query']->get('paged', 1));
        }
        $args = ['per_page' => 20, 'page' => $page];
        if (function_exists('ap_get_topic_posts_data')) {
            try {
                $data = ap_get_topic_posts_data($topicId, $args);
            } catch (Throwable) {
                $data = [];
            }
        } elseif (class_exists('AP_Forum', false)) {
            try {
                $data = AP_Forum::getPostsDisplayData($topicId, $args);
            } catch (Throwable) {
                $data = [];
            }
        }
    }
    if (function_exists('ap_apply_filters')) {
        $filtered = ap_apply_filters('knowledge_base_codex_topic_posts_data', $data, $topicId);
        if (is_array($filtered)) {
            $data = $filtered;
        }
    }

    return array_values($data);
}

/**
 * @return array{type: string, message: string}|null
 */
function knowledge_base_codex_get_forum_notice(): ?array
{
    if (function_exists('ap_get_forum_notice')) {
        return ap_get_forum_notice();
    }
    if (class_exists('AP_Forum_Front', false)) {
        return AP_Forum_Front::getNotice();
    }

    return null;
}

/**
 * @return array{query: string, total: int, results: list<array<string, mixed>>}
 */
function knowledge_base_codex_get_forum_search_data(): array
{
    $data = [
        'query' => '',
        'total' => 0,
        'results' => [],
    ];
    $q = isset($GLOBALS['ap_query']) && $GLOBALS['ap_query'] instanceof AP_Query
        ? $GLOBALS['ap_query']
        : null;
    if ($q instanceof AP_Query) {
        if (!empty($q->get('ap_forum_cannot_view', false))) {
            return $data;
        }
        $data['query'] = trim((string) $q->get('forum_s', ''));
        if ($data['query'] === '') {
            $data['query'] = trim((string) $q->get('s', ''));
        }
        $data['total'] = (int) $q->get('forum_search_total', 0);
        $results = $q->get('forum_search_results', []);
        $data['results'] = is_array($results) ? array_values($results) : [];
    }

    return $data;
}

function knowledge_base_codex_forum_search_url(string $query = ''): string
{
    if (function_exists('ap_forum_search_url')) {
        return ap_forum_search_url($query);
    }
    if (class_exists('AP_Forum', false)) {
        return AP_Forum::searchUrl($query);
    }

    return knowledge_base_codex_home_url('/forums/search/');
}
