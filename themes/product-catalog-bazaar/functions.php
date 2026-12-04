<?php

/**
 * Product Catalog: Bazaar — a storefront theme.
 *
 * The stall leads with a product grid, category filters, and a product
 * detail layout. Cart and checkout are header links. Light and dark follow
 * the device, with a header toggle for system, light, or dark.
 *
 * @package Product_Catalog_Bazaar
 */

declare(strict_types=1);

/** Option storing the site default appearance: system, light, or dark. */
const PRODUCT_CATALOG_BAZAAR_COLOR_MODE_OPTION = 'product_catalog_bazaar_color_mode';

/** Site default when the option is missing or invalid. */
const PRODUCT_CATALOG_BAZAAR_DEFAULT_COLOR_MODE = 'system';

/** localStorage key shared with js/theme.js. */
const PRODUCT_CATALOG_BAZAAR_THEME_STORAGE_KEY = 'product-catalog-bazaar-color-mode';

/** Stylesheet version (fallback when style.css header is unavailable). */
const PRODUCT_CATALOG_BAZAAR_THEME_VERSION = '1.0.0';

/**
 * Register nav locations and widget areas (idempotent).
 */
function product_catalog_bazaar_register_theme_chrome(): void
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
        ap_register_sidebar('sidebar-shop', [
            'name' => 'Shop rail',
            'description' => 'Widgets beside the catalog. Leave empty for a single column.',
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
        AP_Widgets::registerSidebar('sidebar-shop', [
            'name' => 'Shop rail',
            'description' => 'Widgets beside the catalog.',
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
function product_catalog_bazaar_register_theme_hooks(): void
{
    product_catalog_bazaar_register_theme_chrome();

    if (!function_exists('ap_add_action')) {
        return;
    }
    ap_add_action('ap_enqueue_scripts', 'product_catalog_bazaar_enqueue_assets');
    if (function_exists('ap_add_filter')) {
        ap_add_filter('ap_template_hierarchy', 'product_catalog_bazaar_forum_template_hierarchy', 10, 2);
        ap_add_filter('ap_body_class', 'product_catalog_bazaar_filter_body_class', 10, 2);
    }
}

product_catalog_bazaar_register_theme_hooks();
if (function_exists('ap_add_action')) {
    ap_add_action('ap_after_setup_theme', 'product_catalog_bazaar_register_theme_hooks');
}

/**
 * Enqueue the theme stylesheet and the appearance script.
 */
function product_catalog_bazaar_enqueue_assets(): void
{
    if (!function_exists('ap_enqueue_style')) {
        return;
    }

    $ver = PRODUCT_CATALOG_BAZAAR_THEME_VERSION;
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
        ap_enqueue_style('product-catalog-bazaar-parent', $templateUri . '/style.css', [], $ver);
        if ($styleCss !== '') {
            ap_enqueue_style('product-catalog-bazaar-style', $styleCss, ['product-catalog-bazaar-parent'], $ver);
        }
    } elseif ($styleCss !== '') {
        ap_enqueue_style('product-catalog-bazaar-style', $styleCss, [], $ver);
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
        ap_enqueue_script('product-catalog-bazaar-theme', $js, [], $ver, true);
    }
}

/**
 * @return list<string>
 */
function product_catalog_bazaar_color_modes(): array
{
    return ['system', 'light', 'dark'];
}

/**
 * Normalize a mode slug. Unknown values become the default (system).
 */
function product_catalog_bazaar_sanitize_color_mode(string $mode): string
{
    $mode = strtolower(trim($mode));
    $mode = preg_replace('/[^a-z]/', '', $mode) ?? '';
    if (in_array($mode, product_catalog_bazaar_color_modes(), true)) {
        return $mode;
    }

    return PRODUCT_CATALOG_BAZAAR_DEFAULT_COLOR_MODE;
}

/**
 * Site default appearance. Does not read the device.
 */
function product_catalog_bazaar_get_color_mode(?AP_DB $db = null): string
{
    return product_catalog_bazaar_sanitize_color_mode(product_catalog_bazaar_read_option(
        PRODUCT_CATALOG_BAZAAR_COLOR_MODE_OPTION,
        PRODUCT_CATALOG_BAZAAR_DEFAULT_COLOR_MODE,
        $db
    ));
}

/**
 * Persist the site default. Returns false for unknown modes.
 */
function product_catalog_bazaar_set_color_mode(string $mode, ?AP_DB $db = null): bool
{
    $clean = strtolower(trim($mode));
    $clean = preg_replace('/[^a-z]/', '', $clean) ?? '';
    if (!in_array($clean, product_catalog_bazaar_color_modes(), true)) {
        return false;
    }

    return product_catalog_bazaar_write_option(PRODUCT_CATALOG_BAZAAR_COLOR_MODE_OPTION, $clean, $db);
}

/**
 * Inline script: apply stored or system appearance before first paint.
 */
function product_catalog_bazaar_color_mode_boot_script(): string
{
    $key = PRODUCT_CATALOG_BAZAAR_THEME_STORAGE_KEY;
    $server = product_catalog_bazaar_get_color_mode();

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
function product_catalog_bazaar_the_color_mode_toggle(): void
{
    $mode = product_catalog_bazaar_get_color_mode();
    $label = $mode === 'system' ? 'Auto' : ucfirst($mode);

    echo '<div class="bazaar-theme-toggle" data-bazaar-theme-toggle>';
    echo '<button type="button" class="bazaar-theme-toggle__btn" data-bazaar-theme-cycle'
        . ' data-mode="' . product_catalog_bazaar_esc_attr($mode) . '"'
        . ' aria-label="' . product_catalog_bazaar_esc_attr('Color mode: ' . $label . '. Activate to change.') . '"'
        . ' title="' . product_catalog_bazaar_esc_attr('Appearance: ' . $label) . '">';
    echo '<span class="bazaar-theme-toggle__icon bazaar-theme-toggle__icon--system" aria-hidden="true">'
        . '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">'
        . '<rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/>'
        . '</svg></span>';
    echo '<span class="bazaar-theme-toggle__icon bazaar-theme-toggle__icon--light" aria-hidden="true">'
        . '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round">'
        . '<circle cx="12" cy="12" r="4"/>'
        . '<path d="M12 3v2M12 19v2M4.2 4.2l1.4 1.4M18.4 18.4l1.4 1.4M3 12h2M19 12h2M4.2 19.8l1.4-1.4M18.4 5.6l1.4-1.4"/>'
        . '</svg></span>';
    echo '<span class="bazaar-theme-toggle__icon bazaar-theme-toggle__icon--dark" aria-hidden="true">'
        . '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">'
        . '<path d="M21 14.5A8.5 8.5 0 1 1 9.5 3 7 7 0 0 0 21 14.5z"/>'
        . '</svg></span>';
    echo '<span class="bazaar-theme-toggle__text" data-bazaar-theme-label>'
        . product_catalog_bazaar_esc($label) . '</span>';
    echo '</button></div>';
}

/**
 * Space-separated theme body classes.
 */
function product_catalog_bazaar_body_class(?AP_DB $db = null): string
{
    $mode = product_catalog_bazaar_get_color_mode($db);
    $classes = [
        'product-catalog-bazaar-theme',
        'product-catalog-bazaar-mode-' . $mode,
    ];
    if ($mode === 'dark') {
        $classes[] = 'product-catalog-bazaar-scheme-night';
    } elseif ($mode === 'light') {
        $classes[] = 'product-catalog-bazaar-scheme-day';
    }
    $classes[] = 'bazaar-layout-wide';
    $forumView = product_catalog_bazaar_get_forum_view();
    if ($forumView !== '') {
        $classes[] = 'product-catalog-bazaar-forum';
        $classes[] = 'product-catalog-bazaar-forum--' . $forumView;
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
function product_catalog_bazaar_filter_body_class(array $classes, $query = null): array
{
    $add = preg_split('/\s+/', trim(product_catalog_bazaar_body_class())) ?: [];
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
function product_catalog_bazaar_is_wide(?AP_Query $query = null): bool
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
function product_catalog_bazaar_get_forum_view(?AP_Query $query = null): string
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
function product_catalog_bazaar_forum_template_hierarchy(array $templates, $query = null): array
{
    $view = product_catalog_bazaar_get_forum_view($query instanceof AP_Query ? $query : null);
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

function product_catalog_bazaar_esc(string $text): string
{
    return function_exists('ap_esc_html')
        ? ap_esc_html($text)
        : htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function product_catalog_bazaar_esc_attr(string $text): string
{
    return function_exists('ap_esc_attr')
        ? ap_esc_attr($text)
        : htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function product_catalog_bazaar_esc_url(string $url): string
{
    return function_exists('ap_esc_url')
        ? ap_esc_url($url)
        : htmlspecialchars($url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function product_catalog_bazaar_home_url(string $path = '/'): string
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

function product_catalog_bazaar_forums_url(): string
{
    if (function_exists('ap_forums_url')) {
        try {
            $url = (string) ap_forums_url();
            if ($url !== '') {
                return $url;
            }
        } catch (Throwable) {
            // fall through
        }
    }

    return product_catalog_bazaar_home_url('/forums/');
}

function product_catalog_bazaar_site_name(?AP_DB $db = null): string
{
    $name = product_catalog_bazaar_read_option('blogname', '', $db);

    return $name !== '' ? $name : 'Product Catalog: Bazaar';
}

function product_catalog_bazaar_site_description(?AP_DB $db = null): string
{
    return product_catalog_bazaar_read_option('blogdescription', '', $db);
}

function product_catalog_bazaar_audience_line(): string
{
    return 'A catalog for shops selling digital goods, merch, and physical items.';
}

/**
 * Home intro. Filter `product_catalog_bazaar_intro`.
 *
 * @return array{kicker: string, title: string, dek: string}
 */
function product_catalog_bazaar_intro(): array
{
    $description = product_catalog_bazaar_site_description();
    $data = product_catalog_bazaar_filter_map('product_catalog_bazaar_intro', [
        'kicker' => 'Catalog',
        'title' => 'The stall is open.',
        'dek' => $description !== '' ? $description : product_catalog_bazaar_audience_line(),
    ]);

    return [
        'kicker' => trim((string) ($data['kicker'] ?? 'Catalog')),
        'title' => trim((string) ($data['title'] ?? 'The stall is open.')),
        'dek' => trim((string) ($data['dek'] ?? '')),
    ];
}

function product_catalog_bazaar_the_title(): void
{
    if (function_exists('ap_the_title')) {
        ap_the_title();

        return;
    }
    global $ap_post;
    $title = $ap_post instanceof AP_Post ? (string) $ap_post->post_title : '';
    echo product_catalog_bazaar_esc($title);
}

function product_catalog_bazaar_the_content(): void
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
    echo nl2br(product_catalog_bazaar_esc($content), false);
}

function product_catalog_bazaar_post_url(AP_Post $post): string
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

function product_catalog_bazaar_plain_text(string $html): string
{
    $html = preg_replace('/<(br|\/p|\/div|\/li|\/h[1-6]|\/blockquote|\/pre)\b[^>]*>/i', ' ', $html) ?? $html;
    $plain = function_exists('ap_strip_all_tags') ? ap_strip_all_tags($html) : strip_tags($html);

    return trim(preg_replace('/\s+/u', ' ', $plain) ?? '');
}

/**
 * Card text. A manual excerpt wins; otherwise the opening of the body.
 * A password-protected post returns an empty string.
 */
function product_catalog_bazaar_excerpt(int $words, ?AP_Post $post = null): string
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
    $plain = product_catalog_bazaar_plain_text($text);
    if ($plain === '') {
        return '';
    }
    $parts = preg_split('/\s+/u', $plain, $words + 1) ?: [];
    if (count($parts) > $words) {
        return implode(' ', array_slice($parts, 0, $words)) . '…';
    }

    return implode(' ', $parts);
}

function product_catalog_bazaar_member_name(AP_Post $post): string
{
    $id = (int) ($post->post_author ?? 0);
    if ($id > 0 && function_exists('ap_get_userdata')) {
        try {
            $user = ap_get_userdata($id);
            if ($user instanceof AP_User) {
                $name = trim((string) $user->display_name);
                if ($name === '') {
                    $name = trim((string) $user->user_login);
                }
                if ($name !== '') {
                    return $name;
                }
            }
        } catch (Throwable) {
            // fall through
        }
    }

    return 'Member';
}

function product_catalog_bazaar_format_date(string $raw): string
{
    $raw = trim($raw);
    if ($raw === '') {
        return '';
    }
    $ts = strtotime($raw);
    if ($ts === false) {
        return $raw;
    }

    return date('M j, Y', $ts);
}

/**
 * @return list<AP_Post>
 */
function product_catalog_bazaar_query_posts(string $type, string $orderby, string $order, int $limit): array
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
    if ($orderby === 'post_date') {
        usort($out, static function (AP_Post $a, AP_Post $b) use ($order): int {
            $cmp = strcmp((string) $a->post_date, (string) $b->post_date);
            if ($cmp === 0) {
                $cmp = $a->ID <=> $b->ID;
            }

            return strtoupper($order) === 'ASC' ? $cmp : -$cmp;
        });
    }

    return $out;
}

/**
 * Header search. One field, id bazaar-search-field. Always GET.
 */
function product_catalog_bazaar_the_search(): void
{
    $value = '';
    $q = $GLOBALS['ap_query'] ?? null;
    if ($q instanceof AP_Query) {
        $value = (string) $q->get('s', '');
    }
    $home = product_catalog_bazaar_home_url('/');
    echo '<form class="bazaar-search" role="search" method="get" action="'
        . product_catalog_bazaar_esc_url($home) . '">';
    echo '<label class="screen-reader-text" for="bazaar-search-field">Search goods</label>';
    echo '<input type="search" id="bazaar-search-field" name="s" placeholder="Search goods" value="'
        . product_catalog_bazaar_esc_attr($value) . '">';
    echo '<button type="submit">Search</button>';
    echo '</form>';
}

/**
 * @return array{topics: int, posts: int, members: int}
 */
function product_catalog_bazaar_board_stats(): array
{
    $stats = ['topics' => 0, 'posts' => 0, 'members' => 0];
    if (function_exists('ap_get_forum_board_stats')) {
        try {
            $raw = ap_get_forum_board_stats();
            if (is_array($raw)) {
                $stats['topics'] = max(0, (int) ($raw['topics'] ?? 0));
                $stats['posts'] = max(0, (int) ($raw['posts'] ?? 0));
                $stats['members'] = max(0, (int) ($raw['members'] ?? 0));
            }
        } catch (Throwable) {
            // keep zeros
        }
    }

    $data = product_catalog_bazaar_filter_map('product_catalog_bazaar_stats', $stats);

    return [
        'topics' => max(0, (int) ($data['topics'] ?? 0)),
        'posts' => max(0, (int) ($data['posts'] ?? 0)),
        'members' => max(0, (int) ($data['members'] ?? 0)),
    ];
}

function product_catalog_bazaar_the_stats(): void
{
    $stats = product_catalog_bazaar_board_stats();
    if (($stats['topics'] + $stats['posts'] + $stats['members']) < 1) {
        return;
    }
    echo '<ul class="bazaar-stats" id="bazaar-stats">';
    foreach (['topics' => 'Topics', 'posts' => 'Posts', 'members' => 'Members'] as $key => $label) {
        echo '<li><span class="bazaar-stats__value">' . (int) $stats[$key] . '</span>';
        echo '<span class="bazaar-stats__label">' . product_catalog_bazaar_esc($label) . '</span></li>';
    }
    echo '</ul>';
}

/**
 * @return list<array<string, mixed>>
 */
function product_catalog_bazaar_forum_cards(): array
{
    $cards = [];
    foreach (product_catalog_bazaar_get_forum_index_data() as $category) {
        if (!is_array($category)) {
            continue;
        }
        $kicker = trim((string) ($category['name'] ?? 'Forum'));
        $forums = is_array($category['forums'] ?? null) ? $category['forums'] : [];
        foreach ($forums as $forum) {
            if (!is_array($forum)) {
                continue;
            }
            $title = trim((string) ($forum['name'] ?? ''));
            if ($title === '') {
                continue;
            }
            $last = is_array($forum['last_post'] ?? null) ? $forum['last_post'] : null;
            $meta = '';
            if ($last !== null) {
                $lastTitle = trim((string) ($last['title'] ?? ''));
                $lastAuthor = trim((string) ($last['author'] ?? ''));
                if ($lastTitle !== '') {
                    $meta = 'Latest: ' . $lastTitle;
                    if ($lastAuthor !== '') {
                        $meta .= ' · ' . $lastAuthor;
                    }
                }
            }
            $cards[] = [
                'kicker' => $kicker !== '' ? $kicker : 'Forum',
                'title' => $title,
                'url' => trim((string) ($forum['url'] ?? '')),
                'excerpt' => trim((string) ($forum['description'] ?? '')),
                'meta' => $meta,
                'topics' => (int) ($forum['topics'] ?? $forum['topic_count'] ?? 0),
                'posts' => (int) ($forum['posts'] ?? $forum['post_count'] ?? 0),
            ];
        }
    }

    return $cards;
}

/**
 * Latest published posts as discussion cards, newest first.
 *
 * Filter `product_catalog_bazaar_cards` with a `cards` list.
 *
 * @return list<array<string, mixed>>
 */
function product_catalog_bazaar_discussion_cards(int $limit = 8): array
{
    $cards = [];
    foreach (product_catalog_bazaar_query_posts('post', 'post_date', 'DESC', $limit) as $post) {
        $date = product_catalog_bazaar_format_date((string) ($post->post_date ?? ''));
        $who = product_catalog_bazaar_member_name($post);
        $meta = $who;
        if ($date !== '') {
            $meta .= ' · ' . $date;
        }
        $cards[] = [
            'kicker' => 'Discussion',
            'title' => (string) $post->post_title,
            'url' => product_catalog_bazaar_post_url($post),
            'excerpt' => product_catalog_bazaar_excerpt(28, $post),
            'meta' => $meta,
        ];
    }
    $data = product_catalog_bazaar_filter_map('product_catalog_bazaar_cards', ['cards' => $cards]);
    $list = $data['cards'] ?? [];

    return is_array($list) ? array_values($list) : [];
}

/**
 * @param list<array<string, mixed>> $cards
 */
function product_catalog_bazaar_the_cards(array $cards, string $modifier = ''): void
{
    if ($cards === []) {
        return;
    }
    $class = 'bazaar-cards';
    if ($modifier !== '') {
        $class .= ' bazaar-cards--' . preg_replace('/[^a-z0-9\-]/', '', $modifier);
    }
    echo '<div class="' . product_catalog_bazaar_esc_attr($class) . '">';
    foreach ($cards as $card) {
        if (!is_array($card)) {
            continue;
        }
        $title = trim((string) ($card['title'] ?? ''));
        $url = trim((string) ($card['url'] ?? ''));
        $kicker = trim((string) ($card['kicker'] ?? ''));
        $excerpt = trim((string) ($card['excerpt'] ?? ''));
        $meta = trim((string) ($card['meta'] ?? ''));
        $hasCounts = array_key_exists('topics', $card) || array_key_exists('posts', $card);
        echo '<article class="bazaar-card">';
        if ($kicker !== '') {
            echo '<p class="bazaar-kicker">' . product_catalog_bazaar_esc($kicker) . '</p>';
        }
        echo '<h3 class="bazaar-card__title">';
        if ($url !== '') {
            echo '<a href="' . product_catalog_bazaar_esc_url($url) . '">'
                . product_catalog_bazaar_esc($title) . '</a>';
        } else {
            echo product_catalog_bazaar_esc($title);
        }
        echo '</h3>';
        if ($excerpt !== '') {
            echo '<p class="bazaar-card__excerpt">' . product_catalog_bazaar_esc($excerpt) . '</p>';
        }
        if ($hasCounts) {
            $topics = (int) ($card['topics'] ?? 0);
            $posts = (int) ($card['posts'] ?? 0);
            echo '<p class="bazaar-card__counts">';
            echo '<span>' . $topics . ' topics</span>';
            echo '<span>' . $posts . ' posts</span>';
            echo '</p>';
        }
        if ($meta !== '') {
            echo '<p class="bazaar-card__meta">' . product_catalog_bazaar_esc($meta) . '</p>';
        }
        echo '</article>';
    }
    echo '</div>';
}

function product_catalog_bazaar_cart_url(): string
{
    return product_catalog_bazaar_home_url('/cart/');
}

function product_catalog_bazaar_checkout_url(): string
{
    return product_catalog_bazaar_home_url('/checkout/');
}

function product_catalog_bazaar_add_to_cart_url(int $postId): string
{
    $url = product_catalog_bazaar_cart_url();
    $join = str_contains($url, '?') ? '&' : '?';

    return $url . $join . 'add=' . max(0, $postId);
}

function product_catalog_bazaar_sanitize_slug(string $value): string
{
    $value = strtolower(trim($value));
    $value = preg_replace('/[^a-z0-9\-]+/', '-', $value) ?? '';

    return trim($value, '-');
}

function product_catalog_bazaar_active_category(): string
{
    $raw = '';
    if (isset($_GET['bazaar_cat'])) {
        $raw = (string) $_GET['bazaar_cat'];
    }
    $q = $GLOBALS['ap_query'] ?? null;
    if ($raw === '' && $q instanceof AP_Query) {
        $raw = (string) $q->get('bazaar_cat', '');
        if ($raw === '') {
            $raw = (string) $q->get('category_name', '');
        }
    }
    if (str_contains($raw, '/')) {
        $parts = explode('/', trim($raw, '/'));
        $raw = (string) end($parts);
    }

    return product_catalog_bazaar_sanitize_slug($raw);
}

function product_catalog_bazaar_category_url(string $slug): string
{
    $home = product_catalog_bazaar_home_url('/');
    $slug = product_catalog_bazaar_sanitize_slug($slug);
    if ($slug === '') {
        return $home;
    }
    $join = str_contains($home, '?') ? '&' : '?';

    return $home . $join . 'bazaar_cat=' . rawurlencode($slug);
}

function product_catalog_bazaar_kind_label(string $kind): string
{
    $kind = product_catalog_bazaar_sanitize_slug($kind);

    return match ($kind) {
        'digital' => 'Digital',
        'merch' => 'Merch',
        'physical' => 'Physical',
        '' => '',
        default => ucwords(str_replace('-', ' ', $kind)),
    };
}

/**
 * Show a plain number as a price. Text that already has a currency mark stays.
 */
function product_catalog_bazaar_format_price(string $raw): string
{
    $raw = trim($raw);
    if ($raw === '') {
        return '';
    }
    $number = str_replace([',', ' '], '', $raw);
    if ($number !== '' && preg_match('/^\d+(\.\d+)?$/', $number) === 1) {
        return '$' . number_format((float) $number, 2, '.', ',');
    }

    return $raw;
}

function product_catalog_bazaar_meta_string(int $postId, string $key): string
{
    if ($postId < 1 || !function_exists('ap_get_post_meta')) {
        return '';
    }
    try {
        $value = ap_get_post_meta($postId, $key, true);
    } catch (Throwable) {
        return '';
    }

    return is_string($value) ? trim($value) : '';
}

/**
 * One published post as a good. Price, kind, image, and category are post meta.
 *
 * @return array<string, mixed>
 */
function product_catalog_bazaar_good_from_post(AP_Post $post): array
{
    $id = (int) $post->ID;
    $kind = product_catalog_bazaar_sanitize_slug(product_catalog_bazaar_meta_string($id, 'bazaar_kind'));
    $category = product_catalog_bazaar_sanitize_slug(product_catalog_bazaar_meta_string($id, 'bazaar_category'));
    $categoryLabel = $category !== '' ? ucwords(str_replace('-', ' ', $category)) : '';
    if ($category === '' && class_exists('AP_Taxonomy', false) && function_exists('ap_get_the_category')) {
        try {
            $terms = ap_get_the_category($id);
        } catch (Throwable) {
            $terms = [];
        }
        if (is_array($terms) && isset($terms[0]) && is_object($terms[0])) {
            $category = product_catalog_bazaar_sanitize_slug((string) ($terms[0]->slug ?? ''));
            $categoryLabel = trim((string) ($terms[0]->name ?? ''));
        }
    }
    $image = product_catalog_bazaar_meta_string($id, 'bazaar_image');
    if ($image !== '' && !preg_match('#^(https?:)?//#i', $image) && !str_starts_with($image, '/')) {
        $image = '';
    }

    return [
        'id' => $id,
        'title' => (string) $post->post_title,
        'url' => product_catalog_bazaar_post_url($post),
        'excerpt' => product_catalog_bazaar_excerpt(22, $post),
        'price' => product_catalog_bazaar_format_price(product_catalog_bazaar_meta_string($id, 'bazaar_price')),
        'kind' => $kind,
        'kind_label' => product_catalog_bazaar_kind_label($kind),
        'image' => $image,
        'category' => $category,
        'category_label' => $categoryLabel,
    ];
}

/**
 * Published posts as goods, newest first.
 *
 * Filter `product_catalog_bazaar_goods` with a `goods` list.
 *
 * @return list<array<string, mixed>>
 */
function product_catalog_bazaar_collect_goods(int $limit = 24): array
{
    $goods = [];
    foreach (product_catalog_bazaar_query_posts('post', 'post_date', 'DESC', $limit) as $post) {
        $goods[] = product_catalog_bazaar_good_from_post($post);
    }
    $data = product_catalog_bazaar_filter_map('product_catalog_bazaar_goods', ['goods' => $goods]);
    $list = $data['goods'] ?? [];
    if (!is_array($list)) {
        return [];
    }
    $out = [];
    foreach ($list as $good) {
        if (is_array($good)) {
            $out[] = $good;
        }
    }

    return $out;
}

/**
 * Goods for the active category chip. Kind slugs match too.
 *
 * @return list<array<string, mixed>>
 */
function product_catalog_bazaar_goods(int $limit = 24): array
{
    $goods = product_catalog_bazaar_collect_goods($limit);
    $active = product_catalog_bazaar_active_category();
    if ($active === '') {
        return $goods;
    }
    $matched = [];
    foreach ($goods as $good) {
        $category = product_catalog_bazaar_sanitize_slug((string) ($good['category'] ?? ''));
        $kind = product_catalog_bazaar_sanitize_slug((string) ($good['kind'] ?? ''));
        if ($category === $active || $kind === $active) {
            $matched[] = $good;
        }
    }

    return $matched;
}

/**
 * Category chips. Filter `product_catalog_bazaar_categories`.
 *
 * @return list<array{slug: string, name: string, url: string}>
 */
function product_catalog_bazaar_categories(): array
{
    $chips = [];
    $seen = [];
    $goods = product_catalog_bazaar_collect_goods(48);
    foreach ($goods as $good) {
        $slug = product_catalog_bazaar_sanitize_slug((string) ($good['category'] ?? ''));
        $name = trim((string) ($good['category_label'] ?? ''));
        if ($slug === '' || isset($seen[$slug])) {
            continue;
        }
        $seen[$slug] = true;
        $chips[] = [
            'slug' => $slug,
            'name' => $name !== '' ? $name : ucwords(str_replace('-', ' ', $slug)),
            'url' => product_catalog_bazaar_category_url($slug),
        ];
    }
    if ($chips === []) {
        foreach ($goods as $good) {
            $slug = product_catalog_bazaar_sanitize_slug((string) ($good['kind'] ?? ''));
            $name = trim((string) ($good['kind_label'] ?? ''));
            if ($slug === '' || isset($seen[$slug])) {
                continue;
            }
            $seen[$slug] = true;
            $chips[] = [
                'slug' => $slug,
                'name' => $name !== '' ? $name : product_catalog_bazaar_kind_label($slug),
                'url' => product_catalog_bazaar_category_url($slug),
            ];
        }
    }
    $data = product_catalog_bazaar_filter_map('product_catalog_bazaar_categories', ['categories' => $chips]);
    $list = $data['categories'] ?? [];
    if (!is_array($list)) {
        return [];
    }
    $out = [];
    foreach ($list as $chip) {
        if (!is_array($chip)) {
            continue;
        }
        $slug = product_catalog_bazaar_sanitize_slug((string) ($chip['slug'] ?? ''));
        $name = trim((string) ($chip['name'] ?? ''));
        if ($name === '') {
            continue;
        }
        $url = trim((string) ($chip['url'] ?? ''));
        if ($url === '') {
            $url = $slug === ''
                ? product_catalog_bazaar_home_url('/')
                : product_catalog_bazaar_category_url($slug);
        }
        $out[] = [
            'slug' => $slug,
            'name' => $name,
            'url' => $url,
        ];
    }

    return $out;
}

function product_catalog_bazaar_the_filters(): void
{
    $active = product_catalog_bazaar_active_category();
    $home = product_catalog_bazaar_home_url('/');
    echo '<nav class="bazaar-filters" id="bazaar-filters" aria-label="Categories">';
    $allClass = 'bazaar-filters__chip' . ($active === '' ? ' is-active' : '');
    echo '<a class="' . product_catalog_bazaar_esc_attr($allClass) . '" href="'
        . product_catalog_bazaar_esc_url($home) . '"'
        . ($active === '' ? ' aria-current="true"' : '') . '>All</a>';
    foreach (product_catalog_bazaar_categories() as $chip) {
        $slug = (string) ($chip['slug'] ?? '');
        $on = $slug !== '' && $slug === $active;
        $class = 'bazaar-filters__chip' . ($on ? ' is-active' : '');
        echo '<a class="' . product_catalog_bazaar_esc_attr($class) . '" href="'
            . product_catalog_bazaar_esc_url((string) ($chip['url'] ?? '')) . '"'
            . ($on ? ' aria-current="true"' : '') . '>'
            . product_catalog_bazaar_esc((string) ($chip['name'] ?? '')) . '</a>';
    }
    echo '</nav>';
}

/**
 * @param list<array<string, mixed>> $goods
 */
function product_catalog_bazaar_the_product_cards(array $goods): void
{
    if ($goods === []) {
        return;
    }
    echo '<div class="bazaar-grid" id="bazaar-grid">';
    foreach ($goods as $good) {
        if (!is_array($good)) {
            continue;
        }
        $title = trim((string) ($good['title'] ?? ''));
        $url = trim((string) ($good['url'] ?? ''));
        $excerpt = trim((string) ($good['excerpt'] ?? ''));
        $price = trim((string) ($good['price'] ?? ''));
        $kind = trim((string) ($good['kind_label'] ?? ''));
        $image = trim((string) ($good['image'] ?? ''));
        $id = (int) ($good['id'] ?? 0);
        echo '<article class="bazaar-product"' . ($id > 0 ? ' id="good-' . $id . '"' : '') . '>';
        $mediaUrl = $url !== '' ? $url : '#';
        echo '<a class="bazaar-product__media" href="' . product_catalog_bazaar_esc_url($mediaUrl) . '">';
        if ($image !== '') {
            echo '<img src="' . product_catalog_bazaar_esc_url($image) . '" alt="">';
        } else {
            $mark = $title !== '' ? mb_substr($title, 0, 1) : 'B';
            echo '<span class="bazaar-product__placeholder" aria-hidden="true">'
                . product_catalog_bazaar_esc($mark) . '</span>';
        }
        echo '</a><div class="bazaar-product__body">';
        if ($kind !== '') {
            echo '<p class="bazaar-kicker">' . product_catalog_bazaar_esc($kind) . '</p>';
        }
        echo '<h3 class="bazaar-product__title">';
        if ($url !== '') {
            echo '<a href="' . product_catalog_bazaar_esc_url($url) . '">'
                . product_catalog_bazaar_esc($title) . '</a>';
        } else {
            echo product_catalog_bazaar_esc($title);
        }
        echo '</h3>';
        if ($excerpt !== '') {
            echo '<p class="bazaar-product__excerpt">' . product_catalog_bazaar_esc($excerpt) . '</p>';
        }
        if ($price !== '') {
            echo '<p class="bazaar-product__price">' . product_catalog_bazaar_esc($price) . '</p>';
        }
        echo '</div></article>';
    }
    echo '</div>';
}

/**
 * Category filters and the product grid. Id bazaar-grid.
 */
function product_catalog_bazaar_the_stall(): void
{
    product_catalog_bazaar_the_filters();
    $goods = product_catalog_bazaar_goods();
    echo '<section class="bazaar-stall" id="bazaar-stall" aria-labelledby="bazaar-stall-title">';
    echo '<h2 id="bazaar-stall-title" class="screen-reader-text">Goods</h2>';
    if ($goods === []) {
        echo '<p class="bazaar-empty" id="bazaar-grid">Goods will be listed here.</p>';
        echo '</section>';

        return;
    }
    product_catalog_bazaar_the_product_cards($goods);
    echo '</section>';
}

/**
 * @return array<string, mixed>
 */
function product_catalog_bazaar_item_from_post(AP_Post $post): array
{
    return product_catalog_bazaar_good_from_post($post);
}

/**
 * @return array{kicker: string, title: string}
 */
function product_catalog_bazaar_archive_heading(): array
{
    $q = isset($GLOBALS['ap_query']) && $GLOBALS['ap_query'] instanceof AP_Query
        ? $GLOBALS['ap_query']
        : null;
    if (!$q instanceof AP_Query) {
        return ['kicker' => 'Archive', 'title' => 'Goods'];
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

        return ['kicker' => 'Member', 'title' => $author !== '' ? $author : 'Member'];
    }
    if ($q->is_search) {
        $term = trim((string) $q->get('s', ''));

        return ['kicker' => 'Search', 'title' => $term !== '' ? $term : 'Search'];
    }

    return ['kicker' => 'Archive', 'title' => 'Goods'];
}

function product_catalog_bazaar_the_results_pager(?AP_Query $query = null): void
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
    $home = product_catalog_bazaar_home_url('/');
    echo '<nav class="bazaar-pager" id="bazaar-results-pager" aria-label="Results pagination">';
    if ($current > 1) {
        $prev = $current - 1;
        $url = $prev <= 1 ? $home : rtrim($home, '/') . '/page/' . $prev . '/';
        echo '<a class="bazaar-pager__prev" rel="prev" href="' . product_catalog_bazaar_esc_url($url) . '">';
        echo '<span class="bazaar-pager__label">Previous</span>';
        echo '<span class="bazaar-pager__title">Page ' . $prev . '</span>';
        echo '</a>';
    }
    if ($current < $total) {
        $next = $current + 1;
        $url = rtrim($home, '/') . '/page/' . $next . '/';
        echo '<a class="bazaar-pager__next" rel="next" href="' . product_catalog_bazaar_esc_url($url) . '">';
        echo '<span class="bazaar-pager__label">Next</span>';
        echo '<span class="bazaar-pager__title">Page ' . $next . '</span>';
        echo '</a>';
    }
    echo '</nav>';
}

function product_catalog_bazaar_read_option(string $name, string $default = '', ?AP_DB $db = null): string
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

function product_catalog_bazaar_write_option(string $name, string $value, ?AP_DB $db = null): bool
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
function product_catalog_bazaar_admin_path_url(string $file, array $query = [], ?AP_DB $db = null): string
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
        $site = product_catalog_bazaar_read_option('siteurl', '', $db);
        if ($site === '') {
            $site = product_catalog_bazaar_read_option('home', '', $db);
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

function product_catalog_bazaar_is_user_logged_in(?AP_DB $db = null): bool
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

function product_catalog_bazaar_users_can_register(?AP_DB $db = null): bool
{
    if (function_exists('ap_users_can_register')) {
        try {
            return ap_users_can_register($db);
        } catch (Throwable) {
            // fall through
        }
    }
    $raw = product_catalog_bazaar_read_option('users_can_register', '0', $db);

    return $raw === '1' || $raw === 'true' || $raw === 'yes' || $raw === 'on';
}

/**
 * @return array{login_url: string, register_url: string, can_register: bool}|null
 */
function product_catalog_bazaar_get_guest_auth_links(?AP_DB $db = null): ?array
{
    if (product_catalog_bazaar_is_user_logged_in($db)) {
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
        $loginUrl = product_catalog_bazaar_admin_path_url('login.php', [], $db);
    }

    $canRegister = product_catalog_bazaar_users_can_register($db);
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
            $registerUrl = product_catalog_bazaar_admin_path_url('login.php', ['action' => 'register'], $db);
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
function product_catalog_bazaar_get_account_indicator(?AP_DB $db = null): ?array
{
    if (!product_catalog_bazaar_is_user_logged_in($db) || !function_exists('ap_get_current_user')) {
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

    $logoutBase = product_catalog_bazaar_admin_path_url('login.php', ['action' => 'logout'], $db);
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
        'profile_url' => product_catalog_bazaar_admin_path_url('profile.php', [], $db),
        'logout_url' => $logoutUrl,
    ];
}

function product_catalog_bazaar_the_account_indicator(?AP_DB $db = null): void
{
    $info = product_catalog_bazaar_get_account_indicator($db);
    if ($info !== null) {
        echo '<div class="bazaar-account bazaar-account--user" role="navigation" aria-label="Account">';
        if ($info['profile_url'] !== '') {
            echo '<a class="bazaar-account__name" href="'
                . product_catalog_bazaar_esc_url($info['profile_url']) . '">'
                . product_catalog_bazaar_esc($info['display_name']) . '</a>';
        } else {
            echo product_catalog_bazaar_esc($info['display_name']);
        }
        if ($info['logout_url'] !== '') {
            echo '<a class="bazaar-account__logout" href="'
                . product_catalog_bazaar_esc_url($info['logout_url']) . '">Log out</a>';
        }
        echo '</div>';

        return;
    }

    $guest = product_catalog_bazaar_get_guest_auth_links($db);
    if ($guest === null) {
        return;
    }

    echo '<div class="bazaar-account bazaar-account--guest" role="navigation" aria-label="Account">';
    if ($guest['login_url'] !== '') {
        echo '<a class="bazaar-account__login" href="'
            . product_catalog_bazaar_esc_url($guest['login_url']) . '">Log in</a>';
    }
    if ($guest['can_register'] && $guest['register_url'] !== '') {
        echo '<a class="bazaar-account__register bazaar-button" href="'
            . product_catalog_bazaar_esc_url($guest['register_url']) . '">Join</a>';
    }
    echo '</div>';
}

/**
 * @param array<string, mixed> $data
 *
 * @return array<string, mixed>
 */
function product_catalog_bazaar_filter_map(string $hook, array $data): array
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
 * @return list<array<string, mixed>>
 */
function product_catalog_bazaar_get_forum_index_data(): array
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
        $filtered = ap_apply_filters('product_catalog_bazaar_forum_index_data', $data);
        if (is_array($filtered)) {
            $data = $filtered;
        }
    }

    return array_values($data);
}

/**
 * @return list<array<string, mixed>>
 */
function product_catalog_bazaar_get_forum_topics_data(int $forumId = 0): array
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
        $filtered = ap_apply_filters('product_catalog_bazaar_forum_topics_data', $data, $forumId);
        if (is_array($filtered)) {
            $data = $filtered;
        }
    }

    return array_values($data);
}

/**
 * @return list<array<string, mixed>>
 */
function product_catalog_bazaar_get_topic_posts_data(int $topicId = 0): array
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
        $filtered = ap_apply_filters('product_catalog_bazaar_topic_posts_data', $data, $topicId);
        if (is_array($filtered)) {
            $data = $filtered;
        }
    }

    return array_values($data);
}

/**
 * @return array{type: string, message: string}|null
 */
function product_catalog_bazaar_get_forum_notice(): ?array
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
function product_catalog_bazaar_get_forum_search_data(): array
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

function product_catalog_bazaar_forum_search_url(string $query = ''): string
{
    if (function_exists('ap_forum_search_url')) {
        return ap_forum_search_url($query);
    }
    if (class_exists('AP_Forum', false)) {
        return AP_Forum::searchUrl($query);
    }

    return product_catalog_bazaar_home_url('/forums/search/');
}
