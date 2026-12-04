<?php

/**
 * Sections, tags, and authors as goods.
 *
 * @package Product_Catalog_Bazaar
 */

declare(strict_types=1);

AP_Theme::getHeader();

$heading = function_exists('product_catalog_bazaar_archive_heading')
    ? product_catalog_bazaar_archive_heading()
    : ['kicker' => 'Archive', 'title' => 'Discussions'];
$items = [];
if (function_exists('ap_have_posts') && ap_have_posts()) {
    while (ap_have_posts()) {
        ap_the_post();
        $post = $GLOBALS['ap_post'] ?? null;
        if ($post instanceof AP_Post) {
            $items[] = product_catalog_bazaar_item_from_post($post);
        }
    }
}

?>
<header class="bazaar-intro">
    <p class="bazaar-kicker"><?php echo product_catalog_bazaar_esc((string) $heading['kicker']); ?></p>
    <h1 class="bazaar-intro__title"><?php echo product_catalog_bazaar_esc((string) $heading['title']); ?></h1>
</header>
<?php if ($items === []) : ?>
    <p class="bazaar-empty">Goods will be listed here.</p>
<?php else : ?>
    <?php product_catalog_bazaar_the_product_cards($items); ?>
<?php endif; ?>
<?php
if (function_exists('product_catalog_bazaar_the_results_pager')) {
    product_catalog_bazaar_the_results_pager();
}
AP_Theme::getFooter();
