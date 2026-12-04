<?php

/**
 * Front page. A static page is the page. Otherwise the stall.
 *
 * @package Product_Catalog_Bazaar
 */

declare(strict_types=1);

AP_Theme::getHeader();

$q = isset($GLOBALS['ap_query']) && $GLOBALS['ap_query'] instanceof AP_Query
    ? $GLOBALS['ap_query']
    : null;
$staticPage = $q instanceof AP_Query && !empty($q->is_page) && empty($q->is_home);

if ($staticPage && function_exists('ap_have_posts') && ap_have_posts()) {
    while (ap_have_posts()) {
        ap_the_post();
        $post = $GLOBALS['ap_post'] ?? null;
        $postId = $post instanceof AP_Post ? (int) $post->ID : 0;
        ?>
        <article class="bazaar-thread"<?php echo $postId > 0 ? ' id="post-' . $postId . '"' : ''; ?>>
            <p class="bazaar-kicker">Page</p>
            <h1 class="bazaar-thread__title"><?php product_catalog_bazaar_the_title(); ?></h1>
            <div class="bazaar-prose">
                <?php product_catalog_bazaar_the_content(); ?>
            </div>
        </article>
        <?php
    }
} else {
    require __DIR__ . '/template-parts/stall.php';
}

AP_Theme::getFooter();
