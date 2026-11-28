<?php

/**
 * ACP Galleries screen: list, edit, settings.
 *
 * @package AP_Gallery
 */

declare(strict_types=1);

if (!defined('AP_ABSPATH')) {
    exit;
}

function apg_render_admin(): void
{
    if (!apg_user_can()) {
        echo '<div class="ap-wrap"><p>You do not have permission to manage galleries.</p></div>';

        return;
    }
    apg_admin_handle_post();
    $view = apg_req_str($_GET, 'view', 'list');
    if ($view === 'edit' || $view === 'new') {
        apg_admin_edit_screen();

        return;
    }
    if ($view === 'settings') {
        apg_admin_settings_screen();

        return;
    }
    apg_admin_list_screen();
}

function apg_admin_assets(): void
{
    $css = apg_plugin_asset('assets/css/ap-gallery-admin.css');
    $js = apg_plugin_asset('assets/js/ap-gallery-admin.js');
    echo '<link rel="stylesheet" href="' . apg_esc_url($css) . '?v=' . apg_esc_attr(APG_VERSION) . '">';
    echo '<script src="' . apg_esc_url($js) . '?v=' . apg_esc_attr(APG_VERSION) . '" defer></script>';
}

function apg_admin_handle_post(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        return;
    }
    if (!apg_user_can()) {
        return;
    }
    $action = apg_req_str($_POST, 'apg_action', '');
    if ($action === '') {
        return;
    }
    $nonceAction = match ($action) {
        'save_settings' => 'apg_save_settings',
        'delete' => 'apg_delete_album',
        default => 'apg_save_album',
    };
    if (!function_exists('ap_check_request_nonce') || !ap_check_request_nonce($_POST, $nonceAction)) {
        return;
    }
    if ($action === 'save_settings') {
        apg_admin_save_settings();

        return;
    }
    if ($action === 'delete') {
        apg_admin_delete_album();

        return;
    }
    if ($action === 'save' || $action === 'create') {
        apg_admin_save_album();
    }
}

function apg_admin_save_settings(): void
{
    $defaults = apg_default_settings();
    $interval = max(1, min(60, (int) apg_req_str($_POST, 'interval', '5')));
    $strip = apg_req_str($_POST, 'filmstrip', 'md');
    if ($strip !== 'sm' && $strip !== 'md') {
        $strip = 'md';
    }
    $base = apg_sanitize_base(apg_req_str($_POST, 'base', 'gallery'));
    $sitemap = apg_req_str($_POST, 'sitemap') === '1' ? '1' : '0';
    $data = [
        'interval' => $interval,
        'filmstrip' => $strip,
        'base' => $base,
        'sitemap' => $sitemap,
    ] + $defaults;
    if (function_exists('ap_update_option')) {
        ap_update_option(APG_OPTION, $data);
    }
    if (function_exists('ap_flush_rewrite_rules')) {
        ap_flush_rewrite_rules();
    }
    apg_admin_redirect(['view' => 'settings', 'message' => 'settings_saved']);
}

function apg_admin_delete_album(): void
{
    $id = (int) apg_req_str($_POST, 'album_id', '0');
    if ($id < 1 || !class_exists('AP_Post', false)) {
        apg_admin_redirect(['message' => 'missing']);

        return;
    }
    $album = AP_Post::get($id);
    if (!$album instanceof AP_Post || $album->post_type !== APG_TYPE) {
        apg_admin_redirect(['message' => 'missing']);

        return;
    }
    AP_Post::update($id, ['post_status' => 'trash']);
    apg_admin_redirect(['message' => 'deleted']);
}

function apg_admin_save_album(): void
{
    if (!class_exists('AP_Post', false)) {
        return;
    }
    $id = (int) apg_req_str($_POST, 'album_id', '0');
    $title = function_exists('ap_sanitize_text_field')
        ? ap_sanitize_text_field(apg_req_str($_POST, 'post_title', ''))
        : trim(strip_tags(apg_req_str($_POST, 'post_title', '')));
    $slug = apg_clean_slug(apg_req_str($_POST, 'post_name', ''));
    $excerpt = function_exists('ap_sanitize_textarea_field')
        ? ap_sanitize_textarea_field(apg_req_str($_POST, 'post_excerpt', ''))
        : trim(strip_tags(apg_req_str($_POST, 'post_excerpt', '')));
    $status = apg_req_str($_POST, 'post_status', 'publish');
    if ($status !== 'draft') {
        $status = 'publish';
    }
    $parent = (int) apg_req_str($_POST, 'post_parent', '0');
    $interval = max(1, min(60, (int) apg_req_str($_POST, 'interval', '5')));
    $layout = apg_req_str($_POST, 'layout', 'grid');
    if (!in_array($layout, ['grid', 'justified', 'slideshow'], true)) {
        $layout = 'grid';
    }
    $cover = (int) apg_req_str($_POST, 'cover_id', '0');
    $orderRaw = apg_req_str($_POST, 'item_order', '');
    $captions = is_array($_POST['caption'] ?? null) ? $_POST['caption'] : [];
    $addIds = is_array($_POST['add_ids'] ?? null) ? $_POST['add_ids'] : [];

    $order = [];
    foreach (explode(',', $orderRaw) as $part) {
        $n = (int) trim($part);
        if ($n > 0) {
            $order[] = $n;
        }
    }
    foreach ($addIds as $add) {
        if (!is_scalar($add)) {
            continue;
        }
        $n = (int) $add;
        if ($n > 0 && !in_array($n, $order, true)) {
            $order[] = $n;
        }
    }
    $items = [];
    foreach ($order as $attId) {
        $cap = '';
        if (isset($captions[$attId]) && is_scalar($captions[$attId])) {
            $cap = function_exists('ap_sanitize_text_field')
                ? ap_sanitize_text_field((string) $captions[$attId])
                : trim(strip_tags((string) $captions[$attId]));
        }
        $items[] = ['id' => $attId, 'caption' => $cap];
    }

    $data = [
        'post_type' => APG_TYPE,
        'post_title' => $title !== '' ? $title : 'Untitled album',
        'post_excerpt' => $excerpt,
        'post_status' => $status,
        'post_parent' => $parent,
        'post_content' => '',
        'comment_status' => 'closed',
    ];
    if ($slug !== '') {
        $data['post_name'] = $slug;
    }
    if ($id > 0) {
        $existing = AP_Post::get($id);
        if (!$existing instanceof AP_Post || $existing->post_type !== APG_TYPE) {
            apg_admin_redirect(['message' => 'missing']);

            return;
        }
        AP_Post::update($id, $data);
    } else {
        $data['post_author'] = function_exists('ap_get_current_user_id') ? ap_get_current_user_id() : 0;
        $id = AP_Post::insert($data);
    }
    if ($id < 1) {
        apg_admin_redirect(['message' => 'error']);

        return;
    }
    apg_set_meta($id, APG_META_ITEMS, apg_encode_items($items));
    apg_set_meta($id, APG_META_INTERVAL, (string) $interval);
    apg_set_meta($id, APG_META_LAYOUT, $layout);
    if ($cover > 0) {
        apg_set_meta($id, '_thumbnail_id', (string) $cover);
    } elseif (apg_req_str($_POST, 'cover_id', '') !== '' && (int) apg_req_str($_POST, 'cover_id', '0') === 0) {
        if (function_exists('ap_delete_post_meta')) {
            ap_delete_post_meta($id, '_thumbnail_id');
        }
    }
    apg_admin_redirect(['view' => 'edit', 'album' => $id, 'message' => 'saved']);
}

function apg_admin_redirect(array $query): void
{
    foreach ($query as $k => $v) {
        $_GET[(string) $k] = $v;
    }
    $url = apg_admin_url($query);
    if (!headers_sent()) {
        header('Location: ' . $url, true, 302);
        exit;
    }
    // Output already started (for example the PHP built-in server in the
    // harness): keep rendering this request so the "Settings saved." notice
    // still appears.
}

function apg_admin_notice(): void
{
    $msg = apg_req_str($_GET, 'message', '');
    if ($msg === '') {
        return;
    }
    $text = match ($msg) {
        'saved' => 'Saved.',
        'settings_saved' => 'Settings saved.',
        'deleted' => 'Album moved to trash. Attachments were not deleted.',
        'missing' => 'Album not found.',
        'error' => 'Could not save the album.',
        default => '',
    };
    if ($text === '') {
        return;
    }
    echo '<div class="notice notice-success"><p>' . apg_esc($text) . '</p></div>';
}

function apg_admin_nav(string $current): void
{
    $list = apg_admin_url(['view' => 'list']);
    $new = apg_admin_url(['view' => 'new']);
    $set = apg_admin_url(['view' => 'settings']);
    echo '<p class="apg-admin-nav">';
    echo '<a href="' . apg_esc_url($list) . '"' . ($current === 'list' ? ' aria-current="page"' : '') . '>Albums</a>';
    echo ' · <a href="' . apg_esc_url($new) . '"' . ($current === 'new' ? ' aria-current="page"' : '') . '>New album</a>';
    echo ' · <a href="' . apg_esc_url($set) . '"' . ($current === 'settings' ? ' aria-current="page"' : '') . '>Settings</a>';
    echo '</p>';
}

function apg_admin_list_screen(): void
{
    apg_admin_assets();
    $search = trim(apg_req_str($_GET, 's', ''));
    $parent = isset($_GET['parent']) && is_scalar($_GET['parent']) ? (int) $_GET['parent'] : null;
    $args = [
        's' => $search,
        'limit' => 50,
        'orderby' => 'post_title',
        'order' => 'ASC',
        'post_status' => ['publish', 'draft'],
    ];
    if ($parent !== null && $parent >= 0 && isset($_GET['parent'])) {
        $args['post_parent'] = $parent;
    }
    $albums = apg_query_albums($args);
    $parents = apg_album_parent_choices();
    echo '<div class="ap-wrap apg-admin">';
    echo '<h1>Galleries</h1>';
    apg_admin_nav('list');
    apg_admin_notice();
    echo '<form method="get" action="' . apg_esc_url(apg_admin_url()) . '" class="apg-admin-filters">';
    echo '<input type="hidden" name="page" value="ap-gallery">';
    echo '<label class="screen-reader-text" for="apg-s">Search albums</label>';
    echo '<input type="search" id="apg-s" name="s" value="' . apg_esc_attr($search) . '" placeholder="Search albums">';
    echo '<label for="apg-parent">Parent</label>';
    echo '<select id="apg-parent" name="parent"><option value="">Any</option><option value="0"'
        . ((apg_req_str($_GET, 'parent', '-') === '0') ? ' selected' : '')
        . '>Top-level</option>';
    foreach ($parents as $row) {
        $sel = (isset($_GET['parent']) && (int) $_GET['parent'] === $row['id']) ? ' selected' : '';
        echo '<option value="' . (int) $row['id'] . '"' . $sel . '>'
            . apg_esc(str_repeat('- ', $row['depth']) . $row['title']) . '</option>';
    }
    echo '</select><button type="submit" class="button">Filter</button></form>';
    echo '<table class="widefat striped apg-admin-table"><thead><tr>';
    echo '<th>Cover</th><th>Album</th><th>Images</th><th>Status</th><th></th>';
    echo '</tr></thead><tbody>';
    if ($albums === []) {
        echo '<tr><td colspan="5">No albums yet. <a href="'
            . apg_esc_url(apg_admin_url(['view' => 'new'])) . '">Create one</a>.</td></tr>';
    }
    foreach ($albums as $album) {
        $edit = apg_admin_url(['view' => 'edit', 'album' => (int) $album->ID]);
        $count = apg_item_count($album);
        $coverId = apg_cover_id($album);
        $thumb = $coverId > 0 ? apg_image_url($coverId, 'thumbnail') : '';
        echo '<tr>';
        echo '<td class="apg-admin-cover">';
        if ($thumb !== '') {
            echo '<img src="' . apg_esc_url($thumb) . '" alt="">';
        } else {
            echo '<span class="apg-admin-cover-empty">-</span>';
        }
        echo '</td>';
        echo '<td><a href="' . apg_esc_url($edit) . '"><strong>'
            . apg_esc((string) $album->post_title) . '</strong></a>';
        echo '<div class="apg-admin-slug">' . apg_esc((string) $album->post_name) . '</div></td>';
        echo '<td>' . (int) $count . '</td>';
        echo '<td>' . apg_esc((string) $album->post_status) . '</td>';
        echo '<td><a href="' . apg_esc_url($edit) . '">Edit</a></td>';
        echo '</tr>';
    }
    echo '</tbody></table></div>';
}

function apg_admin_settings_screen(): void
{
    apg_admin_assets();
    $s = apg_settings();
    echo '<div class="ap-wrap apg-admin">';
    echo '<h1>Gallery settings</h1>';
    apg_admin_nav('settings');
    apg_admin_notice();
    echo '<form method="post" action="' . apg_esc_url(apg_admin_url(['view' => 'settings'])) . '">';
    echo '<input type="hidden" name="apg_action" value="save_settings">';
    if (function_exists('ap_nonce_field')) {
        echo ap_nonce_field('apg_save_settings');
    }
    echo '<table class="form-table"><tr><th><label for="apg-interval">Default interval (seconds)</label></th>';
    echo '<td><input type="number" id="apg-interval" name="interval" min="1" max="60" value="'
        . (int) AP_Gallery_Kit::old('interval', (string) $s['interval']) . '"></td></tr>';
    echo '<tr><th><label for="apg-strip">Film-strip size</label></th><td>';
    echo '<select id="apg-strip" name="filmstrip">';
    echo '<option value="sm"' . ($s['filmstrip'] === 'sm' ? ' selected' : '') . '>Small</option>';
    echo '<option value="md"' . ($s['filmstrip'] === 'md' ? ' selected' : '') . '>Medium</option>';
    echo '</select></td></tr>';
    echo '<tr><th><label for="apg-base">Public base path</label></th>';
    echo '<td><input type="text" id="apg-base" name="base" value="' . apg_esc_attr($s['base'])
        . '"> <p class="description">Pretty URL prefix, default <code>gallery</code>. Plain permalinks use <code>?ap_gallery=</code>.</p></td></tr>';
    echo '<tr><th>Sitemap</th><td>';
    echo '<label><input type="checkbox" name="sitemap" value="1"'
        . ($s['sitemap'] === '1' ? ' checked' : '') . '> Include in sitemap</label>';
    echo '<p class="description">Stored for when core sitemap providers accept custom lists. Core currently only emits posts/pages/forums.</p>';
    echo '</td></tr></table>';
    echo '<p><button type="submit" class="button button-primary">Save settings</button></p>';
    echo '</form></div>';
}

function apg_admin_edit_screen(): void
{
    apg_admin_assets();
    $id = (int) apg_req_str($_GET, 'album', '0');
    $album = $id > 0 && class_exists('AP_Post', false) ? AP_Post::get($id) : null;
    if ($id > 0 && (!$album instanceof AP_Post || $album->post_type !== APG_TYPE)) {
        echo '<div class="ap-wrap"><p>Album not found.</p></div>';

        return;
    }
    $isNew = $album === null;
    $title = $album ? (string) $album->post_title : '';
    $slug = $album ? (string) $album->post_name : '';
    $excerpt = $album ? (string) $album->post_excerpt : '';
    $status = $album ? (string) $album->post_status : 'publish';
    $parent = $album ? (int) $album->post_parent : 0;
    $interval = $album ? (int) apg_meta($id, APG_META_INTERVAL, (string) apg_settings()['interval']) : apg_settings()['interval'];
    $layout = $album ? apg_meta($id, APG_META_LAYOUT, 'grid') : 'grid';
    $cover = $album ? (int) apg_meta($id, '_thumbnail_id', '0') : 0;
    $rawItems = $album ? apg_decode_items(apg_meta($id, APG_META_ITEMS, '[]')) : [];
    $hydrated = apg_hydrate_items($rawItems);
    $libPage = max(1, (int) apg_req_str($_GET, 'lib_page', '1'));
    $libSearch = trim(apg_req_str($_GET, 'lib_s', ''));
    $library = apg_admin_library($libSearch, $libPage, 40);
    $parents = apg_album_parent_choices($id);
    $order = [];
    foreach ($hydrated as $item) {
        $order[] = $item['id'];
    }

    echo '<div class="ap-wrap apg-admin">';
    echo '<h1>' . ($isNew ? 'New album' : 'Edit album') . '</h1>';
    apg_admin_nav($isNew ? 'new' : 'edit');
    apg_admin_notice();
    echo '<form method="post" action="' . apg_esc_url(apg_admin_url(['view' => $isNew ? 'new' : 'edit', 'album' => $id])) . '" class="apg-edit">';
    echo '<input type="hidden" name="apg_action" value="' . ($isNew ? 'create' : 'save') . '">';
    echo '<input type="hidden" name="album_id" value="' . (int) $id . '">';
    if (function_exists('ap_nonce_field')) {
        echo ap_nonce_field('apg_save_album');
    }
    echo '<p><label for="apg-title">Title</label><br>';
    echo '<input type="text" class="large-text" id="apg-title" name="post_title" value="'
        . apg_esc_attr($title) . '" required></p>';
    echo '<p><label for="apg-slug">Slug</label><br>';
    echo '<input type="text" id="apg-slug" name="post_name" value="' . apg_esc_attr($slug) . '"></p>';
    echo '<p><label for="apg-parent">Parent album</label><br><select id="apg-parent" name="post_parent">';
    echo '<option value="0">- None (top-level) -</option>';
    foreach ($parents as $row) {
        $sel = $parent === $row['id'] ? ' selected' : '';
        echo '<option value="' . (int) $row['id'] . '"' . $sel . '>'
            . apg_esc(str_repeat('- ', $row['depth']) . $row['title']) . '</option>';
    }
    echo '</select></p>';
    echo '<p><label for="apg-excerpt">Description</label><br>';
    echo '<textarea id="apg-excerpt" name="post_excerpt" rows="3" class="large-text">'
        . apg_esc($excerpt) . '</textarea></p>';
    echo '<p><label for="apg-status">Status</label> ';
    echo '<select id="apg-status" name="post_status">';
    echo '<option value="publish"' . ($status === 'publish' ? ' selected' : '') . '>Published</option>';
    echo '<option value="draft"' . ($status === 'draft' ? ' selected' : '') . '>Draft</option>';
    echo '</select></p>';
    echo '<p><label for="apg-interval">Interval (seconds)</label> ';
    echo '<input type="number" id="apg-interval" name="interval" min="1" max="60" value="' . (int) $interval . '"></p>';
    echo '<p><label for="apg-layout">Default display</label> ';
    echo '<select id="apg-layout" name="layout">';
    foreach (['grid' => 'Grid', 'justified' => 'Justified', 'slideshow' => 'Slideshow'] as $k => $lab) {
        echo '<option value="' . apg_esc_attr($k) . '"' . ($layout === $k ? ' selected' : '') . '>'
            . apg_esc($lab) . '</option>';
    }
    echo '</select></p>';
    echo '<p><label for="apg-cover">Cover attachment ID</label> ';
    echo '<input type="number" id="apg-cover" name="cover_id" min="0" value="' . (int) $cover . '">';
    echo '<span class="description"> 0 = first image. Removing an item does not delete the file.</span></p>';

    echo '<h2>Images</h2>';
    echo '<p class="description">Drag to reorder. Caption override falls back to the attachment caption/title. Remove drops the image from this album only.</p>';
    echo '<input type="hidden" name="item_order" id="apg-item-order" value="' . apg_esc_attr(implode(',', $order)) . '">';
    echo '<ul class="apg-tray" id="apg-tray">';
    foreach ($hydrated as $item) {
        $cap = '';
        foreach ($rawItems as $raw) {
            if ((int) $raw['id'] === $item['id']) {
                $cap = (string) $raw['caption'];
                break;
            }
        }
        echo '<li class="apg-tray__item" draggable="true" data-id="' . (int) $item['id'] . '">';
        echo '<img src="' . apg_esc_url($item['thumb']) . '" alt="">';
        echo '<div><span class="apg-tray__id">#' . (int) $item['id'] . '</span>';
        echo '<input type="text" name="caption[' . (int) $item['id'] . ']" value="'
            . apg_esc_attr($cap) . '" placeholder="' . apg_esc_attr($item['caption']) . '">';
        echo '</div>';
        echo '<button type="button" class="button apg-tray__remove" data-remove="' . (int) $item['id'] . '">Remove</button>';
        echo '</li>';
    }
    echo '</ul>';

    echo '<h2>Add from media library</h2>';
    echo '<p class="description">Batch from Media, then tick images here. This picker does not upload: use Media → Add New.</p>';
    // The search is a GET form, and HTML does not allow a form inside a form (browsers drop the
    // inner start tag, which orphans the checkboxes and Save button below). The controls sit here
    // and belong to the separate GET form emitted after the album form, through form="".
    echo '<p class="apg-lib-search">';
    echo '<label class="screen-reader-text" for="apg-lib-s">Search library</label>';
    echo '<input type="search" id="apg-lib-s" name="lib_s" form="apg-lib-search" value="'
        . apg_esc_attr($libSearch) . '" placeholder="Search library"> ';
    echo '<button type="submit" class="button" form="apg-lib-search">Search library</button></p>';
    echo '<div class="apg-lib">';
    foreach ($library['items'] as $att) {
        $tid = (int) $att['id'];
        $checked = in_array($tid, $order, true) ? ' disabled' : '';
        echo '<label class="apg-lib__cell">';
        echo '<input type="checkbox" name="add_ids[]" value="' . $tid . '"' . $checked . '>';
        echo '<img src="' . apg_esc_url($att['thumb']) . '" alt="' . apg_esc_attr($att['title']) . '">';
        echo '<span>' . apg_esc($att['title']) . '</span>';
        echo '</label>';
    }
    if ($library['items'] === []) {
        echo '<p>No images in the library yet. Upload them under Media first.</p>';
    }
    echo '</div>';
    if ($library['pages'] > 1) {
        echo '<p class="apg-admin-lib-pager">Library page: ';
        for ($i = 1; $i <= $library['pages']; $i++) {
            $u = apg_admin_url([
                'view' => $isNew ? 'new' : 'edit',
                'album' => $id,
                'lib_page' => $i,
                'lib_s' => $libSearch,
            ]);
            echo $i === $libPage
                ? '<strong>' . $i . '</strong> '
                : '<a href="' . apg_esc_url($u) . '">' . $i . '</a> ';
        }
        echo '</p>';
    }
    echo '<p><button type="submit" class="button button-primary">Save album</button></p>';
    echo '</form>';

    // Owner of the library search controls above (kept outside the album form).
    echo '<form method="get" id="apg-lib-search" action="' . apg_esc_url(apg_admin_url()) . '">';
    echo '<input type="hidden" name="page" value="ap-gallery">';
    echo '<input type="hidden" name="view" value="' . ($isNew ? 'new' : 'edit') . '">';
    echo '<input type="hidden" name="album" value="' . (int) $id . '">';
    echo '</form>';


    if (!$isNew) {
        echo '<form method="post" action="' . apg_esc_url(apg_admin_url()) . '" onsubmit="return confirm(\'Trash this album? Images stay in the media library.\');">';
        echo '<input type="hidden" name="apg_action" value="delete">';
        echo '<input type="hidden" name="album_id" value="' . (int) $id . '">';
        if (function_exists('ap_nonce_field')) {
            echo ap_nonce_field('apg_delete_album');
        }
        echo '<p><button type="submit" class="button">Trash album</button></p>';
        echo '</form>';
        echo '<p>Public URL: <a href="' . apg_esc_url(apg_public_url($slug)) . '">'
            . apg_esc(apg_public_url($slug)) . '</a></p>';
        echo '<p>Shortcode: <code>[gallery id="' . apg_esc($slug !== '' ? $slug : (string) $id) . '"]</code></p>';
    }
    echo '</div>';
}

/**
 * @return array{items: list<array{id:int,title:string,thumb:string}>, pages: int}
 */
function apg_admin_library(string $search, int $page, int $per): array
{
    $empty = ['items' => [], 'pages' => 1];
    $db = $GLOBALS['apdb'] ?? null;
    if (!$db instanceof AP_DB) {
        return $empty;
    }
    $table = $db->quoteIdentifier($db->table('posts'));
    $where = 'post_type = ? AND post_status IN (?, ?) AND post_mime_type LIKE ?';
    $params = ['attachment', 'inherit', 'publish', 'image/%'];
    if ($search !== '') {
        $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search) . '%';
        $where .= ' AND (post_title LIKE ? OR post_name LIKE ?)';
        $params[] = $like;
        $params[] = $like;
    }
    try {
        $total = (int) $db->getVar('SELECT COUNT(*) FROM ' . $table . ' WHERE ' . $where, $params);
    } catch (Throwable) {
        return $empty;
    }
    $pages = max(1, (int) ceil($total / max(1, $per)));
    $page = min($page, $pages);
    $offset = ($page - 1) * $per;
    $sql = 'SELECT ID, post_title FROM ' . $table . ' WHERE ' . $where
        . ' ORDER BY post_date DESC LIMIT ' . (int) $per . ' OFFSET ' . (int) $offset;
    try {
        $rows = $db->getResults($sql, $params);
    } catch (Throwable) {
        return $empty;
    }
    $items = [];
    foreach ($rows as $row) {
        $rid = is_object($row) ? (int) ($row->ID ?? 0) : (int) ($row['ID'] ?? 0);
        $title = is_object($row) ? (string) ($row->post_title ?? '') : (string) ($row['post_title'] ?? '');
        if ($rid < 1) {
            continue;
        }
        $items[] = [
            'id' => $rid,
            'title' => $title !== '' ? $title : ('#' . $rid),
            'thumb' => apg_image_url($rid, 'thumbnail'),
        ];
    }

    return ['items' => $items, 'pages' => $pages];
}
