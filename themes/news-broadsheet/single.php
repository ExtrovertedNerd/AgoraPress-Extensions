<?php

/**
 * Single story.
 *
 * @package News_Broadsheet
 */

declare(strict_types=1);

AP_Theme::getHeader();

if (function_exists('ap_have_posts') && ap_have_posts()) {
    while (ap_have_posts()) {
        ap_the_post();
        $postId = function_exists('ap_get_the_ID') ? ap_get_the_ID() : 0;
        $kicker = function_exists('news_broadsheet_kicker_html') ? news_broadsheet_kicker_html() : '';
        $author = function_exists('ap_get_the_author') ? ap_get_the_author() : '';
        $date = function_exists('ap_get_the_date') ? ap_get_the_date('F j, Y') : '';
        ?>
        <article class="sheet-article"<?php echo $postId > 0 ? ' id="post-' . (int) $postId . '"' : ''; ?>>
            <?php if ($kicker !== '') : ?>
                <p class="sheet-kicker"><?php echo $kicker; ?></p>
            <?php endif; ?>
            <h1 class="sheet-article__title"><?php news_broadsheet_the_title(); ?></h1>
            <?php if ($author !== '' || $date !== '') : ?>
                <p class="sheet-story__byline">
                    <?php if ($author !== '') : ?>
                        <span class="sheet-story__author"><?php echo news_broadsheet_esc($author); ?></span>
                    <?php endif; ?>
                    <?php if ($date !== '') : ?>
                        <time><?php echo news_broadsheet_esc($date); ?></time>
                    <?php endif; ?>
                </p>
            <?php endif; ?>
            <div class="sheet-article__content">
                <?php news_broadsheet_the_content(); ?>
            </div>
        </article>
        <?php
        if (function_exists('ap_comments_template')) {
            ap_comments_template();
        }
    }
} else {
    echo '<div class="ap-not-found" role="status"><p>Story not found.</p></div>';
}

AP_Theme::getFooter();
