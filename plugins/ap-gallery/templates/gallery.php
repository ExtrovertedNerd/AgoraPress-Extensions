<?php

/**
 * Public gallery index: top-level album covers.
 *
 * @package AP_Gallery
 */

declare(strict_types=1);

if (!defined('AP_ABSPATH')) {
    exit;
}

if (function_exists('ap_get_header')) {
    ap_get_header();
} elseif (class_exists('AP_Theme', false)) {
    AP_Theme::getHeader();
}

$albums = function_exists('apg_top_level_albums') ? apg_top_level_albums() : [];
?>
<div class="ap-gallery-index">
    <header class="ap-gallery-index__head">
        <h1>Gallery</h1>
    </header>
<?php if ($albums === []) : ?>
    <p class="ap-gallery__empty">Nothing in this album yet.</p>
<?php else : ?>
    <ul class="ap-gallery-index__grid">
        <?php foreach ($albums as $album) : ?>
            <?php
            $url = apg_public_url((string) $album->post_name);
            $count = apg_item_count($album);
            $coverId = apg_cover_id($album);
            $cover = $coverId > 0 ? apg_image_url($coverId, 'medium') : '';
            $excerpt = trim((string) $album->post_excerpt);
            ?>
            <li>
                <a class="ap-gallery-card" href="<?php echo apg_esc_url($url); ?>">
                    <?php if ($cover !== '') : ?>
                        <img src="<?php echo apg_esc_url($cover); ?>" alt="<?php echo apg_esc_attr((string) $album->post_title); ?>" loading="lazy">
                    <?php else : ?>
                        <span class="ap-gallery-card__ph" aria-hidden="true"></span>
                    <?php endif; ?>
                    <span class="ap-gallery-card__meta">
                        <strong><?php echo apg_esc((string) $album->post_title); ?></strong>
                        <span><?php echo (int) $count; ?> image<?php echo $count === 1 ? '' : 's'; ?></span>
                        <?php if ($excerpt !== '') : ?>
                            <span class="ap-gallery-card__ex"><?php echo apg_esc($excerpt); ?></span>
                        <?php endif; ?>
                    </span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
</div>
<?php
if (function_exists('ap_get_footer')) {
    ap_get_footer();
} elseif (class_exists('AP_Theme', false)) {
    AP_Theme::getFooter();
}
