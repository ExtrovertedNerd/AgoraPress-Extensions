<?php

/**
 * 404 template. Also the generic response when a forum cannot be viewed.
 *
 * @package Forum_First_Townsquare
 */

declare(strict_types=1);

AP_Theme::getHeader();

$home = function_exists('forum_first_townsquare_home_url') ? forum_first_townsquare_home_url('/') : '/';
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
<div class="townsquare-empty ap-forum-empty ap-forum-empty--cannot_view" role="status">
    <h1 class="townsquare-empty__title"><?php echo forum_first_townsquare_esc($cannotViewMessage); ?></h1>
    <p><a class="townsquare-button" href="<?php echo forum_first_townsquare_esc_url($home); ?>">Back to the square</a></p>
</div>
<?php
AP_Theme::getFooter();
return;
endif;
?>
<div class="townsquare-empty" role="status">
    <p class="townsquare-kicker">404</p>
    <h1 class="townsquare-empty__title">That thread is not on the square.</h1>
    <p>Try the search field, or return to the forums.</p>
    <p><a href="<?php echo forum_first_townsquare_esc_url($home); ?>">Back to the square</a></p>
</div>
<?php
AP_Theme::getFooter();
