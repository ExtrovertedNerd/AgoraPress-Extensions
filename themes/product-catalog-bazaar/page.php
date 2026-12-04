<?php

/**
 * A page, in the same measure as a product note.
 *
 * @package Product_Catalog_Bazaar
 */

declare(strict_types=1);

AP_Theme::getHeader();

if (function_exists('ap_have_posts') && ap_have_posts()) {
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
    echo '<div class="bazaar-empty" role="status"><p>That page is not in the stall.</p></div>';
}

AP_Theme::getFooter();
