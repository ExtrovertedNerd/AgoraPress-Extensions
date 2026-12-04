<?php

/**
 * Template Name: Full Width
 *
 * @package Forum_First_Townsquare
 */

declare(strict_types=1);

AP_Theme::getHeader();

if (function_exists('ap_have_posts') && ap_have_posts()) {
    while (ap_have_posts()) {
        ap_the_post();
        $post = $GLOBALS['ap_post'] ?? null;
        $postId = $post instanceof AP_Post ? (int) $post->ID : 0;
        ?>
        <article class="townsquare-thread townsquare-thread--wide"<?php echo $postId > 0 ? ' id="post-' . $postId . '"' : ''; ?>>
            <p class="townsquare-kicker">Page</p>
            <h1 class="townsquare-thread__title"><?php forum_first_townsquare_the_title(); ?></h1>
            <div class="townsquare-prose">
                <?php forum_first_townsquare_the_content(); ?>
            </div>
        </article>
        <?php
    }
} else {
    echo '<div class="townsquare-empty" role="status"><p>That page is not on the square.</p></div>';
}

AP_Theme::getFooter();
