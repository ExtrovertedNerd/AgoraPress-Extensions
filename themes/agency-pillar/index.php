<?php

/**
 * Main template fallback and blog index.
 *
 * @package Agency_Pillar
 */

declare(strict_types=1);

AP_Theme::getHeader();

if (function_exists('ap_have_posts') && ap_have_posts()) {
    while (ap_have_posts()) {
        ap_the_post();
        require __DIR__ . '/template-parts/content-excerpt.php';
    }
    if (function_exists('agency_pillar_the_posts_pagination')) {
        agency_pillar_the_posts_pagination();
    }
} else {
    echo '<div class="ap-empty" role="status"><p>No content found.</p></div>';
}

AP_Theme::getFooter();
