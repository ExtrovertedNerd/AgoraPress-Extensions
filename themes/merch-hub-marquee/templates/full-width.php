<?php

/**
 * Template Name: Full Width
 *
 * A wider page. The hub keeps its own measure on the front templates.
 *
 * @package Merch_Hub_Marquee
 */

declare(strict_types=1);

AP_Theme::getHeader();

if (function_exists('ap_have_posts') && ap_have_posts()) {
    while (ap_have_posts()) {
        ap_the_post();
        ?>
        <article class="marquee-page marquee-page--wide">
            <h1 class="marquee-page__title"><?php merch_hub_marquee_the_title(); ?></h1>
            <div class="marquee-prose">
                <?php merch_hub_marquee_the_content(); ?>
            </div>
        </article>
        <?php
    }
} else {
    echo '<div class="marquee-empty" role="status"><p>Page not found.</p></div>';
}

AP_Theme::getFooter();
