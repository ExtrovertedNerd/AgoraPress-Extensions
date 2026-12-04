<?php

/**
 * 404 template. Also the generic response when a forum cannot be viewed.
 *
 * @package Product_Catalog_Bazaar
 */

declare(strict_types=1);

AP_Theme::getHeader();

$home = function_exists('product_catalog_bazaar_home_url') ? product_catalog_bazaar_home_url('/') : '/';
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
<div class="bazaar-empty ap-forum-empty ap-forum-empty--cannot_view" role="status">
    <h1 class="bazaar-empty__title"><?php echo product_catalog_bazaar_esc($cannotViewMessage); ?></h1>
    <p><a class="bazaar-button" href="<?php echo product_catalog_bazaar_esc_url($home); ?>">Back to the shop</a></p>
</div>
<?php
AP_Theme::getFooter();
return;
endif;
?>
<div class="bazaar-empty" role="status">
    <p class="bazaar-kicker">404</p>
    <h1 class="bazaar-empty__title">That page is not in the stall.</h1>
    <p>Try the search field, or return to the shop.</p>
    <p><a href="<?php echo product_catalog_bazaar_esc_url($home); ?>">Back to the shop</a></p>
</div>
<?php
AP_Theme::getFooter();
