<?php

/**
 * Single album: nested albums, items, and Play album.
 *
 * @package AP_Gallery
 */

declare(strict_types=1);

if (!defined('AP_ABSPATH')) {
    exit;
}

$view = (string) ($GLOBALS['apg_view'] ?? 'album');
$album = isset($GLOBALS['apg_album']) && $GLOBALS['apg_album'] instanceof AP_Post
    ? $GLOBALS['apg_album']
    : null;

if (function_exists('ap_get_header')) {
    ap_get_header();
} elseif (class_exists('AP_Theme', false)) {
    AP_Theme::getHeader();
}

$indexUrl = apg_public_url('');
?>
<div class="ap-gallery-album">
<?php if ($view === '404' || $album === null) : ?>
    <h1>Not found</h1>
    <p class="ap-gallery__empty">That album is not here.</p>
    <p><a href="<?php echo apg_esc_url($indexUrl); ?>">All albums</a></p>
<?php else : ?>
    <?php
    $children = apg_child_albums((int) $album->ID);
    $layout = apg_meta((int) $album->ID, APG_META_LAYOUT, 'grid');
    $interval = (int) apg_meta((int) $album->ID, APG_META_INTERVAL, (string) apg_settings()['interval']);
    $page = max(1, (int) ($_GET['apg_page'] ?? 1));
    $items = apg_items_from_album($album);
    $parent = (int) $album->post_parent > 0 ? AP_Post::get((int) $album->post_parent) : null;
    ?>
    <nav class="ap-gallery-crumbs" aria-label="Breadcrumb">
        <a href="<?php echo apg_esc_url($indexUrl); ?>">Gallery</a>
        <?php if ($parent instanceof AP_Post && $parent->post_type === APG_TYPE) : ?>
            / <a href="<?php echo apg_esc_url(apg_public_url((string) $parent->post_name)); ?>"><?php echo apg_esc((string) $parent->post_title); ?></a>
        <?php endif; ?>
        / <span><?php echo apg_esc((string) $album->post_title); ?></span>
    </nav>
    <header class="ap-gallery-album__head">
        <h1><?php echo apg_esc((string) $album->post_title); ?></h1>
        <?php if (trim((string) $album->post_excerpt) !== '') : ?>
            <p><?php echo apg_esc((string) $album->post_excerpt); ?></p>
        <?php endif; ?>
    </header>
    <?php if ($children !== []) : ?>
        <section class="ap-gallery-children" aria-label="Nested albums">
            <h2>Albums</h2>
            <ul class="ap-gallery-index__grid ap-gallery-index__grid--nested">
                <?php foreach ($children as $child) : ?>
                    <?php
                    $curl = apg_public_url((string) $album->post_name . '/' . (string) $child->post_name);
                    $ccount = apg_item_count($child);
                    $cid = apg_cover_id($child);
                    $cc = $cid > 0 ? apg_image_url($cid, 'medium') : '';
                    ?>
                    <li>
                        <a class="ap-gallery-card" href="<?php echo apg_esc_url($curl); ?>">
                            <?php if ($cc !== '') : ?>
                                <img src="<?php echo apg_esc_url($cc); ?>" alt="<?php echo apg_esc_attr((string) $child->post_title); ?>" loading="lazy">
                            <?php endif; ?>
                            <span class="ap-gallery-card__meta">
                                <strong><?php echo apg_esc((string) $child->post_title); ?></strong>
                                <span><?php echo (int) $ccount; ?></span>
                            </span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php endif; ?>
    <?php
    if ($items === []) {
        echo '<p class="ap-gallery__empty">Nothing in this album yet.</p>';
    } else {
        echo apg_render_items($items, [
            'display' => $layout !== '' ? $layout : 'grid',
            'interval' => $interval > 0 ? $interval : apg_settings()['interval'],
            'album' => $album,
            'page' => $page,
            'per_page' => APG_PAGE,
            'size' => 'medium',
            'cap' => '1',
        ]);
    }
    ?>
<?php endif; ?>
</div>
<?php
if (function_exists('ap_get_footer')) {
    ap_get_footer();
} elseif (class_exists('AP_Theme', false)) {
    AP_Theme::getFooter();
}
