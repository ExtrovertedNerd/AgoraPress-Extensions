<?php

/**
 * 404 template. Also the generic response when a forum cannot be viewed.
 *
 * @package Visual_Showcase_Aperture
 */

declare(strict_types=1);

AP_Theme::getHeader();

$home = function_exists('visual_showcase_aperture_home_url') ? visual_showcase_aperture_home_url('/') : '/';
$q = isset($GLOBALS['ap_query']) && $GLOBALS['ap_query'] instanceof AP_Query
    ? $GLOBALS['ap_query']
    : null;
$cannotView = $q instanceof AP_Query && !empty($q->get('ap_forum_cannot_view', false));
$cannotViewMessage = $q instanceof AP_Query
    ? (string) $q->get('ap_forum_cannot_view_message', '')
    : '';
if ($cannotView && $cannotViewMessage === '') {
    $cannotViewMessage = class_exists('AP_Forum_Front', false)
        ? AP_Forum_Front::CANNOT_VIEW_MESSAGE
        : 'You cannot view this.';
}
?>
<?php if ($cannotView) : ?>
<div class="aperture-empty ap-forum-empty ap-forum-empty--cannot_view" role="status">
    <h1 class="aperture-empty__title"><?php echo visual_showcase_aperture_esc($cannotViewMessage); ?></h1>
    <p><a class="aperture-button" href="<?php echo visual_showcase_aperture_esc_url($home); ?>">Back to the gallery</a></p>
</div>
<?php
AP_Theme::getFooter();
return;
endif;
?>
<div class="aperture-empty" role="status">
    <p class="aperture-kicker">404</p>
    <h1 class="aperture-empty__title">This frame is empty.</h1>
    <p>Try a search, or return to the gallery.</p>
    <form class="ap-search-form" role="search" method="get" action="<?php echo visual_showcase_aperture_esc_url($home); ?>">
        <label class="screen-reader-text" for="aperture-404-search">Search for:</label>
        <input type="search" id="aperture-404-search" name="s" placeholder="Search projects" required>
        <button type="submit">Search</button>
    </form>
    <p><a href="<?php echo visual_showcase_aperture_esc_url($home); ?>">Back to the gallery</a></p>
</div>
<?php
AP_Theme::getFooter();
