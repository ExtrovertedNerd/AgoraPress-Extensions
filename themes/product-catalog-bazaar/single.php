<?php

/**
 * Product detail: image, kind, price, prose, and a cart link.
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
        $good = $post instanceof AP_Post ? product_catalog_bazaar_good_from_post($post) : [];
        $kind = trim((string) ($good['kind_label'] ?? ''));
        $price = trim((string) ($good['price'] ?? ''));
        $image = trim((string) ($good['image'] ?? ''));
        $cart = $postId > 0
            ? product_catalog_bazaar_add_to_cart_url($postId)
            : product_catalog_bazaar_cart_url();
        $checkout = product_catalog_bazaar_checkout_url();
        ?>
        <article class="bazaar-detail"<?php echo $postId > 0 ? ' id="post-' . $postId . '"' : ''; ?>>
            <div class="bazaar-detail__media">
                <?php if ($image !== '') : ?>
                    <img src="<?php echo product_catalog_bazaar_esc_url($image); ?>" alt="">
                <?php else : ?>
                    <?php
                    $mark = trim((string) ($good['title'] ?? ''));
                    $mark = $mark !== '' ? mb_substr($mark, 0, 1) : 'B';
                    ?>
                    <span class="bazaar-product__placeholder" aria-hidden="true"><?php echo product_catalog_bazaar_esc($mark); ?></span>
                <?php endif; ?>
            </div>
            <div class="bazaar-detail__buy">
                <?php if ($kind !== '') : ?>
                    <p class="bazaar-kicker"><?php echo product_catalog_bazaar_esc($kind); ?></p>
                <?php else : ?>
                    <p class="bazaar-kicker">Good</p>
                <?php endif; ?>
                <h1 class="bazaar-detail__title"><?php product_catalog_bazaar_the_title(); ?></h1>
                <?php if ($price !== '') : ?>
                    <p class="bazaar-detail__price"><?php echo product_catalog_bazaar_esc($price); ?></p>
                <?php endif; ?>
                <p class="bazaar-detail__actions">
                    <a class="bazaar-button" href="<?php echo product_catalog_bazaar_esc_url($cart); ?>">Add to cart</a>
                    <a class="bazaar-detail__checkout" href="<?php echo product_catalog_bazaar_esc_url($checkout); ?>">Checkout</a>
                </p>
            </div>
            <div class="bazaar-prose bazaar-detail__prose">
                <?php product_catalog_bazaar_the_content(); ?>
            </div>
        </article>
        <?php
        if (function_exists('ap_comments_template')) {
            ap_comments_template();
        }
    }
} else {
    echo '<div class="bazaar-empty" role="status"><p>That good is not in the stall.</p></div>';
}

AP_Theme::getFooter();
