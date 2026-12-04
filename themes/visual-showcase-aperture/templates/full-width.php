<?php

/**
 * Template Name: Full Width
 *
 * A wider page. The gallery stays full-bleed on its own templates.
 *
 * @package Visual_Showcase_Aperture
 */

declare(strict_types=1);

AP_Theme::getHeader();

if (function_exists('ap_have_posts') && ap_have_posts()) {
    while (ap_have_posts()) {
        ap_the_post();
        ?>
        <article class="aperture-page aperture-page--wide">
            <h1 class="aperture-page__title"><?php visual_showcase_aperture_the_title(); ?></h1>
            <div class="aperture-prose">
                <?php visual_showcase_aperture_the_content(); ?>
            </div>
        </article>
        <?php
    }
} else {
    echo '<div class="aperture-empty" role="status"><p>Page not found.</p></div>';
}

AP_Theme::getFooter();
