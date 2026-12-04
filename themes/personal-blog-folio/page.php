<?php

/**
 * Single page.
 *
 * @package Personal_Blog_Folio
 */

declare(strict_types=1);

AP_Theme::getHeader();

if (function_exists('ap_have_posts') && ap_have_posts()) {
    while (ap_have_posts()) {
        ap_the_post();
        ?>
        <article class="folio-essay folio-essay--page">
            <h1 class="folio-essay__title"><?php personal_blog_folio_the_title(); ?></h1>
            <div class="folio-prose">
                <?php personal_blog_folio_the_content(); ?>
            </div>
        </article>
        <?php
    }
} else {
    echo '<div class="folio-empty" role="status"><p>Page not found.</p></div>';
}

AP_Theme::getFooter();
