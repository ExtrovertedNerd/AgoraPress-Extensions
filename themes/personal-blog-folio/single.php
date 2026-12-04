<?php

/**
 * Single essay.
 *
 * @package Personal_Blog_Folio
 */

declare(strict_types=1);

AP_Theme::getHeader();

if (function_exists('ap_have_posts') && ap_have_posts()) {
    while (ap_have_posts()) {
        ap_the_post();
        $postId = function_exists('ap_get_the_ID') ? ap_get_the_ID() : 0;
        $author = function_exists('ap_get_the_author') ? ap_get_the_author() : '';
        $date = function_exists('personal_blog_folio_post_date') ? personal_blog_folio_post_date() : '';
        $reading = function_exists('personal_blog_folio_reading_time') ? personal_blog_folio_reading_time() : '';
        ?>
        <article class="folio-essay folio-essay--single"<?php echo $postId > 0 ? ' id="post-' . (int) $postId . '"' : ''; ?>>
            <h1 class="folio-essay__title"><?php personal_blog_folio_the_title(); ?></h1>
            <?php if ($date !== '' || $author !== '' || $reading !== '') : ?>
                <p class="folio-essay__meta">
                    <?php if ($date !== '') : ?>
                        <time><?php echo personal_blog_folio_esc($date); ?></time>
                    <?php endif; ?>
                    <?php if ($author !== '') : ?>
                        <span><?php echo personal_blog_folio_esc($author); ?></span>
                    <?php endif; ?>
                    <?php if ($reading !== '') : ?>
                        <span><?php echo personal_blog_folio_esc($reading); ?></span>
                    <?php endif; ?>
                </p>
            <?php endif; ?>
            <div class="folio-prose">
                <?php personal_blog_folio_the_content(); ?>
            </div>
        </article>
        <?php
        require __DIR__ . '/template-parts/subscribe.php';
        if (function_exists('ap_comments_template')) {
            ap_comments_template();
        }
    }
} else {
    echo '<div class="folio-empty" role="status"><p>Essay not found.</p></div>';
}

AP_Theme::getFooter();
