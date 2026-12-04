<?php

/**
 * A single post, set as a readable thread.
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
        $meta = $post instanceof AP_Post ? forum_first_townsquare_member_name($post) : 'Member';
        $date = $post instanceof AP_Post
            ? forum_first_townsquare_format_date((string) ($post->post_date ?? ''))
            : '';
        if ($date !== '') {
            $meta .= ' · ' . $date;
        }
        ?>
        <article class="townsquare-thread"<?php echo $postId > 0 ? ' id="post-' . $postId . '"' : ''; ?>>
            <p class="townsquare-kicker">Thread</p>
            <h1 class="townsquare-thread__title"><?php forum_first_townsquare_the_title(); ?></h1>
            <p class="townsquare-thread__meta"><?php echo forum_first_townsquare_esc($meta); ?></p>
            <div class="townsquare-prose">
                <?php forum_first_townsquare_the_content(); ?>
            </div>
        </article>
        <?php
        if (function_exists('ap_comments_template')) {
            ap_comments_template();
        }
    }
} else {
    echo '<div class="townsquare-empty" role="status"><p>That thread is not on the square.</p></div>';
}

AP_Theme::getFooter();
