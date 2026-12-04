<?php

/**
 * The stall: intro, category filters, and the product grid.
 *
 * @package Product_Catalog_Bazaar
 */

declare(strict_types=1);

$intro = function_exists('product_catalog_bazaar_intro')
    ? product_catalog_bazaar_intro()
    : [
        'kicker' => 'Catalog',
        'title' => 'The stall is open.',
        'dek' => 'A catalog for shops selling digital goods, merch, and physical items.',
    ];
$stocked = function_exists('product_catalog_bazaar_collect_goods')
    ? product_catalog_bazaar_collect_goods(1)
    : [];
if ($stocked !== []) {
    $named = function_exists('product_catalog_bazaar_site_name')
        ? product_catalog_bazaar_site_name()
        : '';
    if ($named !== '') {
        $intro['title'] = $named;
    }
}
$esc = static function (string $text): string {
    return function_exists('product_catalog_bazaar_esc')
        ? product_catalog_bazaar_esc($text)
        : htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};

?>
<header class="bazaar-intro" id="bazaar-intro">
    <p class="bazaar-kicker"><?php echo $esc((string) $intro['kicker']); ?></p>
    <h1 class="bazaar-intro__title"><?php echo $esc((string) $intro['title']); ?></h1>
    <?php if (($intro['dek'] ?? '') !== '') : ?>
        <p class="bazaar-dek"><?php echo $esc((string) $intro['dek']); ?></p>
    <?php endif; ?>
</header>
<?php
if (function_exists('product_catalog_bazaar_the_stall')) {
    product_catalog_bazaar_the_stall();
}
if (function_exists('ap_is_active_sidebar') && ap_is_active_sidebar('sidebar-shop')) {
    echo '<div class="widget-area widget-area--shop">';
    if (function_exists('ap_dynamic_sidebar')) {
        ap_dynamic_sidebar('sidebar-shop');
    } elseif (class_exists('AP_Widgets', false)) {
        AP_Widgets::dynamicSidebar('sidebar-shop');
    }
    echo '</div>';
}
