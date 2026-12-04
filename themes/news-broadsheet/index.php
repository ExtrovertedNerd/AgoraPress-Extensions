<?php

/**
 * Main template fallback and blog index.
 *
 * @package News_Broadsheet
 */

declare(strict_types=1);

AP_Theme::getHeader();

if (function_exists('ap_have_posts') && ap_have_posts()) {
    echo '<div class="sheet-grid sheet-grid--index">';
    while (ap_have_posts()) {
        ap_the_post();
        require __DIR__ . '/template-parts/content-card.php';
    }
    echo '</div>';
    if (function_exists('news_broadsheet_the_posts_pagination')) {
        news_broadsheet_the_posts_pagination();
    }
} else {
    echo '<div class="ap-empty" role="status"><p>No stories in this edition.</p></div>';
}

AP_Theme::getFooter();
