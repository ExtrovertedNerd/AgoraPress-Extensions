<?php

/**
 * Personal Blog: Folio — a single-column reading theme.
 *
 * Quiet masthead, essay index, and a subscribe box. Light and dark follow
 * the device, with a header toggle for system, light, or dark.
 *
 * @package Personal_Blog_Folio
 */

declare(strict_types=1);

/** Option storing the site default appearance: system, light, or dark. */
const PERSONAL_BLOG_FOLIO_COLOR_MODE_OPTION = 'personal_blog_folio_color_mode';

/** Site default when the option is missing or invalid. */
const PERSONAL_BLOG_FOLIO_DEFAULT_COLOR_MODE = 'system';

/** localStorage key shared with js/theme.js. */
const PERSONAL_BLOG_FOLIO_THEME_STORAGE_KEY = 'personal-blog-folio-color-mode';

/** Stylesheet version (fallback when style.css header is unavailable). */
const PERSONAL_BLOG_FOLIO_THEME_VERSION = '1.0.0';

/**
 * Register nav locations and widget areas (idempotent).
 */
function personal_blog_folio_register_theme_chrome(): void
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
        ap_register_sidebar('sidebar-subscribe', [
            'name' => 'Subscribe',
            'description' => 'Replaces the built-in subscribe box.',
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
        AP_Widgets::registerSidebar('sidebar-subscribe', [
            'name' => 'Subscribe',
            'description' => 'Replaces the built-in subscribe box.',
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
function personal_blog_folio_register_theme_hooks(): void
{
    personal_blog_folio_register_theme_chrome();

    if (!function_exists('ap_add_action')) {
        return;
    }
    ap_add_action('ap_enqueue_scripts', 'personal_blog_folio_enqueue_assets');
    if (function_exists('ap_add_filter')) {
        ap_add_filter('ap_template_hierarchy', 'personal_blog_folio_forum_template_hierarchy', 10, 2);
        ap_add_filter('ap_body_class', 'personal_blog_folio_filter_body_class', 10, 2);
    }
}

personal_blog_folio_register_theme_hooks();
if (function_exists('ap_add_action')) {
    ap_add_action('ap_after_setup_theme', 'personal_blog_folio_register_theme_hooks');
}

/**
 * Enqueue the theme stylesheet and the appearance / navigation script.
 */
function personal_blog_folio_enqueue_assets(): void
{
    if (!function_exists('ap_enqueue_style')) {
        return;
    }

    $ver = PERSONAL_BLOG_FOLIO_THEME_VERSION;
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
        ap_enqueue_style('personal-blog-folio-parent', $templateUri . '/style.css', [], $ver);
        if ($styleCss !== '') {
            ap_enqueue_style('personal-blog-folio-style', $styleCss, ['personal-blog-folio-parent'], $ver);
        }
    } elseif ($styleCss !== '') {
        ap_enqueue_style('personal-blog-folio-style', $styleCss, [], $ver);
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
        ap_enqueue_script('personal-blog-folio-theme', $js, [], $ver, true);
    }
}

/**
 * @return list<string>
 */
function personal_blog_folio_color_modes(): array
{
    return ['system', 'light', 'dark'];
}

/**
 * Normalize a mode slug. Unknown values become the default (system).
 */
function personal_blog_folio_sanitize_color_mode(string $mode): string
{
    $mode = strtolower(trim($mode));
    $mode = preg_replace('/[^a-z]/', '', $mode) ?? '';
    if (in_array($mode, personal_blog_folio_color_modes(), true)) {
        return $mode;
    }

    return PERSONAL_BLOG_FOLIO_DEFAULT_COLOR_MODE;
}

/**
 * Site default appearance. Does not read the device.
 */
function personal_blog_folio_get_color_mode(?AP_DB $db = null): string
{
    return personal_blog_folio_sanitize_color_mode(personal_blog_folio_read_option(
        PERSONAL_BLOG_FOLIO_COLOR_MODE_OPTION,
        PERSONAL_BLOG_FOLIO_DEFAULT_COLOR_MODE,
        $db
    ));
}

/**
 * Persist the site default. Returns false for unknown modes.
 */
function personal_blog_folio_set_color_mode(string $mode, ?AP_DB $db = null): bool
{
    $clean = strtolower(trim($mode));
    $clean = preg_replace('/[^a-z]/', '', $clean) ?? '';
    if (!in_array($clean, personal_blog_folio_color_modes(), true)) {
        return false;
    }

    return personal_blog_folio_write_option(PERSONAL_BLOG_FOLIO_COLOR_MODE_OPTION, $clean, $db);
}

/**
 * Inline script: apply stored or system appearance before first paint.
 */
function personal_blog_folio_color_mode_boot_script(): string
{
    $key = PERSONAL_BLOG_FOLIO_THEME_STORAGE_KEY;
    $server = personal_blog_folio_get_color_mode();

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
function personal_blog_folio_the_color_mode_toggle(): void
{
    $mode = personal_blog_folio_get_color_mode();
    $label = $mode === 'system' ? 'Auto' : ucfirst($mode);

    echo '<div class="folio-theme-toggle" data-folio-theme-toggle>';
    echo '<button type="button" class="folio-theme-toggle__btn" data-folio-theme-cycle'
        . ' data-mode="' . personal_blog_folio_esc_attr($mode) . '"'
        . ' aria-label="' . personal_blog_folio_esc_attr('Color mode: ' . $label . '. Activate to change.') . '"'
        . ' title="' . personal_blog_folio_esc_attr('Appearance: ' . $label) . '">';
    echo '<span class="folio-theme-toggle__icon folio-theme-toggle__icon--system" aria-hidden="true">'
        . '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">'
        . '<rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/>'
        . '</svg></span>';
    echo '<span class="folio-theme-toggle__icon folio-theme-toggle__icon--light" aria-hidden="true">'
        . '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round">'
        . '<circle cx="12" cy="12" r="4"/>'
        . '<path d="M12 3v2M12 19v2M4.2 4.2l1.4 1.4M18.4 18.4l1.4 1.4M3 12h2M19 12h2M4.2 19.8l1.4-1.4M18.4 5.6l1.4-1.4"/>'
        . '</svg></span>';
    echo '<span class="folio-theme-toggle__icon folio-theme-toggle__icon--dark" aria-hidden="true">'
        . '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">'
        . '<path d="M21 14.5A8.5 8.5 0 1 1 9.5 3 7 7 0 0 0 21 14.5z"/>'
        . '</svg></span>';
    echo '<span class="folio-theme-toggle__text" data-folio-theme-label>'
        . personal_blog_folio_esc($label) . '</span>';
    echo '</button></div>';
}

/**
 * Space-separated theme body classes.
 */
function personal_blog_folio_body_class(?AP_DB $db = null): string
{
    $mode = personal_blog_folio_get_color_mode($db);
    $classes = [
        'personal-blog-folio-theme',
        'personal-blog-folio-mode-' . $mode,
    ];
    if ($mode === 'dark') {
        $classes[] = 'personal-blog-folio-scheme-night';
    } elseif ($mode === 'light') {
        $classes[] = 'personal-blog-folio-scheme-day';
    }
    if (personal_blog_folio_is_wide()) {
        $classes[] = 'folio-layout-wide';
    }
    $forumView = personal_blog_folio_get_forum_view();
    if ($forumView !== '') {
        $classes[] = 'personal-blog-folio-forum';
        $classes[] = 'personal-blog-folio-forum--' . $forumView;
        $classes[] = 'folio-layout-wide';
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
function personal_blog_folio_filter_body_class(array $classes, $query = null): array
{
    $add = preg_split('/\s+/', trim(personal_blog_folio_body_class())) ?: [];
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
function personal_blog_folio_is_wide(?AP_Query $query = null): bool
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
function personal_blog_folio_get_forum_view(?AP_Query $query = null): string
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
function personal_blog_folio_forum_template_hierarchy(array $templates, $query = null): array
{
    $view = personal_blog_folio_get_forum_view($query instanceof AP_Query ? $query : null);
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

function personal_blog_folio_esc(string $text): string
{
    return function_exists('ap_esc_html')
        ? ap_esc_html($text)
        : htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function personal_blog_folio_esc_attr(string $text): string
{
    return function_exists('ap_esc_attr')
        ? ap_esc_attr($text)
        : htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function personal_blog_folio_esc_url(string $url): string
{
    return function_exists('ap_esc_url')
        ? ap_esc_url($url)
        : htmlspecialchars($url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function personal_blog_folio_home_url(string $path = '/'): string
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

function personal_blog_folio_site_name(?AP_DB $db = null): string
{
    $name = personal_blog_folio_read_option('blogname', '', $db);

    return $name !== '' ? $name : 'Personal Blog: Folio';
}

function personal_blog_folio_site_description(?AP_DB $db = null): string
{
    return personal_blog_folio_read_option('blogdescription', '', $db);
}

/**
 * Short line under the masthead on the essay index.
 * Filter `personal_blog_folio_intro`.
 *
 * @return array{kicker: string, dek: string}
 */
function personal_blog_folio_intro(): array
{
    $description = personal_blog_folio_site_description();
    $data = personal_blog_folio_filter_map('personal_blog_folio_intro', [
        'kicker' => 'Folio',
        'dek' => $description !== ''
            ? $description
            : 'A reading page for authors, essayists, devs, and newsletters.',
    ]);

    return [
        'kicker' => trim((string) ($data['kicker'] ?? 'Folio')),
        'dek' => trim((string) ($data['dek'] ?? '')),
    ];
}

function personal_blog_folio_the_title(): void
{
    if (function_exists('ap_the_title')) {
        ap_the_title();

        return;
    }
    global $ap_post;
    $title = $ap_post instanceof AP_Post ? (string) $ap_post->post_title : '';
    echo personal_blog_folio_esc($title);
}

function personal_blog_folio_the_content(): void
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
    echo nl2br(personal_blog_folio_esc($content), false);
}

function personal_blog_folio_the_permalink(): string
{
    if (function_exists('ap_get_the_permalink')) {
        return ap_get_the_permalink();
    }
    global $ap_post;
    if (!$ap_post instanceof AP_Post) {
        return '';
    }

    return personal_blog_folio_post_url($ap_post);
}

function personal_blog_folio_post_url(AP_Post $post): string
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

function personal_blog_folio_post_date(AP_Post|int|null $post = null): string
{
    if (function_exists('ap_get_the_date')) {
        return ap_get_the_date('F j, Y', $post);
    }
    if (!$post instanceof AP_Post || $post->post_date === '') {
        return '';
    }
    $ts = strtotime((string) $post->post_date);

    return $ts !== false ? date('F j, Y', $ts) : '';
}

/**
 * Plain text with a space where a block tag ended.
 */
function personal_blog_folio_plain_text(string $html): string
{
    $html = preg_replace('/<(br|\/p|\/div|\/li|\/h[1-6]|\/blockquote)\b[^>]*>/i', ' ', $html) ?? $html;
    $plain = function_exists('ap_strip_all_tags') ? ap_strip_all_tags($html) : strip_tags($html);

    return trim(preg_replace('/\s+/u', ' ', $plain) ?? '');
}

/**
 * Dek for a card. A manual excerpt wins. Otherwise the opening of the essay.
 * A password-protected post returns an empty string.
 */
function personal_blog_folio_excerpt(int $words, AP_Post|int|null $post = null): string
{
    if ($words < 1) {
        return '';
    }
    if (!$post instanceof AP_Post) {
        $post = (isset($GLOBALS['ap_post']) && $GLOBALS['ap_post'] instanceof AP_Post)
            ? $GLOBALS['ap_post']
            : null;
    }
    if ($post instanceof AP_Post && $post->isPasswordProtected()) {
        return '';
    }
    $text = $post instanceof AP_Post ? trim((string) $post->post_excerpt) : '';
    if ($text === '' && $post instanceof AP_Post) {
        $text = (string) $post->post_content;
    }
    $plain = personal_blog_folio_plain_text($text);
    if ($plain === '') {
        return '';
    }
    $parts = preg_split('/\s+/u', $plain, $words + 1) ?: [];
    if (count($parts) > $words) {
        return implode(' ', array_slice($parts, 0, $words)) . '…';
    }

    return implode(' ', $parts);
}

/**
 * Rough length label, empty when the essay has no words.
 */
function personal_blog_folio_reading_time(AP_Post|int|null $post = null): string
{
    $text = '';
    if (function_exists('ap_get_the_content')) {
        $text = ap_get_the_content($post);
    } elseif ($post instanceof AP_Post) {
        $text = (string) $post->post_content;
    }
    $plain = personal_blog_folio_plain_text($text);
    if ($plain === '') {
        return '';
    }
    $words = preg_split('/\s+/u', $plain) ?: [];
    $count = count(array_filter($words, static fn (string $word): bool => $word !== ''));
    if ($count < 1) {
        return '';
    }
    $mins = max(1, (int) round($count / 230));

    return $mins === 1 ? '1 min read' : $mins . ' min read';
}

/**
 * @return array{kicker: string, title: string}
 */
function personal_blog_folio_archive_heading(): array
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
        $tag = trim((string) $q->get('tag', ''));

        return ['kicker' => 'Tag', 'title' => $tag !== '' ? $tag : 'Tag'];
    }
    if ($q->is_author) {
        $author = trim((string) $q->get('author_name', ''));

        return ['kicker' => 'Author', 'title' => $author !== '' ? $author : 'Author'];
    }
    if ($q->is_date) {
        return ['kicker' => 'Archive', 'title' => 'Date archive'];
    }
    if ($q->is_search) {
        $term = trim((string) $q->get('s', ''));

        return ['kicker' => 'Search', 'title' => $term !== '' ? $term : 'Search'];
    }

    return ['kicker' => 'Archive', 'title' => 'Archive'];
}

function personal_blog_folio_the_posts_pagination(?AP_Query $query = null): void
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
    $home = personal_blog_folio_home_url('/');

    echo '<nav class="ap-pagination" aria-label="Essays pagination">';
    if ($current > 1) {
        $prev = $current - 1;
        $url = $prev <= 1 ? $home : rtrim($home, '/') . '/page/' . $prev . '/';
        echo '<a href="' . personal_blog_folio_esc_url($url) . '" rel="prev">Previous</a>';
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
        echo '<a href="' . personal_blog_folio_esc_url($url) . '">' . $i . '</a>';
    }

    if ($current < $total) {
        $url = rtrim($home, '/') . '/page/' . ($current + 1) . '/';
        echo '<a href="' . personal_blog_folio_esc_url($url) . '" rel="next">Next</a>';
    } else {
        echo '<span class="disabled" aria-disabled="true">Next</span>';
    }
    echo '</nav>';
}

function personal_blog_folio_read_option(string $name, string $default = '', ?AP_DB $db = null): string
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

function personal_blog_folio_write_option(string $name, string $value, ?AP_DB $db = null): bool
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
function personal_blog_folio_admin_path_url(string $file, array $query = [], ?AP_DB $db = null): string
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
        $site = personal_blog_folio_read_option('siteurl', '', $db);
        if ($site === '') {
            $site = personal_blog_folio_read_option('home', '', $db);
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

function personal_blog_folio_is_user_logged_in(?AP_DB $db = null): bool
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

function personal_blog_folio_users_can_register(?AP_DB $db = null): bool
{
    if (function_exists('ap_users_can_register')) {
        try {
            return ap_users_can_register($db);
        } catch (Throwable) {
            // fall through
        }
    }
    $raw = personal_blog_folio_read_option('users_can_register', '0', $db);

    return $raw === '1' || $raw === 'true' || $raw === 'yes' || $raw === 'on';
}

/**
 * @return array{login_url: string, register_url: string, can_register: bool}|null
 */
function personal_blog_folio_get_guest_auth_links(?AP_DB $db = null): ?array
{
    if (personal_blog_folio_is_user_logged_in($db)) {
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
        $loginUrl = personal_blog_folio_admin_path_url('login.php', [], $db);
    }

    $canRegister = personal_blog_folio_users_can_register($db);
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
            $registerUrl = personal_blog_folio_admin_path_url('login.php', ['action' => 'register'], $db);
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
function personal_blog_folio_get_account_indicator(?AP_DB $db = null): ?array
{
    if (!personal_blog_folio_is_user_logged_in($db) || !function_exists('ap_get_current_user')) {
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

    $logoutBase = personal_blog_folio_admin_path_url('login.php', ['action' => 'logout'], $db);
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
        'profile_url' => personal_blog_folio_admin_path_url('profile.php', [], $db),
        'logout_url' => $logoutUrl,
    ];
}

function personal_blog_folio_the_account_indicator(?AP_DB $db = null): void
{
    $info = personal_blog_folio_get_account_indicator($db);
    if ($info !== null) {
        echo '<div class="site-account site-account--user" role="navigation" aria-label="Account">';
        if ($info['profile_url'] !== '') {
            echo '<a class="site-account__name" href="' . personal_blog_folio_esc_url($info['profile_url']) . '">'
                . personal_blog_folio_esc($info['display_name']) . '</a>';
        } else {
            echo personal_blog_folio_esc($info['display_name']);
        }
        if ($info['logout_url'] !== '') {
            echo '<a class="site-account__logout" href="' . personal_blog_folio_esc_url($info['logout_url']) . '">Log out</a>';
        }
        echo '</div>';

        return;
    }

    $guest = personal_blog_folio_get_guest_auth_links($db);
    if ($guest === null) {
        return;
    }

    echo '<div class="site-account site-account--guest" role="navigation" aria-label="Account">';
    if ($guest['login_url'] !== '') {
        echo '<a class="site-account__login" href="' . personal_blog_folio_esc_url($guest['login_url']) . '">Log in</a>';
    }
    if ($guest['can_register'] && $guest['register_url'] !== '') {
        echo '<a class="site-account__register" href="' . personal_blog_folio_esc_url($guest['register_url']) . '">Register</a>';
    }
    echo '</div>';
}

/**
 * @param array<string, mixed> $data
 *
 * @return array<string, mixed>
 */
function personal_blog_folio_filter_map(string $hook, array $data): array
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

function personal_blog_folio_published_page_url(string $slug, ?AP_DB $db = null): string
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
 * Subscribe target: a page, else the feed, else the admin mailbox.
 */
function personal_blog_folio_default_subscribe_url(?AP_DB $db = null): string
{
    foreach (['subscribe', 'newsletter'] as $slug) {
        $page = personal_blog_folio_published_page_url($slug, $db);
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
    $email = personal_blog_folio_read_option('admin_email', '', $db);
    if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return 'mailto:' . $email;
    }

    return '';
}

/**
 * Subscribe box copy. Filter `personal_blog_folio_subscribe`.
 *
 * @return array{kicker: string, title: string, lead: string, button_label: string, button_url: string}
 */
function personal_blog_folio_subscribe(): array
{
    $data = personal_blog_folio_filter_map('personal_blog_folio_subscribe', [
        'kicker' => 'Subscribe',
        'title' => 'The next essay, by email.',
        'lead' => 'A short note when something new is published. For authors, essayists, devs, and newsletters.',
        'button_label' => 'Subscribe',
        'button_url' => '',
    ]);
    $url = trim((string) ($data['button_url'] ?? ''));
    if ($url === '') {
        $url = personal_blog_folio_default_subscribe_url();
    }

    return [
        'kicker' => (string) ($data['kicker'] ?? 'Subscribe'),
        'title' => (string) ($data['title'] ?? 'The next essay, by email.'),
        'lead' => (string) ($data['lead'] ?? ''),
        'button_label' => (string) ($data['button_label'] ?? 'Subscribe'),
        'button_url' => $url,
    ];
}

function personal_blog_folio_the_subscribe(): void
{
    if (function_exists('ap_is_active_sidebar') && ap_is_active_sidebar('sidebar-subscribe')) {
        echo '<div class="folio-subscribe folio-subscribe--widgets" id="folio-subscribe">';
        if (function_exists('ap_dynamic_sidebar')) {
            ap_dynamic_sidebar('sidebar-subscribe');
        } elseif (class_exists('AP_Widgets', false)) {
            AP_Widgets::dynamicSidebar('sidebar-subscribe');
        }
        echo '</div>';

        return;
    }

    $card = personal_blog_folio_subscribe();
    echo '<section class="folio-subscribe" id="folio-subscribe" aria-labelledby="folio-subscribe-title">';
    if ($card['kicker'] !== '') {
        echo '<p class="folio-kicker">' . personal_blog_folio_esc($card['kicker']) . '</p>';
    }
    echo '<h2 id="folio-subscribe-title">' . personal_blog_folio_esc($card['title']) . '</h2>';
    if ($card['lead'] !== '') {
        echo '<p>' . personal_blog_folio_esc($card['lead']) . '</p>';
    }
    if ($card['button_url'] !== '' && $card['button_label'] !== '') {
        echo '<a class="folio-subscribe__btn" href="' . personal_blog_folio_esc_url($card['button_url']) . '">'
            . personal_blog_folio_esc($card['button_label']) . '</a>';
    }
    echo '</section>';
}

/**
 * @return list<AP_Post>
 */
function personal_blog_folio_recent_posts(int $limit = 8): array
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
function personal_blog_folio_posts_page_url(): string
{
    if (personal_blog_folio_read_option('show_on_front', 'posts') !== 'page') {
        return '';
    }
    $id = (int) personal_blog_folio_read_option('page_for_posts', '0');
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
 * @return list<array{name: string, forums: list<array<string, mixed>>}>
 */
function personal_blog_folio_get_forum_index_data(): array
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
        $filtered = ap_apply_filters('personal_blog_folio_forum_index_data', $data);
        if (is_array($filtered)) {
            $data = $filtered;
        }
    }

    return array_values($data);
}

/**
 * @return list<array<string, mixed>>
 */
function personal_blog_folio_get_forum_topics_data(int $forumId = 0): array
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
        $filtered = ap_apply_filters('personal_blog_folio_forum_topics_data', $data, $forumId);
        if (is_array($filtered)) {
            $data = $filtered;
        }
    }

    return array_values($data);
}

/**
 * @return list<array<string, mixed>>
 */
function personal_blog_folio_get_topic_posts_data(int $topicId = 0): array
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
        $filtered = ap_apply_filters('personal_blog_folio_topic_posts_data', $data, $topicId);
        if (is_array($filtered)) {
            $data = $filtered;
        }
    }

    return array_values($data);
}

/**
 * @return array{type: string, message: string}|null
 */
function personal_blog_folio_get_forum_notice(): ?array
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
function personal_blog_folio_get_forum_search_data(): array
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

function personal_blog_folio_forum_search_url(string $query = ''): string
{
    if (function_exists('ap_forum_search_url')) {
        return ap_forum_search_url($query);
    }
    if (class_exists('AP_Forum', false)) {
        return AP_Forum::searchUrl($query);
    }

    return personal_blog_folio_home_url('/forums/search/');
}
