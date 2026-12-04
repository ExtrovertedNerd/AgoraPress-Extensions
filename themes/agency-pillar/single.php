<?php

/**
 * Single post.
 *
 * @package Agency_Pillar
 */

declare(strict_types=1);

AP_Theme::getHeader();

if (function_exists('ap_have_posts') && ap_have_posts()) {
    while (ap_have_posts()) {
        ap_the_post();
        $postId = function_exists('ap_get_the_ID') ? ap_get_the_ID() : 0;
        ?>
        <article class="ap-entry ap-entry--single"<?php echo $postId > 0 ? ' id="post-' . (int) $postId . '"' : ''; ?>>
            <h1 class="ap-entry__title"><?php agency_pillar_the_title(); ?></h1>
            <?php
            if (function_exists('agency_pillar_the_entry_meta')) {
                agency_pillar_the_entry_meta();
            }
            ?>
            <div class="ap-entry__content">
                <?php agency_pillar_the_content(); ?>
            </div>
            <?php
            if (function_exists('agency_pillar_the_entry_footer')) {
                agency_pillar_the_entry_footer();
            }
            ?>
        </article>
        <?php
        if (function_exists('ap_comments_template')) {
            ap_comments_template();
        }
    }
} else {
    echo '<div class="ap-not-found" role="status"><p>Post not found.</p></div>';
}

AP_Theme::getFooter();
