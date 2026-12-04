<?php

/**
 * 404 template. Also the generic response when a forum cannot be viewed.
 *
 * @package Agency_Pillar
 */

declare(strict_types=1);

AP_Theme::getHeader();

$home = function_exists('agency_pillar_home_url') ? agency_pillar_home_url('/') : '/';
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
<div class="ap-not-found ap-forum-empty ap-forum-empty--cannot_view" role="status">
    <h1 class="ap-archive-title"><?php echo agency_pillar_esc($cannotViewMessage); ?></h1>
    <p><a class="pillar-btn pillar-btn--ghost" href="<?php echo agency_pillar_esc_url($home); ?>">Back to home</a></p>
</div>
<?php
AP_Theme::getFooter();
return;
endif;
?>
<div class="ap-not-found" role="status">
    <h1 class="ap-archive-title">Page not found</h1>
    <p>The page you requested is not here. Try a search, or return to the homepage.</p>
    <form class="ap-search-form" role="search" method="get" action="<?php echo agency_pillar_esc_url($home); ?>">
        <label class="screen-reader-text" for="pillar-404-search">Search for:</label>
        <input type="search" id="pillar-404-search" name="s" placeholder="Search…" required>
        <button type="submit">Search</button>
    </form>
    <p><a class="pillar-btn pillar-btn--ghost" href="<?php echo agency_pillar_esc_url($home); ?>">Back to home</a></p>
</div>
<?php
AP_Theme::getFooter();
