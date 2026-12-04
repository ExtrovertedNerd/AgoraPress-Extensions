<?php

/**
 * Merch Hub: Marquee — a creator home for video, audio, and drops.
 *
 * Episode embed, social links, featured-item cards, and a newsletter link.
 * Light and dark follow the device, with a header toggle for system, light,
 * or dark.
 *
 * @package Merch_Hub_Marquee
 */

declare(strict_types=1);

/** Option storing the site default appearance: system, light, or dark. */
const MERCH_HUB_MARQUEE_COLOR_MODE_OPTION = 'merch_hub_marquee_color_mode';

/** Site default when the option is missing or invalid. */
const MERCH_HUB_MARQUEE_DEFAULT_COLOR_MODE = 'system';

/** localStorage key shared with js/theme.js. */
const MERCH_HUB_MARQUEE_THEME_STORAGE_KEY = 'merch-hub-marquee-color-mode';

/** Stylesheet version (fallback when style.css header is unavailable). */
const MERCH_HUB_MARQUEE_THEME_VERSION = '1.0.0';

/**
 * Register nav locations and widget areas (idempotent).
 */
function merch_hub_marquee_register_theme_chrome(): void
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
        ap_register_sidebar('sidebar-newsletter', [
            'name' => 'Newsletter',
            'description' => 'Replaces the built-in newsletter link.',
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
        AP_Widgets::registerSidebar('sidebar-newsletter', [
            'name' => 'Newsletter',
            'description' => 'Replaces the built-in newsletter link.',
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
function merch_hub_marquee_register_theme_hooks(): void
{
    merch_hub_marquee_register_theme_chrome();

    if (!function_exists('ap_add_action')) {
        return;
    }
    ap_add_action('ap_enqueue_scripts', 'merch_hub_marquee_enqueue_assets');
    if (function_exists('ap_add_filter')) {
        ap_add_filter('ap_template_hierarchy', 'merch_hub_marquee_forum_template_hierarchy', 10, 2);
        ap_add_filter('ap_body_class', 'merch_hub_marquee_filter_body_class', 10, 2);
    }
}

merch_hub_marquee_register_theme_hooks();
if (function_exists('ap_add_action')) {
    ap_add_action('ap_after_setup_theme', 'merch_hub_marquee_register_theme_hooks');
}

/**
 * Enqueue the theme stylesheet and the appearance script.
 */
function merch_hub_marquee_enqueue_assets(): void
{
    if (!function_exists('ap_enqueue_style')) {
        return;
    }

    $ver = MERCH_HUB_MARQUEE_THEME_VERSION;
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
        ap_enqueue_style('merch-hub-marquee-parent', $templateUri . '/style.css', [], $ver);
        if ($styleCss !== '') {
            ap_enqueue_style('merch-hub-marquee-style', $styleCss, ['merch-hub-marquee-parent'], $ver);
        }
    } elseif ($styleCss !== '') {
        ap_enqueue_style('merch-hub-marquee-style', $styleCss, [], $ver);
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
        ap_enqueue_script('merch-hub-marquee-theme', $js, [], $ver, true);
    }
}

/**
 * @return list<string>
 */
function merch_hub_marquee_color_modes(): array
{
    return ['system', 'light', 'dark'];
}

/**
 * Normalize a mode slug. Unknown values become the default (system).
 */
function merch_hub_marquee_sanitize_color_mode(string $mode): string
{
    $mode = strtolower(trim($mode));
    $mode = preg_replace('/[^a-z]/', '', $mode) ?? '';
    if (in_array($mode, merch_hub_marquee_color_modes(), true)) {
        return $mode;
    }

    return MERCH_HUB_MARQUEE_DEFAULT_COLOR_MODE;
}

/**
 * Site default appearance. Does not read the device.
 */
function merch_hub_marquee_get_color_mode(?AP_DB $db = null): string
{
    return merch_hub_marquee_sanitize_color_mode(merch_hub_marquee_read_option(
        MERCH_HUB_MARQUEE_COLOR_MODE_OPTION,
        MERCH_HUB_MARQUEE_DEFAULT_COLOR_MODE,
        $db
    ));
}

/**
 * Persist the site default. Returns false for unknown modes.
 */
function merch_hub_marquee_set_color_mode(string $mode, ?AP_DB $db = null): bool
{
    $clean = strtolower(trim($mode));
    $clean = preg_replace('/[^a-z]/', '', $clean) ?? '';
    if (!in_array($clean, merch_hub_marquee_color_modes(), true)) {
        return false;
    }

    return merch_hub_marquee_write_option(MERCH_HUB_MARQUEE_COLOR_MODE_OPTION, $clean, $db);
}

/**
 * Inline script: apply stored or system appearance before first paint.
 */
function merch_hub_marquee_color_mode_boot_script(): string
{
    $key = MERCH_HUB_MARQUEE_THEME_STORAGE_KEY;
    $server = merch_hub_marquee_get_color_mode();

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
function merch_hub_marquee_the_color_mode_toggle(): void
{
    $mode = merch_hub_marquee_get_color_mode();
    $label = $mode === 'system' ? 'Auto' : ucfirst($mode);

    echo '<div class="marquee-theme-toggle" data-marquee-theme-toggle>';
    echo '<button type="button" class="marquee-theme-toggle__btn" data-marquee-theme-cycle'
        . ' data-mode="' . merch_hub_marquee_esc_attr($mode) . '"'
        . ' aria-label="' . merch_hub_marquee_esc_attr('Color mode: ' . $label . '. Activate to change.') . '"'
        . ' title="' . merch_hub_marquee_esc_attr('Appearance: ' . $label) . '">';
    echo '<span class="marquee-theme-toggle__icon marquee-theme-toggle__icon--system" aria-hidden="true">'
        . '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">'
        . '<rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/>'
        . '</svg></span>';
    echo '<span class="marquee-theme-toggle__icon marquee-theme-toggle__icon--light" aria-hidden="true">'
        . '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round">'
        . '<circle cx="12" cy="12" r="4"/>'
        . '<path d="M12 3v2M12 19v2M4.2 4.2l1.4 1.4M18.4 18.4l1.4 1.4M3 12h2M19 12h2M4.2 19.8l1.4-1.4M18.4 5.6l1.4-1.4"/>'
        . '</svg></span>';
    echo '<span class="marquee-theme-toggle__icon marquee-theme-toggle__icon--dark" aria-hidden="true">'
        . '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">'
        . '<path d="M21 14.5A8.5 8.5 0 1 1 9.5 3 7 7 0 0 0 21 14.5z"/>'
        . '</svg></span>';
    echo '<span class="marquee-theme-toggle__text" data-marquee-theme-label>'
        . merch_hub_marquee_esc($label) . '</span>';
    echo '</button></div>';
}

/**
 * Space-separated theme body classes.
 */
function merch_hub_marquee_body_class(?AP_DB $db = null): string
{
    $mode = merch_hub_marquee_get_color_mode($db);
    $classes = [
        'merch-hub-marquee-theme',
        'merch-hub-marquee-mode-' . $mode,
    ];
    if ($mode === 'dark') {
        $classes[] = 'merch-hub-marquee-scheme-night';
    } elseif ($mode === 'light') {
        $classes[] = 'merch-hub-marquee-scheme-day';
    }
    if (merch_hub_marquee_is_wide()) {
        $classes[] = 'marquee-layout-wide';
    }
    $forumView = merch_hub_marquee_get_forum_view();
    if ($forumView !== '') {
        $classes[] = 'merch-hub-marquee-forum';
        $classes[] = 'merch-hub-marquee-forum--' . $forumView;
        $classes[] = 'marquee-layout-wide';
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
function merch_hub_marquee_filter_body_class(array $classes, $query = null): array
{
    $add = preg_split('/\s+/', trim(merch_hub_marquee_body_class())) ?: [];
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
function merch_hub_marquee_is_wide(?AP_Query $query = null): bool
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
function merch_hub_marquee_get_forum_view(?AP_Query $query = null): string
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
function merch_hub_marquee_forum_template_hierarchy(array $templates, $query = null): array
{
    $view = merch_hub_marquee_get_forum_view($query instanceof AP_Query ? $query : null);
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

function merch_hub_marquee_esc(string $text): string
{
    return function_exists('ap_esc_html')
        ? ap_esc_html($text)
        : htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function merch_hub_marquee_esc_attr(string $text): string
{
    return function_exists('ap_esc_attr')
        ? ap_esc_attr($text)
        : htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function merch_hub_marquee_esc_url(string $url): string
{
    return function_exists('ap_esc_url')
        ? ap_esc_url($url)
        : htmlspecialchars($url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function merch_hub_marquee_home_url(string $path = '/'): string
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

function merch_hub_marquee_site_name(?AP_DB $db = null): string
{
    $name = merch_hub_marquee_read_option('blogname', '', $db);

    return $name !== '' ? $name : 'Merch Hub: Marquee';
}

function merch_hub_marquee_site_description(?AP_DB $db = null): string
{
    return merch_hub_marquee_read_option('blogdescription', '', $db);
}

function merch_hub_marquee_audience_line(): string
{
    return 'A home stage for YouTubers, streamers, podcasters, and musicians.';
}

function merch_hub_marquee_the_title(): void
{
    if (function_exists('ap_the_title')) {
        ap_the_title();

        return;
    }
    global $ap_post;
    $title = $ap_post instanceof AP_Post ? (string) $ap_post->post_title : '';
    echo merch_hub_marquee_esc($title);
}

function merch_hub_marquee_the_content(): void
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
    echo nl2br(merch_hub_marquee_esc($content), false);
}

function merch_hub_marquee_post_url(AP_Post $post): string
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

function merch_hub_marquee_post_date(AP_Post|int|null $post = null): string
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

function merch_hub_marquee_plain_text(string $html): string
{
    $html = preg_replace('/<(br|\/p|\/div|\/li|\/h[1-6]|\/blockquote)\b[^>]*>/i', ' ', $html) ?? $html;
    $plain = function_exists('ap_strip_all_tags') ? ap_strip_all_tags($html) : strip_tags($html);

    return trim(preg_replace('/\s+/u', ' ', $plain) ?? '');
}

/**
 * Card text. A manual excerpt wins; otherwise the opening of the body.
 * A password-protected post returns an empty string.
 */
function merch_hub_marquee_excerpt(int $words, ?AP_Post $post = null): string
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
    $plain = merch_hub_marquee_plain_text($text);
    if ($plain === '') {
        return '';
    }
    $parts = preg_split('/\s+/u', $plain, $words + 1) ?: [];
    if (count($parts) > $words) {
        return implode(' ', array_slice($parts, 0, $words)) . '…';
    }

    return implode(' ', $parts);
}

function merch_hub_marquee_featured_image(AP_Post $post): string
{
    if (!class_exists('AP_Post', false) || (int) $post->ID < 1) {
        return '';
    }
    try {
        $thumbId = AP_Post::getMeta((int) $post->ID, '_thumbnail_id', true);
    } catch (Throwable) {
        return '';
    }
    if ($thumbId === null || $thumbId === '' || (int) $thumbId < 1) {
        return '';
    }
    $id = (int) $thumbId;
    if (function_exists('ap_get_attachment_url')) {
        try {
            $url = (string) ap_get_attachment_url($id);
            if ($url !== '') {
                return $url;
            }
        } catch (Throwable) {
            // fall through
        }
    }
    if (class_exists('AP_Media', false)) {
        try {
            $url = AP_Media::getAttachmentUrl($id);

            return is_string($url) ? $url : '';
        } catch (Throwable) {
            return '';
        }
    }

    return '';
}

function merch_hub_marquee_image_alt(AP_Post $post, string $imageUrl): string
{
    if ($imageUrl === '') {
        return '';
    }
    $alt = '';
    if (class_exists('AP_Post', false)) {
        try {
            $thumbId = AP_Post::getMeta((int) $post->ID, '_thumbnail_id', true);
        } catch (Throwable) {
            $thumbId = null;
        }
        if ($thumbId !== null && (int) $thumbId > 0 && function_exists('ap_get_attachment_alt')) {
            try {
                $alt = trim((string) ap_get_attachment_alt((int) $thumbId));
            } catch (Throwable) {
                $alt = '';
            }
        }
    }

    return $alt !== '' ? $alt : trim((string) $post->post_title);
}

function merch_hub_marquee_primary_category(AP_Post $post): string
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
 * Safe iframe src for a YouTube, Vimeo, Spotify, or SoundCloud URL.
 * Anything else, including other hosts, becomes an empty string.
 */
function merch_hub_marquee_embed_src(string $url): string
{
    $url = trim(html_entity_decode($url, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    if ($url === '' || preg_match('#^https://#i', $url) !== 1) {
        return '';
    }
    $parts = parse_url($url);
    if (!is_array($parts) || empty($parts['host'])) {
        return '';
    }
    $host = strtolower((string) $parts['host']);
    $host = preg_replace('/^www\./', '', $host) ?? $host;
    $path = (string) ($parts['path'] ?? '/');

    if ($host === 'youtu.be') {
        $id = explode('/', trim($path, '/'))[0] ?? '';

        return merch_hub_marquee_youtube_embed($id);
    }
    if (in_array($host, ['youtube.com', 'youtube-nocookie.com', 'm.youtube.com'], true)) {
        if (!empty($parts['query'])) {
            parse_str((string) $parts['query'], $query);
            if (isset($query['v']) && is_string($query['v'])) {
                return merch_hub_marquee_youtube_embed($query['v']);
            }
        }
        if (preg_match('#/(?:embed|shorts|live)/([A-Za-z0-9_-]{11})(?:/|$)#', $path, $match) === 1) {
            return merch_hub_marquee_youtube_embed($match[1]);
        }
    }
    if ($host === 'vimeo.com' || $host === 'player.vimeo.com') {
        if (preg_match('#/(?:video/)?(\d{6,12})(?:/|$)#', $path, $match) === 1) {
            return 'https://player.vimeo.com/video/' . $match[1];
        }
    }
    if ($host === 'open.spotify.com') {
        if (preg_match('#/(episode|track|show|playlist|album)/([A-Za-z0-9]{10,32})#', $path, $match) === 1) {
            return 'https://open.spotify.com/embed/' . $match[1] . '/' . $match[2];
        }
    }
    if ($host === 'soundcloud.com' || $host === 'on.soundcloud.com') {
        $cleanPath = explode('?', $path, 2)[0];
        if ($cleanPath === '' || $cleanPath === '/') {
            return '';
        }
        $clean = 'https://' . $host . $cleanPath;

        return 'https://w.soundcloud.com/player/?url=' . rawurlencode($clean);
    }

    return '';
}

function merch_hub_marquee_youtube_embed(string $id): string
{
    if (preg_match('/^[A-Za-z0-9_-]{11}$/', $id) !== 1) {
        return '';
    }

    return 'https://www.youtube-nocookie.com/embed/' . $id;
}

/**
 * First whitelisted embed in a block of HTML or text.
 */
function merch_hub_marquee_find_embed(string $html): string
{
    if ($html === '' || preg_match_all('#https://[^\s"\'<>]+#i', $html, $matches) !== 1 && empty($matches[0])) {
        return '';
    }
    foreach ($matches[0] as $url) {
        $url = rtrim($url, ').,;');
        $src = merch_hub_marquee_embed_src($url);
        if ($src !== '') {
            return $src;
        }
    }

    return '';
}

/**
 * Card fields for one post. A password-protected post omits body and excerpt.
 *
 * @return array<string, mixed>
 */
function merch_hub_marquee_item_from_post(AP_Post $post, int $index): array
{
    $category = merch_hub_marquee_primary_category($post);
    $image = merch_hub_marquee_featured_image($post);
    $passwordProtected = $post->isPasswordProtected();

    return [
        'id' => (int) $post->ID,
        'title' => (string) $post->post_title,
        'url' => merch_hub_marquee_post_url($post),
        'excerpt' => $passwordProtected ? '' : merch_hub_marquee_excerpt(26, $post),
        'date' => merch_hub_marquee_post_date($post),
        'image' => $image,
        'alt' => merch_hub_marquee_image_alt($post, $image),
        'kicker' => $category !== '' ? $category : ($index === 0 ? 'Latest' : 'Featured'),
        'content' => $passwordProtected ? '' : (string) $post->post_content,
        'plate' => abs((int) $post->ID) % 6,
        'index' => $index,
    ];
}

/**
 * @return list<array<string, mixed>>
 */
function merch_hub_marquee_collect_items(): array
{
    if (!function_exists('ap_have_posts') || !ap_have_posts()) {
        return [];
    }
    $items = [];
    $index = 0;
    while (ap_have_posts()) {
        ap_the_post();
        $post = $GLOBALS['ap_post'] ?? null;
        if (!$post instanceof AP_Post) {
            continue;
        }
        $items[] = merch_hub_marquee_item_from_post($post, $index);
        $index++;
    }

    return $items;
}

/**
 * @param list<AP_Post> $posts
 *
 * @return list<array<string, mixed>>
 */
function merch_hub_marquee_items_from_posts(array $posts): array
{
    $items = [];
    $index = 0;
    foreach ($posts as $post) {
        if (!$post instanceof AP_Post) {
            continue;
        }
        $items[] = merch_hub_marquee_item_from_post($post, $index);
        $index++;
    }

    return $items;
}

/**
 * @return list<AP_Post>
 */
function merch_hub_marquee_recent_posts(int $limit = 7): array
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
 * Hero for the front page. Filter `merch_hub_marquee_hero`.
 *
 * @param list<array<string, mixed>> $items
 *
 * @return array{
 *   kicker: string,
 *   title: string,
 *   dek: string,
 *   button_label: string,
 *   button_url: string,
 *   embed_url: string,
 *   date: string
 * }
 */
function merch_hub_marquee_hero(array $items = []): array
{
    $first = $items[0] ?? null;
    $title = 'The marquee is lit.';
    $dek = merch_hub_marquee_audience_line();
    $url = '';
    $date = '';
    $kicker = 'Marquee';
    $embed = '';
    if (is_array($first)) {
        $candidate = trim((string) ($first['title'] ?? ''));
        if ($candidate !== '') {
            $title = $candidate;
        }
        $excerpt = trim((string) ($first['excerpt'] ?? ''));
        if ($excerpt !== '') {
            $dek = $excerpt;
        }
        $url = (string) ($first['url'] ?? '');
        $date = (string) ($first['date'] ?? '');
        $itemKicker = trim((string) ($first['kicker'] ?? ''));
        $kicker = $itemKicker !== '' ? $itemKicker : 'Latest';
        $embed = merch_hub_marquee_find_embed((string) ($first['content'] ?? ''));
    }

    $description = merch_hub_marquee_site_description();
    if (!is_array($first) && $description !== '') {
        $dek = $description;
    }

    $data = merch_hub_marquee_filter_map('merch_hub_marquee_hero', [
        'kicker' => $kicker,
        'title' => $title,
        'dek' => $dek,
        'button_label' => $embed !== '' ? 'Open episode' : 'Play',
        'button_url' => $url,
        'embed_url' => $embed,
        'date' => $date,
    ]);
    $embedUrl = merch_hub_marquee_embed_src((string) ($data['embed_url'] ?? ''));

    return [
        'kicker' => trim((string) ($data['kicker'] ?? $kicker)),
        'title' => trim((string) ($data['title'] ?? $title)),
        'dek' => trim((string) ($data['dek'] ?? $dek)),
        'button_label' => trim((string) ($data['button_label'] ?? 'Play')),
        'button_url' => trim((string) ($data['button_url'] ?? '')),
        'embed_url' => $embedUrl,
        'date' => trim((string) ($data['date'] ?? '')),
    ];
}

/**
 * Social links. Filter `merch_hub_marquee_social` with a `links` list of
 * label/url pairs. Empty until a site sets them.
 *
 * @return list<array{label: string, url: string}>
 */
function merch_hub_marquee_social_links(): array
{
    $data = merch_hub_marquee_filter_map('merch_hub_marquee_social', [
        'links' => [],
    ]);
    $links = $data['links'] ?? [];
    if (!is_array($links)) {
        return [];
    }
    $out = [];
    foreach ($links as $link) {
        if (!is_array($link)) {
            continue;
        }
        $label = trim((string) ($link['label'] ?? ''));
        $url = trim((string) ($link['url'] ?? ''));
        if ($label === '' || $url === '') {
            continue;
        }
        $out[] = ['label' => $label, 'url' => $url];
    }

    return $out;
}

function merch_hub_marquee_the_social(): void
{
    $links = merch_hub_marquee_social_links();
    if ($links === []) {
        return;
    }
    echo '<nav class="marquee-social" id="marquee-social" aria-label="Social links">';
    foreach ($links as $link) {
        echo '<a class="marquee-social__link" href="' . merch_hub_marquee_esc_url($link['url']) . '">'
            . merch_hub_marquee_esc($link['label']) . '</a>';
    }
    echo '</nav>';
}

/**
 * @return array{kicker: string, title: string}
 */
function merch_hub_marquee_archive_heading(): array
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
        $name = $slug !== '' ? ucwords(str_replace('-', ' ', $slug)) : 'Series';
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

        return ['kicker' => 'Series', 'title' => $name];
    }
    if ($q->is_tag) {
        $tag = trim((string) $q->get('tag', ''));

        return ['kicker' => 'Tag', 'title' => $tag !== '' ? $tag : 'Tag'];
    }
    if ($q->is_author) {
        $author = trim((string) $q->get('author_name', ''));

        return ['kicker' => 'Creator', 'title' => $author !== '' ? $author : 'Creator'];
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

function merch_hub_marquee_the_posts_pagination(?AP_Query $query = null): void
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
    $home = merch_hub_marquee_home_url('/');

    echo '<nav class="ap-pagination" aria-label="Episodes pagination">';
    if ($current > 1) {
        $prev = $current - 1;
        $url = $prev <= 1 ? $home : rtrim($home, '/') . '/page/' . $prev . '/';
        echo '<a href="' . merch_hub_marquee_esc_url($url) . '" rel="prev">Previous</a>';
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
        echo '<a href="' . merch_hub_marquee_esc_url($url) . '">' . $i . '</a>';
    }

    if ($current < $total) {
        $url = rtrim($home, '/') . '/page/' . ($current + 1) . '/';
        echo '<a href="' . merch_hub_marquee_esc_url($url) . '" rel="next">Next</a>';
    } else {
        echo '<span class="disabled" aria-disabled="true">Next</span>';
    }
    echo '</nav>';
}

function merch_hub_marquee_read_option(string $name, string $default = '', ?AP_DB $db = null): string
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

function merch_hub_marquee_write_option(string $name, string $value, ?AP_DB $db = null): bool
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
function merch_hub_marquee_admin_path_url(string $file, array $query = [], ?AP_DB $db = null): string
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
        $site = merch_hub_marquee_read_option('siteurl', '', $db);
        if ($site === '') {
            $site = merch_hub_marquee_read_option('home', '', $db);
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

function merch_hub_marquee_is_user_logged_in(?AP_DB $db = null): bool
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

function merch_hub_marquee_users_can_register(?AP_DB $db = null): bool
{
    if (function_exists('ap_users_can_register')) {
        try {
            return ap_users_can_register($db);
        } catch (Throwable) {
            // fall through
        }
    }
    $raw = merch_hub_marquee_read_option('users_can_register', '0', $db);

    return $raw === '1' || $raw === 'true' || $raw === 'yes' || $raw === 'on';
}

/**
 * @return array{login_url: string, register_url: string, can_register: bool}|null
 */
function merch_hub_marquee_get_guest_auth_links(?AP_DB $db = null): ?array
{
    if (merch_hub_marquee_is_user_logged_in($db)) {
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
        $loginUrl = merch_hub_marquee_admin_path_url('login.php', [], $db);
    }

    $canRegister = merch_hub_marquee_users_can_register($db);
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
            $registerUrl = merch_hub_marquee_admin_path_url('login.php', ['action' => 'register'], $db);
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
function merch_hub_marquee_get_account_indicator(?AP_DB $db = null): ?array
{
    if (!merch_hub_marquee_is_user_logged_in($db) || !function_exists('ap_get_current_user')) {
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

    $logoutBase = merch_hub_marquee_admin_path_url('login.php', ['action' => 'logout'], $db);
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
        'profile_url' => merch_hub_marquee_admin_path_url('profile.php', [], $db),
        'logout_url' => $logoutUrl,
    ];
}

function merch_hub_marquee_the_account_indicator(?AP_DB $db = null): void
{
    $info = merch_hub_marquee_get_account_indicator($db);
    if ($info !== null) {
        echo '<div class="site-account site-account--user" role="navigation" aria-label="Account">';
        if ($info['profile_url'] !== '') {
            echo '<a class="site-account__name" href="' . merch_hub_marquee_esc_url($info['profile_url']) . '">'
                . merch_hub_marquee_esc($info['display_name']) . '</a>';
        } else {
            echo merch_hub_marquee_esc($info['display_name']);
        }
        if ($info['logout_url'] !== '') {
            echo '<a class="site-account__logout" href="' . merch_hub_marquee_esc_url($info['logout_url']) . '">Log out</a>';
        }
        echo '</div>';

        return;
    }

    $guest = merch_hub_marquee_get_guest_auth_links($db);
    if ($guest === null) {
        return;
    }

    echo '<div class="site-account site-account--guest" role="navigation" aria-label="Account">';
    if ($guest['login_url'] !== '') {
        echo '<a class="site-account__login" href="' . merch_hub_marquee_esc_url($guest['login_url']) . '">Log in</a>';
    }
    if ($guest['can_register'] && $guest['register_url'] !== '') {
        echo '<a class="site-account__register" href="' . merch_hub_marquee_esc_url($guest['register_url']) . '">Register</a>';
    }
    echo '</div>';
}

/**
 * @param array<string, mixed> $data
 *
 * @return array<string, mixed>
 */
function merch_hub_marquee_filter_map(string $hook, array $data): array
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

function merch_hub_marquee_published_page_url(string $slug, ?AP_DB $db = null): string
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
 * Newsletter target: a page, else the feed, else the admin mailbox.
 */
function merch_hub_marquee_default_newsletter_url(?AP_DB $db = null): string
{
    foreach (['newsletter', 'subscribe'] as $slug) {
        $page = merch_hub_marquee_published_page_url($slug, $db);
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
    $email = merch_hub_marquee_read_option('admin_email', '', $db);
    if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return 'mailto:' . $email;
    }

    return '';
}

/**
 * Newsletter box. Filter `merch_hub_marquee_newsletter`.
 *
 * @return array{kicker: string, title: string, lead: string, button_label: string, button_url: string}
 */
function merch_hub_marquee_newsletter(): array
{
    $data = merch_hub_marquee_filter_map('merch_hub_marquee_newsletter', [
        'kicker' => 'Newsletter',
        'title' => 'New episodes and drops.',
        'lead' => 'One note when something new is out. For YouTubers, streamers, podcasters, and musicians.',
        'button_label' => 'Subscribe',
        'button_url' => '',
    ]);
    $url = trim((string) ($data['button_url'] ?? ''));
    if ($url === '') {
        $url = merch_hub_marquee_default_newsletter_url();
    }

    return [
        'kicker' => (string) ($data['kicker'] ?? 'Newsletter'),
        'title' => (string) ($data['title'] ?? 'New episodes and drops.'),
        'lead' => (string) ($data['lead'] ?? ''),
        'button_label' => (string) ($data['button_label'] ?? 'Subscribe'),
        'button_url' => $url,
    ];
}

function merch_hub_marquee_the_newsletter(): void
{
    if (function_exists('ap_is_active_sidebar') && ap_is_active_sidebar('sidebar-newsletter')) {
        echo '<div class="marquee-newsletter marquee-newsletter--widgets" id="marquee-newsletter">';
        if (function_exists('ap_dynamic_sidebar')) {
            ap_dynamic_sidebar('sidebar-newsletter');
        } elseif (class_exists('AP_Widgets', false)) {
            AP_Widgets::dynamicSidebar('sidebar-newsletter');
        }
        echo '</div>';

        return;
    }

    $card = merch_hub_marquee_newsletter();
    echo '<section class="marquee-newsletter" id="marquee-newsletter" aria-labelledby="marquee-newsletter-title">';
    if ($card['kicker'] !== '') {
        echo '<p class="marquee-kicker">' . merch_hub_marquee_esc($card['kicker']) . '</p>';
    }
    echo '<h2 id="marquee-newsletter-title">' . merch_hub_marquee_esc($card['title']) . '</h2>';
    if ($card['lead'] !== '') {
        echo '<p>' . merch_hub_marquee_esc($card['lead']) . '</p>';
    }
    if ($card['button_url'] !== '' && $card['button_label'] !== '') {
        echo '<a class="marquee-newsletter__btn" href="' . merch_hub_marquee_esc_url($card['button_url']) . '">'
            . merch_hub_marquee_esc($card['button_label']) . '</a>';
    }
    echo '</section>';
}

/**
 * @return list<array{name: string, forums: list<array<string, mixed>>}>
 */
function merch_hub_marquee_get_forum_index_data(): array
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
        $filtered = ap_apply_filters('merch_hub_marquee_forum_index_data', $data);
        if (is_array($filtered)) {
            $data = $filtered;
        }
    }

    return array_values($data);
}

/**
 * @return list<array<string, mixed>>
 */
function merch_hub_marquee_get_forum_topics_data(int $forumId = 0): array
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
        $filtered = ap_apply_filters('merch_hub_marquee_forum_topics_data', $data, $forumId);
        if (is_array($filtered)) {
            $data = $filtered;
        }
    }

    return array_values($data);
}

/**
 * @return list<array<string, mixed>>
 */
function merch_hub_marquee_get_topic_posts_data(int $topicId = 0): array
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
        $filtered = ap_apply_filters('merch_hub_marquee_topic_posts_data', $data, $topicId);
        if (is_array($filtered)) {
            $data = $filtered;
        }
    }

    return array_values($data);
}

/**
 * @return array{type: string, message: string}|null
 */
function merch_hub_marquee_get_forum_notice(): ?array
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
function merch_hub_marquee_get_forum_search_data(): array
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

function merch_hub_marquee_forum_search_url(string $query = ''): string
{
    if (function_exists('ap_forum_search_url')) {
        return ap_forum_search_url($query);
    }
    if (class_exists('AP_Forum', false)) {
        return AP_Forum::searchUrl($query);
    }

    return merch_hub_marquee_home_url('/forums/search/');
}
