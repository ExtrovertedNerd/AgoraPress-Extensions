<?php

/**
 * Generic archive (category, tag, author, date).
 *
 * @package Agency_Pillar
 */

declare(strict_types=1);

AP_Theme::getHeader();

$heading = 'Archive';
if (isset($GLOBALS['ap_query']) && $GLOBALS['ap_query'] instanceof AP_Query) {
    $q = $GLOBALS['ap_query'];
    if ($q->is_category) {
        $heading = 'Category: ' . (string) $q->get('category_name', 'Category');
    } elseif ($q->is_tag) {
        $heading = 'Tag: ' . (string) $q->get('tag', 'Tag');
    } elseif ($q->is_author) {
        $heading = 'Author: ' . (string) $q->get('author_name', 'Author');
    } elseif ($q->is_date) {
        $heading = 'Date archive';
    }
}

echo '<h1 class="ap-archive-title">' . agency_pillar_esc($heading) . '</h1>';

if (function_exists('ap_have_posts') && ap_have_posts()) {
    while (ap_have_posts()) {
        ap_the_post();
        require __DIR__ . '/template-parts/content-excerpt.php';
    }
    if (function_exists('agency_pillar_the_posts_pagination')) {
        agency_pillar_the_posts_pagination();
    }
} else {
    echo '<div class="ap-empty" role="status"><p>No posts in this archive.</p></div>';
}

AP_Theme::getFooter();
