<?php

/**
 * 404 template. Also the generic response when a forum cannot be viewed.
 *
 * @package Personal_Blog_Folio
 */

declare(strict_types=1);

AP_Theme::getHeader();

$home = function_exists('personal_blog_folio_home_url') ? personal_blog_folio_home_url('/') : '/';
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
<div class="folio-empty ap-forum-empty ap-forum-empty--cannot_view" role="status">
    <h1 class="folio-essay__title"><?php echo personal_blog_folio_esc($cannotViewMessage); ?></h1>
    <p><a class="folio-subscribe__btn" href="<?php echo personal_blog_folio_esc_url($home); ?>">Back to the folio</a></p>
</div>
<?php
AP_Theme::getFooter();
return;
endif;
?>
<div class="folio-empty" role="status">
    <p class="folio-kicker">404</p>
    <h1 class="folio-essay__title">This page is not in the folio.</h1>
    <p>Try a search, or return to the essays.</p>
    <form class="ap-search-form" role="search" method="get" action="<?php echo personal_blog_folio_esc_url($home); ?>">
        <label class="screen-reader-text" for="folio-404-search">Search for:</label>
        <input type="search" id="folio-404-search" name="s" placeholder="Search essays" required>
        <button type="submit">Search</button>
    </form>
    <p><a href="<?php echo personal_blog_folio_esc_url($home); ?>">Back to the folio</a></p>
</div>
<?php
AP_Theme::getFooter();
