<?php

/**
 * News: Broadsheet — editorial magazine theme.
 *
 * Masthead, lead story, category grids, and a sidebar newsletter slot.
 * Light and dark follow the device, with a header toggle for system,
 * light, or dark. Posts, pages, and forums share one shell.
 *
 * @package News_Broadsheet
 */

declare(strict_types=1);

/** Option storing the site default appearance: system, light, or dark. */
const NEWS_BROADSHEET_COLOR_MODE_OPTION = 'news_broadsheet_color_mode';

/** Site default when the option is missing or invalid. */
const NEWS_BROADSHEET_DEFAULT_COLOR_MODE = 'system';

/** localStorage key shared with js/theme.js. */
const NEWS_BROADSHEET_THEME_STORAGE_KEY = 'news-broadsheet-color-mode';

/** Stylesheet version (fallback when style.css header is unavailable). */
const NEWS_BROADSHEET_THEME_VERSION = '1.0.0';

/**
 * Register nav locations and widget areas (idempotent).
 */
function news_broadsheet_register_theme_chrome(): void
{
    if (function_exists('ap_register_nav_menus')) {
        ap_register_nav_menus([
            'primary' => 'Sections',
            'footer' => 'Footer',
        ]);
    } elseif (class_exists('AP_Nav_Menu', false)) {
        AP_Nav_Menu::registerLocations([
            'primary' => 'Sections',
            'footer' => 'Footer',
        ]);
    }

    if (function_exists('ap_register_sidebar')) {
        ap_register_sidebar('sidebar-newsletter', [
            'name' => 'Newsletter',
            'description' => 'Replaces the built-in newsletter card in the sidebar.',
            'before_widget' => '<section id="%1$s" class="widget %2$s">',
            'after_widget' => '</section>',
            'before_title' => '<h2 class="widget-title">',
            'after_title' => '</h2>',
        ]);
        ap_register_sidebar('sidebar-1', [
            'name' => 'Sidebar',
            'description' => 'Widgets under the newsletter slot.',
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
        AP_Widgets::registerSidebar('sidebar-newsletter', [
            'name' => 'Newsletter',
            'description' => 'Replaces the built-in newsletter card in the sidebar.',
        ]);
        AP_Widgets::registerSidebar('sidebar-1', [
            'name' => 'Sidebar',
            'description' => 'Widgets under the newsletter slot.',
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
function news_broadsheet_register_theme_hooks(): void
{
    news_broadsheet_register_theme_chrome();

    if (!function_exists('ap_add_action')) {
        return;
    }
    ap_add_action('ap_enqueue_scripts', 'news_broadsheet_enqueue_assets');
    if (function_exists('ap_add_filter')) {
        ap_add_filter('ap_template_hierarchy', 'news_broadsheet_forum_template_hierarchy', 10, 2);
        ap_add_filter('ap_body_class', 'news_broadsheet_filter_body_class', 10, 2);
    }
}

news_broadsheet_register_theme_hooks();
if (function_exists('ap_add_action')) {
    ap_add_action('ap_after_setup_theme', 'news_broadsheet_register_theme_hooks');
}

/**
 * Enqueue the theme stylesheet and the appearance / navigation script.
 */
function news_broadsheet_enqueue_assets(): void
{
    if (!function_exists('ap_enqueue_style')) {
        return;
    }

    $ver = NEWS_BROADSHEET_THEME_VERSION;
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
        ap_enqueue_style('news-broadsheet-parent', $templateUri . '/style.css', [], $ver);
        if ($styleCss !== '') {
            ap_enqueue_style('news-broadsheet-style', $styleCss, ['news-broadsheet-parent'], $ver);
        }
    } elseif ($styleCss !== '') {
        ap_enqueue_style('news-broadsheet-style', $styleCss, [], $ver);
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
        ap_enqueue_script('news-broadsheet-theme', $js, [], $ver, true);
    }
}

/**
 * @return list<string>
 */
function news_broadsheet_color_modes(): array
{
    return ['system', 'light', 'dark'];
}

/**
 * Normalize a mode slug. Unknown values become the default (system).
 */
function news_broadsheet_sanitize_color_mode(string $mode): string
{
    $mode = strtolower(trim($mode));
    $mode = preg_replace('/[^a-z]/', '', $mode) ?? '';
    if (in_array($mode, news_broadsheet_color_modes(), true)) {
        return $mode;
    }

    return NEWS_BROADSHEET_DEFAULT_COLOR_MODE;
}

/**
 * Site default appearance (system, light, or dark). Does not read the device.
 */
function news_broadsheet_get_color_mode(?AP_DB $db = null): string
{
    $raw = news_broadsheet_read_option(
        NEWS_BROADSHEET_COLOR_MODE_OPTION,
        NEWS_BROADSHEET_DEFAULT_COLOR_MODE,
        $db
    );

    return news_broadsheet_sanitize_color_mode($raw);
}

/**
 * Persist the site default. Returns false for unknown modes.
 */
function news_broadsheet_set_color_mode(string $mode, ?AP_DB $db = null): bool
{
    $clean = strtolower(trim($mode));
    $clean = preg_replace('/[^a-z]/', '', $clean) ?? '';
    if (!in_array($clean, news_broadsheet_color_modes(), true)) {
        return false;
    }

    return news_broadsheet_write_option(NEWS_BROADSHEET_COLOR_MODE_OPTION, $clean, $db);
}

/**
 * Inline script: apply stored or system appearance before first paint.
 */
function news_broadsheet_color_mode_boot_script(): string
{
    $key = NEWS_BROADSHEET_THEME_STORAGE_KEY;
    $server = news_broadsheet_get_color_mode();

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
function news_broadsheet_the_color_mode_toggle(): void
{
    $mode = news_broadsheet_get_color_mode();
    $label = $mode === 'system' ? 'Auto' : ucfirst($mode);

    echo '<div class="sheet-theme-toggle" data-sheet-theme-toggle>';
    echo '<button type="button" class="sheet-theme-toggle__btn" data-sheet-theme-cycle'
        . ' data-mode="' . news_broadsheet_esc_attr($mode) . '"'
        . ' aria-label="' . news_broadsheet_esc_attr('Color mode: ' . $label . '. Activate to change.') . '"'
        . ' title="' . news_broadsheet_esc_attr('Appearance: ' . $label) . '">';
    echo '<span class="sheet-theme-toggle__icon sheet-theme-toggle__icon--system" aria-hidden="true">'
        . '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">'
        . '<rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/>'
        . '</svg></span>';
    echo '<span class="sheet-theme-toggle__icon sheet-theme-toggle__icon--light" aria-hidden="true">'
        . '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round">'
        . '<circle cx="12" cy="12" r="4"/>'
        . '<path d="M12 3v2M12 19v2M4.2 4.2l1.4 1.4M18.4 18.4l1.4 1.4M3 12h2M19 12h2M4.2 19.8l1.4-1.4M18.4 5.6l1.4-1.4"/>'
        . '</svg></span>';
    echo '<span class="sheet-theme-toggle__icon sheet-theme-toggle__icon--dark" aria-hidden="true">'
        . '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">'
        . '<path d="M21 14.5A8.5 8.5 0 1 1 9.5 3 7 7 0 0 0 21 14.5z"/>'
        . '</svg></span>';
    echo '<span class="sheet-theme-toggle__text" data-sheet-theme-label>'
        . news_broadsheet_esc($label) . '</span>';
    echo '</button></div>';
}

/**
 * Space-separated theme body classes.
 */
function news_broadsheet_body_class(?AP_DB $db = null): string
{
    $mode = news_broadsheet_get_color_mode($db);
    $classes = [
        'news-broadsheet-theme',
        'news-broadsheet-mode-' . $mode,
    ];
    if ($mode === 'dark') {
        $classes[] = 'news-broadsheet-scheme-night';
    } elseif ($mode === 'light') {
        $classes[] = 'news-broadsheet-scheme-day';
    }
    if (news_broadsheet_is_full_width()) {
        $classes[] = 'sheet-layout-full';
    }
    $forumView = news_broadsheet_get_forum_view();
    if ($forumView !== '') {
        $classes[] = 'news-broadsheet-forum';
        $classes[] = 'news-broadsheet-forum--' . $forumView;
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
function news_broadsheet_filter_body_class(array $classes, $query = null): array
{
    $add = ['news-broadsheet-theme'];
    $mode = news_broadsheet_get_color_mode();
    $add[] = 'news-broadsheet-mode-' . $mode;
    if ($mode === 'dark') {
        $add[] = 'news-broadsheet-scheme-night';
    } elseif ($mode === 'light') {
        $add[] = 'news-broadsheet-scheme-day';
    }
    if (news_broadsheet_is_full_width($query instanceof AP_Query ? $query : null)) {
        $add[] = 'sheet-layout-full';
    }
    $forumView = news_broadsheet_get_forum_view($query instanceof AP_Query ? $query : null);
    if ($forumView !== '') {
        $add[] = 'news-broadsheet-forum';
        $add[] = 'news-broadsheet-forum--' . $forumView;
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
 * Page using the Full Width template.
 */
function news_broadsheet_is_full_width(?AP_Query $query = null): bool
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
function news_broadsheet_get_forum_view(?AP_Query $query = null): string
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
function news_broadsheet_forum_template_hierarchy(array $templates, $query = null): array
{
    $view = news_broadsheet_get_forum_view($query instanceof AP_Query ? $query : null);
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

function news_broadsheet_esc(string $text): string
{
    return function_exists('ap_esc_html')
        ? ap_esc_html($text)
        : htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function news_broadsheet_esc_attr(string $text): string
{
    return function_exists('ap_esc_attr')
        ? ap_esc_attr($text)
        : htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function news_broadsheet_esc_url(string $url): string
{
    return function_exists('ap_esc_url')
        ? ap_esc_url($url)
        : htmlspecialchars($url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function news_broadsheet_home_url(string $path = '/'): string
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

function news_broadsheet_site_name(?AP_DB $db = null): string
{
    $name = news_broadsheet_read_option('blogname', '', $db);

    return $name !== '' ? $name : 'News: Broadsheet';
}

function news_broadsheet_site_description(?AP_DB $db = null): string
{
    return news_broadsheet_read_option('blogdescription', '', $db);
}

/**
 * Dateline shown in the utility bar. Filter `news_broadsheet_edition_date`.
 */
function news_broadsheet_edition_date(): string
{
    $label = date('l, F j, Y');
    if (function_exists('ap_apply_filters')) {
        $filtered = ap_apply_filters('news_broadsheet_edition_date', $label);
        if (is_string($filtered) && trim($filtered) !== '') {
            return trim($filtered);
        }
    }

    return $label;
}

/**
 * Masthead lines. Filter `news_broadsheet_masthead`.
 *
 * @return array{kicker: string, dek: string}
 */
function news_broadsheet_masthead(): array
{
    $description = news_broadsheet_site_description();
    $data = news_broadsheet_filter_map('news_broadsheet_masthead', [
        'kicker' => 'The edition',
        'dek' => $description !== ''
            ? $description
            : 'A paper for blogs, indie news, hobby publications, and content networks.',
    ]);

    return [
        'kicker' => trim((string) ($data['kicker'] ?? 'The edition')),
        'dek' => trim((string) ($data['dek'] ?? '')),
    ];
}

function news_broadsheet_the_title(): void
{
    if (function_exists('ap_the_title')) {
        ap_the_title();

        return;
    }
    global $ap_post;
    $title = $ap_post instanceof AP_Post ? (string) $ap_post->post_title : '';
    echo news_broadsheet_esc($title);
}

function news_broadsheet_the_content(): void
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
    echo nl2br(news_broadsheet_esc($content), false);
}

function news_broadsheet_the_permalink(): string
{
    if (function_exists('ap_get_the_permalink')) {
        return ap_get_the_permalink();
    }
    global $ap_post;
    if (!$ap_post instanceof AP_Post) {
        return '';
    }

    return news_broadsheet_post_url($ap_post);
}

function news_broadsheet_post_url(AP_Post $post): string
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

function news_broadsheet_post_date(AP_Post $post): string
{
    if (function_exists('ap_get_the_date')) {
        return ap_get_the_date('F j, Y', $post);
    }
    if ($post->post_date === '') {
        return '';
    }
    $ts = strtotime((string) $post->post_date);

    return $ts !== false ? date('F j, Y', $ts) : '';
}

function news_broadsheet_post_datetime(AP_Post $post): string
{
    if ($post->post_date === '') {
        return '';
    }
    $ts = strtotime((string) $post->post_date);

    return $ts !== false ? date('c', $ts) : '';
}

/**
 * Linked category names. Already escaped by core.
 */
function news_broadsheet_kicker_html(AP_Post|int|null $post = null): string
{
    if (!function_exists('ap_get_the_category_list')) {
        return '';
    }

    return trim(ap_get_the_category_list(' · ', $post));
}

function news_broadsheet_thumbnail_html(AP_Post $post): string
{
    if (!class_exists('AP_Post', false) || !function_exists('ap_get_attachment_url')) {
        return '';
    }
    try {
        $raw = AP_Post::getMeta((int) $post->ID, '_thumbnail_id', true);
    } catch (Throwable) {
        return '';
    }
    $id = (int) $raw;
    if ($id < 1) {
        return '';
    }
    try {
        $url = (string) ap_get_attachment_url($id);
        $alt = function_exists('ap_get_attachment_alt') ? (string) ap_get_attachment_alt($id) : '';
    } catch (Throwable) {
        return '';
    }
    if ($url === '') {
        return '';
    }
    if ($alt === '' && function_exists('ap_get_the_title')) {
        $alt = ap_get_the_title($post);
    }

    return '<figure class="sheet-story__media"><img src="'
        . news_broadsheet_esc_url($url)
        . '" alt="' . news_broadsheet_esc_attr($alt) . '"></figure>';
}

/**
 * Story card used on the front page, outside the main loop.
 */

/**
 * Excerpt for story cards (AP-133).
 *
 * Password-protected posts stay empty even after the visitor unlocks
 * the post in this request, matching the other official themes.
 */
function news_broadsheet_card_excerpt(AP_Post|int|null $post = null, int $words = 28): string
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

    return ap_get_the_excerpt($post, $words);
}

function news_broadsheet_the_story_card(AP_Post $post, string $variant = 'card'): void
{
    $variant = in_array($variant, ['lead', 'rail', 'card', 'wire'], true) ? $variant : 'card';
    $title = function_exists('ap_get_the_title') ? ap_get_the_title($post) : (string) $post->post_title;
    $url = news_broadsheet_post_url($post);
    $words = $variant === 'lead' ? 42 : ($variant === 'rail' ? 18 : 26);
    $excerpt = news_broadsheet_card_excerpt($post, $words);
    $author = function_exists('ap_get_the_author') ? ap_get_the_author($post) : '';
    $date = news_broadsheet_post_date($post);
    $datetime = news_broadsheet_post_datetime($post);
    $kicker = news_broadsheet_kicker_html($post);
    $media = $variant === 'wire' ? '' : news_broadsheet_thumbnail_html($post);
    $heading = match ($variant) {
        'lead' => 'h1',
        'rail' => 'h2',
        default => 'h3',
    };

    echo '<article class="sheet-story sheet-story--' . news_broadsheet_esc_attr($variant) . '">';
    if ($kicker !== '') {
        echo '<p class="sheet-kicker">' . $kicker . '</p>';
    }
    if ($media !== '' && $variant === 'lead') {
        echo $media;
    }
    echo '<' . $heading . ' class="sheet-story__title">';
    if ($url !== '') {
        echo '<a href="' . news_broadsheet_esc_url($url) . '">' . news_broadsheet_esc($title) . '</a>';
    } else {
        echo news_broadsheet_esc($title);
    }
    echo '</' . $heading . '>';
    if ($author !== '' || $date !== '') {
        echo '<p class="sheet-story__byline">';
        if ($author !== '') {
            echo '<span class="sheet-story__author">' . news_broadsheet_esc($author) . '</span>';
        }
        if ($date !== '') {
            echo '<time datetime="' . news_broadsheet_esc_attr($datetime) . '">'
                . news_broadsheet_esc($date) . '</time>';
        }
        echo '</p>';
    }
    if ($media !== '' && $variant !== 'lead') {
        echo $media;
    }
    if ($excerpt !== '') {
        echo '<p class="sheet-story__dek">' . news_broadsheet_esc($excerpt) . '</p>';
    }
    if ($url !== '' && $variant !== 'wire') {
        echo '<a class="sheet-story__more" href="' . news_broadsheet_esc_url($url) . '">Read'
            . '<span class="screen-reader-text">: ' . news_broadsheet_esc($title) . '</span></a>';
    }
    echo '</article>';
}

/**
 * @return array{kicker: string, title: string}
 */
function news_broadsheet_archive_heading(): array
{
    $kicker = 'Archive';
    $title = 'Archive';
    $q = isset($GLOBALS['ap_query']) && $GLOBALS['ap_query'] instanceof AP_Query
        ? $GLOBALS['ap_query']
        : null;
    if (!$q instanceof AP_Query) {
        return ['kicker' => $kicker, 'title' => $title];
    }
    if ($q->is_category) {
        $slug = (string) $q->get('category_name', '');
        if (str_contains($slug, '/')) {
            $parts = explode('/', trim($slug, '/'));
            $slug = (string) end($parts);
        }
        $name = $slug !== '' ? ucwords(str_replace('-', ' ', $slug)) : 'Category';
        if ($slug !== '' && function_exists('ap_get_term_by_slug')) {
            try {
                $term = ap_get_term_by_slug($slug, 'category');
                if (is_object($term) && trim((string) ($term->name ?? '')) !== '') {
                    $name = trim((string) $term->name);
                }
            } catch (Throwable) {
                // keep the slug label
            }
        }

        return ['kicker' => 'Section', 'title' => $name];
    }
    if ($q->is_tag) {
        $tag = (string) $q->get('tag', 'Tag');

        return ['kicker' => 'Tag', 'title' => $tag !== '' ? $tag : 'Tag'];
    }
    if ($q->is_author) {
        $author = (string) $q->get('author_name', 'Author');

        return ['kicker' => 'Author', 'title' => $author !== '' ? $author : 'Author'];
    }
    if ($q->is_date) {
        return ['kicker' => 'Archive', 'title' => 'Date archive'];
    }
    if ($q->is_search) {
        $term = trim((string) $q->get('s', ''));

        return ['kicker' => 'Search', 'title' => $term !== '' ? $term : 'Search'];
    }

    return ['kicker' => $kicker, 'title' => $title];
}

function news_broadsheet_the_posts_pagination(?AP_Query $query = null): void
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
    $home = news_broadsheet_home_url('/');

    echo '<nav class="ap-pagination" aria-label="Posts pagination">';
    if ($current > 1) {
        $prev = $current - 1;
        $url = $prev <= 1 ? $home : rtrim($home, '/') . '/page/' . $prev . '/';
        echo '<a href="' . news_broadsheet_esc_url($url) . '" rel="prev">Previous</a>';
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
        echo '<a href="' . news_broadsheet_esc_url($url) . '">' . $i . '</a>';
    }

    if ($current < $total) {
        $url = rtrim($home, '/') . '/page/' . ($current + 1) . '/';
        echo '<a href="' . news_broadsheet_esc_url($url) . '" rel="next">Next</a>';
    } else {
        echo '<span class="disabled" aria-disabled="true">Next</span>';
    }
    echo '</nav>';
}

function news_broadsheet_read_option(string $name, string $default = '', ?AP_DB $db = null): string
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

function news_broadsheet_write_option(string $name, string $value, ?AP_DB $db = null): bool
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
function news_broadsheet_admin_path_url(string $file, array $query = [], ?AP_DB $db = null): string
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
        $site = news_broadsheet_read_option('siteurl', '', $db);
        if ($site === '') {
            $site = news_broadsheet_read_option('home', '', $db);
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

function news_broadsheet_is_user_logged_in(?AP_DB $db = null): bool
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

function news_broadsheet_users_can_register(?AP_DB $db = null): bool
{
    if (function_exists('ap_users_can_register')) {
        try {
            return ap_users_can_register($db);
        } catch (Throwable) {
            // fall through
        }
    }
    $raw = news_broadsheet_read_option('users_can_register', '0', $db);

    return $raw === '1' || $raw === 'true' || $raw === 'yes' || $raw === 'on';
}

/**
 * @return array{login_url: string, register_url: string, can_register: bool}|null
 */
function news_broadsheet_get_guest_auth_links(?AP_DB $db = null): ?array
{
    if (news_broadsheet_is_user_logged_in($db)) {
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
        $loginUrl = news_broadsheet_admin_path_url('login.php', [], $db);
    }

    $canRegister = news_broadsheet_users_can_register($db);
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
            $registerUrl = news_broadsheet_admin_path_url('login.php', ['action' => 'register'], $db);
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
function news_broadsheet_get_account_indicator(?AP_DB $db = null): ?array
{
    if (!news_broadsheet_is_user_logged_in($db) || !function_exists('ap_get_current_user')) {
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

    $logoutBase = news_broadsheet_admin_path_url('login.php', ['action' => 'logout'], $db);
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
        'profile_url' => news_broadsheet_admin_path_url('profile.php', [], $db),
        'logout_url' => $logoutUrl,
    ];
}

function news_broadsheet_the_account_indicator(?AP_DB $db = null): void
{
    $info = news_broadsheet_get_account_indicator($db);
    if ($info !== null) {
        echo '<div class="site-account site-account--user" role="navigation" aria-label="Account">';
        echo '<span class="site-account__welcome">';
        if ($info['profile_url'] !== '') {
            echo '<a class="site-account__name" href="' . news_broadsheet_esc_url($info['profile_url']) . '">'
                . news_broadsheet_esc($info['display_name']) . '</a>';
        } else {
            echo news_broadsheet_esc($info['display_name']);
        }
        echo '</span>';
        if ($info['logout_url'] !== '') {
            echo '<a class="site-account__logout" href="' . news_broadsheet_esc_url($info['logout_url']) . '">Log out</a>';
        }
        echo '</div>';

        return;
    }

    $guest = news_broadsheet_get_guest_auth_links($db);
    if ($guest === null) {
        return;
    }

    echo '<div class="site-account site-account--guest" role="navigation" aria-label="Account">';
    if ($guest['login_url'] !== '') {
        echo '<a class="site-account__login" href="' . news_broadsheet_esc_url($guest['login_url']) . '">Log in</a>';
    }
    if ($guest['can_register'] && $guest['register_url'] !== '') {
        echo '<a class="site-account__register" href="' . news_broadsheet_esc_url($guest['register_url']) . '">Register</a>';
    }
    echo '</div>';
}

/**
 * @param array<string, mixed> $data
 *
 * @return array<string, mixed>
 */
function news_broadsheet_filter_map(string $hook, array $data): array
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

function news_broadsheet_published_page_url(string $slug, ?AP_DB $db = null): string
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
 * Subscribe target: a newsletter or subscribe page, else the feed, else mail.
 */
function news_broadsheet_default_subscribe_url(?AP_DB $db = null): string
{
    foreach (['newsletter', 'subscribe'] as $slug) {
        $page = news_broadsheet_published_page_url($slug, $db);
        if ($page !== '') {
            return $page;
        }
    }
    if (function_exists('ap_get_feed_link')) {
        try {
            $feed = (string) ap_get_feed_link('rss2');
            if ($feed !== '') {
                return $feed;
            }
        } catch (Throwable) {
            // fall through
        }
    }
    $email = news_broadsheet_read_option('admin_email', '', $db);
    if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return 'mailto:' . $email;
    }

    return '';
}

/**
 * @return list<AP_Post>
 */
function news_broadsheet_recent_posts(int $limit = 8): array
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

    return news_broadsheet_post_list($posts);
}

/**
 * @param mixed $posts
 *
 * @return list<AP_Post>
 */
function news_broadsheet_post_list($posts): array
{
    if (!is_array($posts)) {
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
 * Lead story, the right-hand rail, and the remaining wire.
 * Filter `news_broadsheet_front_edition`.
 *
 * @return array{lead: ?AP_Post, rail: list<AP_Post>, more: list<AP_Post>}
 */
function news_broadsheet_front_edition(): array
{
    $posts = news_broadsheet_recent_posts(8);
    $data = [
        'lead' => $posts[0] ?? null,
        'rail' => array_slice($posts, 1, 3),
        'more' => array_slice($posts, 4),
    ];
    if (function_exists('ap_apply_filters')) {
        $filtered = ap_apply_filters('news_broadsheet_front_edition', $data);
        if (is_array($filtered)) {
            $data = $filtered;
        }
    }
    $lead = $data['lead'] ?? null;

    return [
        'lead' => $lead instanceof AP_Post ? $lead : null,
        'rail' => news_broadsheet_post_list($data['rail'] ?? []),
        'more' => news_broadsheet_post_list($data['more'] ?? []),
    ];
}

/**
 * Category sections for the front page. Filter `news_broadsheet_section_grids`.
 *
 * @return list<array{name: string, url: string, posts: list<AP_Post>}>
 */
function news_broadsheet_section_grids(int $maxSections = 4, int $perSection = 3): array
{
    $maxSections = max(1, min(6, $maxSections));
    $perSection = max(1, min(6, $perSection));
    $sections = [];
    $exclude = [];
    $edition = news_broadsheet_front_edition();
    if ($edition['lead'] instanceof AP_Post) {
        $exclude[] = (int) $edition['lead']->ID;
    }
    foreach ($edition['rail'] as $post) {
        $exclude[] = (int) $post->ID;
    }

    if (function_exists('ap_get_terms') && class_exists('AP_Taxonomy', false) && class_exists('AP_Query', false)) {
        try {
            $terms = ap_get_terms('category', [
                'hide_empty' => true,
                'number' => $maxSections,
                'orderby' => 'count',
                'order' => 'DESC',
            ]);
        } catch (Throwable) {
            $terms = [];
        }
        foreach ($terms as $term) {
            if (!is_object($term)) {
                continue;
            }
            $name = trim((string) ($term->name ?? ''));
            $termId = (int) ($term->term_id ?? 0);
            if ($name === '' || $termId < 1) {
                continue;
            }
            try {
                $query = new AP_Query([
                    'post_type' => 'post',
                    'post_status' => 'publish',
                    'posts_per_page' => $perSection,
                    'category__in' => [$termId],
                    'post__not_in' => $exclude,
                ]);
                $found = news_broadsheet_post_list($query->posts);
            } catch (Throwable) {
                $found = [];
            }
            if ($found === []) {
                continue;
            }
            $url = function_exists('ap_get_the_category_link')
                ? ap_get_the_category_link($term)
                : '';
            $sections[] = [
                'name' => $name,
                'url' => $url,
                'posts' => $found,
            ];
        }
    }

    if (function_exists('ap_apply_filters')) {
        $filtered = ap_apply_filters('news_broadsheet_section_grids', $sections);
        if (is_array($filtered)) {
            $sections = $filtered;
        }
    }

    $out = [];
    foreach ($sections as $section) {
        if (!is_array($section)) {
            continue;
        }
        $name = trim((string) ($section['name'] ?? ''));
        $posts = news_broadsheet_post_list($section['posts'] ?? []);
        if ($name === '' || $posts === []) {
            continue;
        }
        $out[] = [
            'name' => $name,
            'url' => trim((string) ($section['url'] ?? '')),
            'posts' => $posts,
        ];
    }

    return $out;
}

/**
 * Sidebar newsletter card. Filter `news_broadsheet_newsletter`.
 *
 * @return array{kicker: string, title: string, lead: string, button_label: string, button_url: string}
 */
function news_broadsheet_newsletter(): array
{
    $data = news_broadsheet_filter_map('news_broadsheet_newsletter', [
        'kicker' => 'Newsletter',
        'title' => 'The edition, in your inbox.',
        'lead' => 'A short briefing when the paper changes. For blogs, indie news, hobby publications, and content networks.',
        'button_label' => 'Subscribe',
        'button_url' => '',
    ]);
    $url = trim((string) ($data['button_url'] ?? ''));
    if ($url === '') {
        $url = news_broadsheet_default_subscribe_url();
    }

    return [
        'kicker' => (string) ($data['kicker'] ?? 'Newsletter'),
        'title' => (string) ($data['title'] ?? 'The edition, in your inbox.'),
        'lead' => (string) ($data['lead'] ?? ''),
        'button_label' => (string) ($data['button_label'] ?? 'Subscribe'),
        'button_url' => $url,
    ];
}

function news_broadsheet_the_newsletter(): void
{
    if (function_exists('ap_is_active_sidebar') && ap_is_active_sidebar('sidebar-newsletter')) {
        echo '<div class="sheet-newsletter sheet-newsletter--widgets" id="sheet-newsletter">';
        if (function_exists('ap_dynamic_sidebar')) {
            ap_dynamic_sidebar('sidebar-newsletter');
        } elseif (class_exists('AP_Widgets', false)) {
            AP_Widgets::dynamicSidebar('sidebar-newsletter');
        }
        echo '</div>';

        return;
    }

    $card = news_broadsheet_newsletter();
    echo '<section class="sheet-newsletter" id="sheet-newsletter" aria-labelledby="sheet-newsletter-title">';
    if ($card['kicker'] !== '') {
        echo '<p class="sheet-kicker">' . news_broadsheet_esc($card['kicker']) . '</p>';
    }
    echo '<h2 id="sheet-newsletter-title">' . news_broadsheet_esc($card['title']) . '</h2>';
    if ($card['lead'] !== '') {
        echo '<p>' . news_broadsheet_esc($card['lead']) . '</p>';
    }
    if ($card['button_url'] !== '' && $card['button_label'] !== '') {
        echo '<a class="sheet-newsletter__btn" href="' . news_broadsheet_esc_url($card['button_url']) . '">'
            . news_broadsheet_esc($card['button_label']) . '</a>';
    }
    echo '</section>';
}

/**
 * @return list<array{name: string, forums: list<array<string, mixed>>}>
 */
function news_broadsheet_get_forum_index_data(): array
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
        $filtered = ap_apply_filters('news_broadsheet_forum_index_data', $data);
        if (is_array($filtered)) {
            $data = $filtered;
        }
    }

    return array_values($data);
}

/**
 * @return list<array<string, mixed>>
 */
function news_broadsheet_get_forum_topics_data(int $forumId = 0): array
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
        $filtered = ap_apply_filters('news_broadsheet_forum_topics_data', $data, $forumId);
        if (is_array($filtered)) {
            $data = $filtered;
        }
    }

    return array_values($data);
}

/**
 * @return list<array<string, mixed>>
 */
function news_broadsheet_get_topic_posts_data(int $topicId = 0): array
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
        $filtered = ap_apply_filters('news_broadsheet_topic_posts_data', $data, $topicId);
        if (is_array($filtered)) {
            $data = $filtered;
        }
    }

    return array_values($data);
}

/**
 * @return array{type: string, message: string}|null
 */
function news_broadsheet_get_forum_notice(): ?array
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
function news_broadsheet_get_forum_search_data(): array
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

function news_broadsheet_forum_search_url(string $query = ''): string
{
    if (function_exists('ap_forum_search_url')) {
        return ap_forum_search_url($query);
    }
    if (class_exists('AP_Forum', false)) {
        return AP_Forum::searchUrl($query);
    }

    return news_broadsheet_home_url('/forums/search/');
}
