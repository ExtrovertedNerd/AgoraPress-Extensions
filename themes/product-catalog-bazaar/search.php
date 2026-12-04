<?php

/**
 * Site search. The header field is the only search form.
 *
 * @package Product_Catalog_Bazaar
 */

declare(strict_types=1);

AP_Theme::getHeader();

$q = isset($GLOBALS['ap_query']) && $GLOBALS['ap_query'] instanceof AP_Query
    ? $GLOBALS['ap_query']
    : null;
$term = $q instanceof AP_Query ? trim((string) $q->get('s', '')) : '';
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
    <p class="bazaar-kicker">Search</p>
    <h1 class="bazaar-intro__title"><?php echo $term !== '' ? product_catalog_bazaar_esc($term) : 'Search'; ?></h1>
</header>
<?php if ($items === []) : ?>
    <p class="bazaar-empty">No goods matched.</p>
<?php else : ?>
    <?php product_catalog_bazaar_the_product_cards($items); ?>
<?php endif; ?>
<?php
if (function_exists('product_catalog_bazaar_the_results_pager')) {
    product_catalog_bazaar_the_results_pager();
}
AP_Theme::getFooter();
