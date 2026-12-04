<?php

/**
 * 404 template. Also the generic response when a forum cannot be viewed.
 *
 * @package Merch_Hub_Marquee
 */

declare(strict_types=1);

AP_Theme::getHeader();

$home = function_exists('merch_hub_marquee_home_url') ? merch_hub_marquee_home_url('/') : '/';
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
<div class="marquee-empty ap-forum-empty ap-forum-empty--cannot_view" role="status">
    <h1 class="marquee-empty__title"><?php echo merch_hub_marquee_esc($cannotViewMessage); ?></h1>
    <p><a class="marquee-button" href="<?php echo merch_hub_marquee_esc_url($home); ?>">Back to the marquee</a></p>
</div>
<?php
AP_Theme::getFooter();
return;
endif;
?>
<div class="marquee-empty" role="status">
    <p class="marquee-kicker">404</p>
    <h1 class="marquee-empty__title">That drop is not on the board.</h1>
    <p>Try a search, or return to the marquee.</p>
    <form class="ap-search-form" role="search" method="get" action="<?php echo merch_hub_marquee_esc_url($home); ?>">
        <label class="screen-reader-text" for="marquee-404-search">Search for:</label>
        <input type="search" id="marquee-404-search" name="s" placeholder="Search episodes" required>
        <button type="submit">Search</button>
    </form>
    <p><a href="<?php echo merch_hub_marquee_esc_url($home); ?>">Back to the marquee</a></p>
</div>
<?php
AP_Theme::getFooter();
