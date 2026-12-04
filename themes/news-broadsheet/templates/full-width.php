<?php

/**
 * Template Name: Full Width
 *
 * @package News_Broadsheet
 */

declare(strict_types=1);

AP_Theme::getHeader();

if (function_exists('ap_have_posts') && ap_have_posts()) {
    while (ap_have_posts()) {
        ap_the_post();
        ?>
        <article class="sheet-article sheet-article--page sheet-article--full">
            <h1 class="sheet-article__title"><?php news_broadsheet_the_title(); ?></h1>
            <div class="sheet-article__content">
                <?php news_broadsheet_the_content(); ?>
            </div>
        </article>
        <?php
    }
} else {
    echo '<div class="ap-not-found" role="status"><p>Page not found.</p></div>';
}

AP_Theme::getFooter();
