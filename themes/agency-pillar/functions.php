<?php

/**
 * Agency: Pillar — multipurpose business theme.
 *
 * Clean header, homepage hero, services, testimonials, and a contact call
 * to action. Light and dark follow the device, with a header toggle for
 * system, light, or dark. Blog, pages, and forums share one shell.
 *
 * @package Agency_Pillar
 */

declare(strict_types=1);

/** Option storing the site default appearance: system, light, or dark. */
const AGENCY_PILLAR_COLOR_MODE_OPTION = 'agency_pillar_color_mode';

/** Site default when the option is missing or invalid. */
const AGENCY_PILLAR_DEFAULT_COLOR_MODE = 'system';

/** localStorage key shared with js/theme.js. */
const AGENCY_PILLAR_THEME_STORAGE_KEY = 'agency-pillar-color-mode';

/** Stylesheet version (fallback when style.css header is unavailable). */
const AGENCY_PILLAR_THEME_VERSION = '1.0.0';

/**
 * Register nav locations and widget areas (idempotent).
 */
function agency_pillar_register_theme_chrome(): void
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
        ap_register_sidebar('sidebar-1', [
            'name' => 'Primary Sidebar',
            'description' => 'Widgets beside posts and pages. Hidden on the business landing layout.',
            'before_widget' => '<section id="%1$s" class="widget %2$s">',
            'after_widget' => '</section>',
            'before_title' => '<h2 class="widget-title">',
            'after_title' => '</h2>',
        ]);
        ap_register_sidebar('footer-1', [
            'name' => 'Footer',
            'description' => 'Widgets in the site footer.',
            'before_widget' => '<section id="%1$s" class="widget widget--footer %2$s">',
            'after_widget' => '</section>',
            'before_title' => '<h2 class="widget-title">',
            'after_title' => '</h2>',
        ]);
    } elseif (class_exists('AP_Widgets', false)) {
        AP_Widgets::registerSidebar('sidebar-1', [
            'name' => 'Primary Sidebar',
            'description' => 'Widgets beside posts and pages. Hidden on the business landing layout.',
        ]);
        AP_Widgets::registerSidebar('footer-1', [
            'name' => 'Footer',
            'description' => 'Widgets in the site footer.',
        ]);
    }
}

/**
 * Register theme hooks (safe to call again after ap_reset_hooks).
 */
function agency_pillar_register_theme_hooks(): void
{
    agency_pillar_register_theme_chrome();

    if (!function_exists('ap_add_action')) {
        return;
    }
    ap_add_action('ap_enqueue_scripts', 'agency_pillar_enqueue_assets');
    if (function_exists('ap_add_filter')) {
        ap_add_filter('ap_template_hierarchy', 'agency_pillar_forum_template_hierarchy', 10, 2);
        ap_add_filter('ap_body_class', 'agency_pillar_filter_body_class', 10, 2);
    }
}

agency_pillar_register_theme_hooks();
if (function_exists('ap_add_action')) {
    ap_add_action('ap_after_setup_theme', 'agency_pillar_register_theme_hooks');
}

/**
 * Enqueue the theme stylesheet and the appearance / navigation script.
 */
function agency_pillar_enqueue_assets(): void
{
    if (!function_exists('ap_enqueue_style')) {
        return;
    }

    $ver = AGENCY_PILLAR_THEME_VERSION;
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
        ap_enqueue_style('agency-pillar-parent', $templateUri . '/style.css', [], $ver);
        if ($styleCss !== '') {
            ap_enqueue_style('agency-pillar-style', $styleCss, ['agency-pillar-parent'], $ver);
        }
    } elseif ($styleCss !== '') {
        ap_enqueue_style('agency-pillar-style', $styleCss, [], $ver);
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
        ap_enqueue_script('agency-pillar-theme', $js, [], $ver, true);
    }
}

/**
 * @return list<string>
 */
function agency_pillar_color_modes(): array
{
    return ['system', 'light', 'dark'];
}

/**
 * Normalize a mode slug. Unknown values become the default (system).
 */
function agency_pillar_sanitize_color_mode(string $mode): string
{
    $mode = strtolower(trim($mode));
    $mode = preg_replace('/[^a-z]/', '', $mode) ?? '';
    if (in_array($mode, agency_pillar_color_modes(), true)) {
        return $mode;
    }

    return AGENCY_PILLAR_DEFAULT_COLOR_MODE;
}

/**
 * Site default appearance (system, light, or dark). Does not read the device.
 */
function agency_pillar_get_color_mode(?AP_DB $db = null): string
{
    $raw = agency_pillar_read_option(
        AGENCY_PILLAR_COLOR_MODE_OPTION,
        AGENCY_PILLAR_DEFAULT_COLOR_MODE,
        $db
    );

    return agency_pillar_sanitize_color_mode($raw);
}

/**
 * Persist the site default. Returns false for unknown modes.
 */
function agency_pillar_set_color_mode(string $mode, ?AP_DB $db = null): bool
{
    $clean = strtolower(trim($mode));
    $clean = preg_replace('/[^a-z]/', '', $clean) ?? '';
    if (!in_array($clean, agency_pillar_color_modes(), true)) {
        return false;
    }

    return agency_pillar_write_option(AGENCY_PILLAR_COLOR_MODE_OPTION, $clean, $db);
}

/**
 * Inline script: apply stored or system appearance before first paint.
 */
function agency_pillar_color_mode_boot_script(): string
{
    $key = AGENCY_PILLAR_THEME_STORAGE_KEY;
    $server = agency_pillar_get_color_mode();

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
function agency_pillar_the_color_mode_toggle(): void
{
    $mode = agency_pillar_get_color_mode();
    $label = $mode === 'system' ? 'Auto' : ucfirst($mode);

    echo '<div class="pillar-theme-toggle" data-pillar-theme-toggle>';
    echo '<button type="button" class="pillar-theme-toggle__btn" data-pillar-theme-cycle'
        . ' data-mode="' . agency_pillar_esc_attr($mode) . '"'
        . ' aria-label="' . agency_pillar_esc_attr('Color mode: ' . $label . '. Activate to change.') . '"'
        . ' title="' . agency_pillar_esc_attr('Appearance: ' . $label) . '">';
    echo '<span class="pillar-theme-toggle__icon pillar-theme-toggle__icon--system" aria-hidden="true">'
        . '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">'
        . '<rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/>'
        . '</svg></span>';
    echo '<span class="pillar-theme-toggle__icon pillar-theme-toggle__icon--light" aria-hidden="true">'
        . '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round">'
        . '<circle cx="12" cy="12" r="4"/>'
        . '<path d="M12 3v2M12 19v2M4.2 4.2l1.4 1.4M18.4 18.4l1.4 1.4M3 12h2M19 12h2M4.2 19.8l1.4-1.4M18.4 5.6l1.4-1.4"/>'
        . '</svg></span>';
    echo '<span class="pillar-theme-toggle__icon pillar-theme-toggle__icon--dark" aria-hidden="true">'
        . '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">'
        . '<path d="M21 14.5A8.5 8.5 0 1 1 9.5 3 7 7 0 0 0 21 14.5z"/>'
        . '</svg></span>';
    echo '<span class="pillar-theme-toggle__text" data-pillar-theme-label>'
        . agency_pillar_esc($label) . '</span>';
    echo '</button></div>';
}

/**
 * Three-bar mark used beside the site name.
 */
function agency_pillar_the_mark(): void
{
    echo '<span class="pillar-mark" aria-hidden="true">'
        . '<span class="pillar-mark__bar pillar-mark__bar--short"></span>'
        . '<span class="pillar-mark__bar pillar-mark__bar--tall"></span>'
        . '<span class="pillar-mark__bar pillar-mark__bar--mid"></span>'
        . '</span>';
}

/**
 * Space-separated theme body classes.
 */
function agency_pillar_body_class(?AP_DB $db = null): string
{
    $mode = agency_pillar_get_color_mode($db);
    $classes = [
        'agency-pillar-theme',
        'agency-pillar-mode-' . $mode,
    ];
    if ($mode === 'dark') {
        $classes[] = 'agency-pillar-scheme-night';
    } elseif ($mode === 'light') {
        $classes[] = 'agency-pillar-scheme-day';
    }

    if (agency_pillar_is_landing_view()) {
        $classes[] = 'pillar-layout-landing';
    }

    $forumView = agency_pillar_get_forum_view();
    if ($forumView !== '') {
        $classes[] = 'agency-pillar-forum';
        $classes[] = 'agency-pillar-forum--' . $forumView;
        $classes[] = 'layout-wide';
    }

    return implode(' ', $classes);
}

/**
 * Append landing and forum classes (idempotent).
 *
 * @param list<string>  $classes
 * @param AP_Query|null $query
 *
 * @return list<string>
 */
function agency_pillar_filter_body_class(array $classes, $query = null): array
{
    $add = ['agency-pillar-theme'];
    $mode = agency_pillar_get_color_mode();
    $add[] = 'agency-pillar-mode-' . $mode;
    if ($mode === 'dark') {
        $add[] = 'agency-pillar-scheme-night';
    } elseif ($mode === 'light') {
        $add[] = 'agency-pillar-scheme-day';
    }
    if (agency_pillar_is_landing_view($query instanceof AP_Query ? $query : null)) {
        $add[] = 'pillar-layout-landing';
    }
    $forumView = agency_pillar_get_forum_view($query instanceof AP_Query ? $query : null);
    if ($forumView !== '') {
        $add[] = 'agency-pillar-forum';
        $add[] = 'agency-pillar-forum--' . $forumView;
        $add[] = 'layout-wide';
    }

    $seen = array_fill_keys($classes, true);
    foreach ($add as $class) {
        if (!isset($seen[$class])) {
            $classes[] = $class;
            $seen[$class] = true;
        }
    }

    return $classes;
}

/**
 * Front page, or a page using the Business landing template.
 */
function agency_pillar_is_landing_view(?AP_Query $query = null): bool
{
    $q = $query;
    if (!$q instanceof AP_Query && isset($GLOBALS['ap_query']) && $GLOBALS['ap_query'] instanceof AP_Query) {
        $q = $GLOBALS['ap_query'];
    }
    if (!$q instanceof AP_Query) {
        return false;
    }
    if (!empty($q->is_front_page)) {
        return true;
    }
    if (empty($q->is_page) || !$q->post instanceof AP_Post || !function_exists('ap_get_page_template')) {
        return false;
    }

    return ap_get_page_template((int) $q->post->ID) === 'templates/landing.php';
}

/**
 * Active forum view: index, forum, topic, search, or empty.
 */
function agency_pillar_get_forum_view(?AP_Query $query = null): string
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
function agency_pillar_forum_template_hierarchy(array $templates, $query = null): array
{
    $view = agency_pillar_get_forum_view($query instanceof AP_Query ? $query : null);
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

function agency_pillar_esc(string $text): string
{
    return function_exists('ap_esc_html')
        ? ap_esc_html($text)
        : htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function agency_pillar_esc_attr(string $text): string
{
    return function_exists('ap_esc_attr')
        ? ap_esc_attr($text)
        : htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function agency_pillar_esc_url(string $url): string
{
    return function_exists('ap_esc_url')
        ? ap_esc_url($url)
        : htmlspecialchars($url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function agency_pillar_home_url(string $path = '/'): string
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

function agency_pillar_site_name(?AP_DB $db = null): string
{
    $name = agency_pillar_read_option('blogname', '', $db);

    return $name !== '' ? $name : 'Agency: Pillar';
}

function agency_pillar_site_description(?AP_DB $db = null): string
{
    return agency_pillar_read_option('blogdescription', '', $db);
}

function agency_pillar_the_title(): void
{
    if (function_exists('ap_the_title')) {
        ap_the_title();

        return;
    }
    global $ap_post;
    $title = $ap_post instanceof AP_Post ? (string) $ap_post->post_title : '';
    echo agency_pillar_esc($title);
}


/**
 * Excerpt for cards and the journal list (AP-133).
 *
 * Password-protected posts stay empty even after the visitor unlocks
 * the post in this request, matching the other official themes.
 */
function agency_pillar_card_excerpt(AP_Post|int|null $post = null): string
{
    $obj = $post instanceof AP_Post ? $post : ($GLOBALS['ap_post'] ?? null);
    if (!$obj instanceof AP_Post && function_exists('ap_resolve_template_post')) {
        $resolved = ap_resolve_template_post($post);
        $obj = $resolved instanceof AP_Post ? $resolved : $obj;
    }
    if ($obj instanceof AP_Post && $obj->isPasswordProtected()) {
        return '';
    }
    if (!function_exists('ap_get_the_excerpt')) {
        return '';
    }

    return ap_get_the_excerpt($post);
}

function agency_pillar_the_content(): void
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
    echo nl2br(agency_pillar_esc($content), false);
}

function agency_pillar_the_permalink(): string
{
    if (function_exists('ap_get_the_permalink')) {
        return ap_get_the_permalink();
    }
    global $ap_post;
    if (!$ap_post instanceof AP_Post) {
        return '';
    }
    if (function_exists('ap_get_permalink') && class_exists('AP_Rewrite', false)) {
        return ap_get_permalink($ap_post);
    }

    return '?p=' . (int) $ap_post->ID;
}

function agency_pillar_the_date(): string
{
    if (function_exists('ap_get_the_date')) {
        return ap_get_the_date();
    }
    global $ap_post;
    if (!$ap_post instanceof AP_Post || $ap_post->post_date === '') {
        return '';
    }
    $ts = strtotime((string) $ap_post->post_date);

    return $ts !== false ? date('Y-m-d', $ts) : (string) $ap_post->post_date;
}

function agency_pillar_get_the_category_list(): string
{
    if (!function_exists('ap_get_the_category_list')) {
        return '';
    }

    return trim(ap_get_the_category_list(', '));
}

function agency_pillar_the_entry_meta(): void
{
    $date = agency_pillar_the_date();
    $author = function_exists('ap_get_the_author') ? ap_get_the_author() : '';
    $categories = agency_pillar_get_the_category_list();
    if ($date === '' && $author === '' && $categories === '') {
        return;
    }

    echo '<p class="ap-entry__meta">';
    if ($author !== '') {
        echo '<span class="ap-meta-author">' . agency_pillar_esc($author) . '</span>';
    }
    if ($date !== '') {
        $cls = $author !== '' ? ' class="ap-meta-sep"' : '';
        echo '<time' . $cls . ' datetime="' . agency_pillar_esc_attr($date) . '">'
            . agency_pillar_esc($date) . '</time>';
    }
    if ($categories !== '') {
        $cls = ($author !== '' || $date !== '') ? ' ap-meta-sep' : '';
        echo '<span class="ap-meta-categories' . $cls . '">'
            . '<span class="screen-reader-text">Posted in </span>'
            . $categories
            . '</span>';
    }
    echo '</p>';
}

function agency_pillar_the_entry_footer(): void
{
    $categories = agency_pillar_get_the_category_list();
    if ($categories === '') {
        return;
    }

    echo '<footer class="ap-entry__footer">';
    echo '<span class="ap-entry__footer-label">Posted in</span> ';
    echo $categories;
    echo '</footer>';
}

function agency_pillar_the_posts_pagination(?AP_Query $query = null): void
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
    $home = agency_pillar_home_url('/');

    echo '<nav class="ap-pagination" aria-label="Posts pagination">';
    if ($current > 1) {
        $prev = $current - 1;
        $url = $prev <= 1 ? $home : rtrim($home, '/') . '/page/' . $prev . '/';
        echo '<a href="' . agency_pillar_esc_url($url) . '" rel="prev">Previous</a>';
    } else {
        echo '<span class="disabled" aria-disabled="true">Previous</span>';
    }

    $start = max(1, $current - 2);
    $end = min($total, $current + 2);
    for ($i = $start; $i <= $end; $i++) {
        if ($i === $current) {
            echo '<span class="current" aria-current="page">' . $i . '</span>';
            continue;
        }
        $url = $i <= 1 ? $home : rtrim($home, '/') . '/page/' . $i . '/';
        echo '<a href="' . agency_pillar_esc_url($url) . '">' . $i . '</a>';
    }

    if ($current < $total) {
        $url = rtrim($home, '/') . '/page/' . ($current + 1) . '/';
        echo '<a href="' . agency_pillar_esc_url($url) . '" rel="next">Next</a>';
    } else {
        echo '<span class="disabled" aria-disabled="true">Next</span>';
    }
    echo '</nav>';
}

function agency_pillar_read_option(string $name, string $default = '', ?AP_DB $db = null): string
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

function agency_pillar_write_option(string $name, string $value, ?AP_DB $db = null): bool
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

function agency_pillar_admin_path_url(string $file, array $query = [], ?AP_DB $db = null): string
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
        $site = agency_pillar_read_option('siteurl', '', $db);
        if ($site === '') {
            $site = agency_pillar_read_option('home', '', $db);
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

function agency_pillar_is_user_logged_in(?AP_DB $db = null): bool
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

function agency_pillar_users_can_register(?AP_DB $db = null): bool
{
    if (function_exists('ap_users_can_register')) {
        try {
            return ap_users_can_register($db);
        } catch (Throwable) {
            // fall through
        }
    }
    $raw = agency_pillar_read_option('users_can_register', '0', $db);

    return $raw === '1' || $raw === 'true' || $raw === 'yes' || $raw === 'on';
}

/**
 * @return array{login_url: string, register_url: string, can_register: bool}|null
 */
function agency_pillar_get_guest_auth_links(?AP_DB $db = null): ?array
{
    if (agency_pillar_is_user_logged_in($db)) {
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
        $loginUrl = agency_pillar_admin_path_url('login.php', [], $db);
    }

    $canRegister = agency_pillar_users_can_register($db);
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
            $registerUrl = agency_pillar_admin_path_url('login.php', ['action' => 'register'], $db);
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
function agency_pillar_get_account_indicator(?AP_DB $db = null): ?array
{
    if (!agency_pillar_is_user_logged_in($db) || !function_exists('ap_get_current_user')) {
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

    $logoutBase = agency_pillar_admin_path_url('login.php', ['action' => 'logout'], $db);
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
        'profile_url' => agency_pillar_admin_path_url('profile.php', [], $db),
        'logout_url' => $logoutUrl,
    ];
}

function agency_pillar_the_account_indicator(?AP_DB $db = null): void
{
    $info = agency_pillar_get_account_indicator($db);
    if ($info !== null) {
        echo '<div class="site-account site-account--user" role="navigation" aria-label="Account">';
        echo '<span class="site-account__welcome">Welcome, ';
        if ($info['profile_url'] !== '') {
            echo '<a class="site-account__name" href="' . agency_pillar_esc_url($info['profile_url']) . '">'
                . agency_pillar_esc($info['display_name']) . '</a>';
        } else {
            echo agency_pillar_esc($info['display_name']);
        }
        echo '</span>';
        if ($info['logout_url'] !== '') {
            echo '<a class="site-account__logout" href="' . agency_pillar_esc_url($info['logout_url']) . '">Log out</a>';
        }
        echo '</div>';

        return;
    }

    $guest = agency_pillar_get_guest_auth_links($db);
    if ($guest === null) {
        return;
    }

    echo '<div class="site-account site-account--guest" role="navigation" aria-label="Account">';
    if ($guest['login_url'] !== '') {
        echo '<a class="site-account__login" href="' . agency_pillar_esc_url($guest['login_url']) . '">Log in</a>';
    }
    if ($guest['can_register'] && $guest['register_url'] !== '') {
        echo '<a class="site-account__register" href="' . agency_pillar_esc_url($guest['register_url']) . '">Register</a>';
    }
    echo '</div>';
}

/**
 * @param array<string, mixed> $data
 *
 * @return array<string, mixed>
 */
function agency_pillar_filter_map(string $hook, array $data): array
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
 * Permalink for a published page slug, or empty.
 */
function agency_pillar_published_page_url(string $slug, ?AP_DB $db = null): string
{
    $slug = strtolower(trim($slug));
    if ($slug === '' || preg_match('/^[a-z0-9\-]+$/', $slug) !== 1) {
        return '';
    }
    try {
        if ($db === null && function_exists('ap_db')) {
            $db = ap_db();
        }
    } catch (Throwable) {
        $db = null;
    }
    if (!$db instanceof AP_DB) {
        return '';
    }
    try {
        $id = $db->getVar(
            'SELECT ' . $db->quoteIdentifier('ID') . ' FROM ' . $db->quoteIdentifier($db->table('posts'))
            . ' WHERE ' . $db->quoteIdentifier('post_name') . ' = ?'
            . ' AND ' . $db->quoteIdentifier('post_type') . ' = ?'
            . ' AND ' . $db->quoteIdentifier('post_status') . ' = ?'
            . ' LIMIT 1',
            [$slug, 'page', 'publish']
        );
    } catch (Throwable) {
        return '';
    }
    $id = (int) $id;
    if ($id < 1 || !function_exists('ap_get_post') || !function_exists('ap_get_permalink')) {
        return '';
    }
    $post = ap_get_post($id, $db);
    if (!$post instanceof AP_Post) {
        return '';
    }
    try {
        return (string) ap_get_permalink($post);
    } catch (Throwable) {
        return '';
    }
}

/**
 * Contact target: a published page named contact, else the admin mailbox.
 */
function agency_pillar_default_contact_url(?AP_DB $db = null): string
{
    $page = agency_pillar_published_page_url('contact', $db);
    if ($page !== '') {
        return $page;
    }
    $email = agency_pillar_read_option('admin_email', '', $db);
    if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return 'mailto:' . $email;
    }

    return '';
}

/**
 * Homepage hero. Filter `agency_pillar_front_hero`.
 *
 * @return array<string, mixed>
 */
function agency_pillar_front_hero(): array
{
    $data = [
        'kicker' => 'For shops, crews, and product teams',
        'title' => 'A clear homepage for work people trust.',
        'lead' => 'Show what you do, who you help, and how to begin. Made for local businesses, contractors, mechanics, consultants, and software companies that want a calm, professional site.',
        'primary_label' => 'Start a conversation',
        'primary_url' => '#pillar-contact',
        'secondary_label' => 'See services',
        'secondary_url' => '#pillar-services',
        'points' => [
            [
                'title' => 'Local businesses',
                'body' => 'Shops, clinics, and storefronts with one obvious way to visit, call, or write.',
            ],
            [
                'title' => 'Contractors and mechanics',
                'body' => 'Trades and repair shops that need services, proof, and a request line.',
            ],
            [
                'title' => 'Consultants and SaaS',
                'body' => 'A landing page with a promise, a grid of offers, and a single next step.',
            ],
        ],
    ];

    return agency_pillar_filter_map('agency_pillar_front_hero', $data);
}

/**
 * Service cards. Filter `agency_pillar_front_services` replaces the list.
 *
 * @return list<array<string, string>>
 */
function agency_pillar_front_services(): array
{
    $data = [
        [
            'icon' => 'store',
            'title' => 'Local presence',
            'body' => 'A homepage that tells neighbors who you are, where you are, and what to do next.',
        ],
        [
            'icon' => 'crew',
            'title' => 'Field work',
            'body' => 'Contractors and crews can list the jobs they take and the area they cover.',
        ],
        [
            'icon' => 'bay',
            'title' => 'Service bays',
            'body' => 'Mechanics and repair shops can show the work, the hours, and how to book.',
        ],
        [
            'icon' => 'advice',
            'title' => 'Advisory',
            'body' => 'Consultants can explain the engagement without burying the way to start one.',
        ],
        [
            'icon' => 'launch',
            'title' => 'Product launches',
            'body' => 'A SaaS or product page with a headline, proof, and one primary action.',
        ],
        [
            'icon' => 'care',
            'title' => 'Ongoing care',
            'body' => 'Room for notes, updates, and a journal once the first page is doing its job.',
        ],
    ];
    $filtered = agency_pillar_filter_map('agency_pillar_front_services', $data);

    $out = [];
    foreach ($filtered as $row) {
        if (!is_array($row)) {
            continue;
        }
        $title = trim((string) ($row['title'] ?? ''));
        if ($title === '') {
            continue;
        }
        $out[] = [
            'icon' => (string) ($row['icon'] ?? 'store'),
            'title' => $title,
            'body' => (string) ($row['body'] ?? ''),
        ];
    }

    return $out;
}

/**
 * Sample client voices. Filter `agency_pillar_front_testimonials` replaces the list.
 *
 * @return list<array<string, string>>
 */
function agency_pillar_front_testimonials(): array
{
    $data = [
        [
            'quote' => 'We needed a site that explained the work without the hard sell. People call now because they already understand the job.',
            'name' => 'Elena Vasquez',
            'role' => 'Owner, Harbor and Pine Mechanical',
        ],
        [
            'quote' => 'Clients arrive knowing the engagement, the timeline, and how to reach us. The homepage does the introduction.',
            'name' => 'Marcus Adeyemi',
            'role' => 'Principal, Adeyemi Advisory',
        ],
        [
            'quote' => 'The launch page is quiet and specific. Visitors see the product, the proof, and one button. That was the brief.',
            'name' => 'Priya Shah',
            'role' => 'Founder, Northline',
        ],
    ];
    $filtered = agency_pillar_filter_map('agency_pillar_front_testimonials', $data);
    $out = [];
    foreach ($filtered as $row) {
        if (!is_array($row)) {
            continue;
        }
        $quote = trim((string) ($row['quote'] ?? ''));
        $name = trim((string) ($row['name'] ?? ''));
        if ($quote === '' || $name === '') {
            continue;
        }
        $out[] = [
            'quote' => $quote,
            'name' => $name,
            'role' => (string) ($row['role'] ?? ''),
        ];
    }

    return $out;
}

/**
 * Closing contact band. Filter `agency_pillar_front_contact`.
 *
 * @return array<string, string>
 */
function agency_pillar_front_contact(): array
{
    $data = agency_pillar_filter_map('agency_pillar_front_contact', [
        'kicker' => 'Contact',
        'title' => 'Tell us what needs doing.',
        'lead' => 'Share the job, the timing, and the best way to reply. A short note is enough.',
        'button_label' => 'Contact the team',
        'button_url' => '',
    ]);
    $url = trim((string) ($data['button_url'] ?? ''));
    if ($url === '') {
        $url = agency_pillar_default_contact_url();
    }

    return [
        'kicker' => (string) ($data['kicker'] ?? 'Contact'),
        'title' => (string) ($data['title'] ?? 'Tell us what needs doing.'),
        'lead' => (string) ($data['lead'] ?? ''),
        'button_label' => (string) ($data['button_label'] ?? 'Contact the team'),
        'button_url' => $url,
    ];
}

/**
 * Recent published posts for the homepage journal.
 *
 * @return list<AP_Post>
 */
function agency_pillar_recent_posts(int $limit = 3): array
{
    if ($limit < 1 || !function_exists('ap_get_posts')) {
        return [];
    }
    try {
        $posts = ap_get_posts([
            'post_type' => 'post',
            'post_status' => 'publish',
            'limit' => $limit,
            'orderby' => 'post_date',
            'order' => 'DESC',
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
 * URL of the posts page when a static page is the front, else empty.
 */
function agency_pillar_posts_page_url(): string
{
    if (agency_pillar_read_option('show_on_front', 'posts') !== 'page') {
        return '';
    }
    $id = (int) agency_pillar_read_option('page_for_posts', '0');
    if ($id < 1 || !function_exists('ap_get_post') || !function_exists('ap_get_permalink')) {
        return '';
    }
    $post = ap_get_post($id);
    if (!$post instanceof AP_Post) {
        return '';
    }
    try {
        return (string) ap_get_permalink($post);
    } catch (Throwable) {
        return '';
    }
}

/**
 * Decorative inline icon. Unknown names fall back to a simple square.
 */
function agency_pillar_icon(string $name): string
{
    $common = 'viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"';
    $paths = [
        'store' => '<path d="M4 10 6 4h12l2 6"/><path d="M4 10h16v9H4z"/><path d="M9 19v-5h6v5"/>',
        'crew' => '<path d="M4 20v-6l8-9 8 9v6"/><path d="M10 20v-5h4v5"/>',
        'bay' => '<circle cx="7" cy="17" r="2"/><circle cx="17" cy="17" r="2"/><path d="M5 17h-.5A1.5 1.5 0 0 1 3 15.5V12l2-5h9l3 4h4v4.5a1.5 1.5 0 0 1-1.5 1.5H19"/><path d="M14 11h3.2L19 14"/>',
        'advice' => '<path d="M12 20h6"/><path d="M8 20h.01"/><path d="M12 4a6 6 0 0 0-4 10.5V17h8v-2.5A6 6 0 0 0 12 4z"/>',
        'launch' => '<path d="M5 19c4-1 7-4 9-8l4-5-5 4c-4 2-7 5-8 9z"/><path d="M14 10l-4 4"/>',
        'care' => '<path d="M12 21s-7-4.4-7-10a4 4 0 0 1 7-2 4 4 0 0 1 7 2c0 5.6-7 10-7 10z"/>',
    ];
    $inner = $paths[$name] ?? '<rect x="5" y="5" width="14" height="14" rx="2"/>';

    return '<svg ' . $common . '>' . $inner . '</svg>';
}

/**
 * @return list<array{name: string, forums: list<array<string, mixed>>}>
 */
function agency_pillar_get_forum_index_data(): array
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
        $filtered = ap_apply_filters('agency_pillar_forum_index_data', $data);
        if (is_array($filtered)) {
            $data = $filtered;
        }
    }

    return array_values($data);
}

/**
 * @return list<array<string, mixed>>
 */
function agency_pillar_get_forum_topics_data(int $forumId = 0): array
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
        $filtered = ap_apply_filters('agency_pillar_forum_topics_data', $data, $forumId);
        if (is_array($filtered)) {
            $data = $filtered;
        }
    }

    return array_values($data);
}

/**
 * @return list<array<string, mixed>>
 */
function agency_pillar_get_topic_posts_data(int $topicId = 0): array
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
        $filtered = ap_apply_filters('agency_pillar_topic_posts_data', $data, $topicId);
        if (is_array($filtered)) {
            $data = $filtered;
        }
    }

    return array_values($data);
}

/**
 * @return array{type: string, message: string}|null
 */
function agency_pillar_get_forum_notice(): ?array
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
function agency_pillar_get_forum_search_data(): array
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

function agency_pillar_forum_search_url(string $query = ''): string
{
    if (function_exists('ap_forum_search_url')) {
        return ap_forum_search_url($query);
    }
    if (class_exists('AP_Forum', false)) {
        return AP_Forum::searchUrl($query);
    }

    return agency_pillar_home_url('/forums/search/');
}
