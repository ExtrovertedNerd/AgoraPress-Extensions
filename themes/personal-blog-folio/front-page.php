<?php

/**
 * Front page. The posts index stays an essay list. A static page keeps its
 * text, then the recent essays.
 *
 * @package Personal_Blog_Folio
 */

declare(strict_types=1);

AP_Theme::getHeader();

$q = isset($GLOBALS['ap_query']) && $GLOBALS['ap_query'] instanceof AP_Query
    ? $GLOBALS['ap_query']
    : null;
$static = $q instanceof AP_Query && !empty($q->is_page) && empty($q->is_home);

if ($static && function_exists('ap_have_posts') && ap_have_posts()) {
    while (ap_have_posts()) {
        ap_the_post();
        $raw = function_exists('ap_get_the_content') ? trim(ap_get_the_content()) : '';
        if ($raw === '') {
            continue;
        }
        ?>
        <article class="folio-essay folio-essay--page">
            <h1 class="folio-essay__title"><?php personal_blog_folio_the_title(); ?></h1>
            <div class="folio-prose">
                <?php personal_blog_folio_the_content(); ?>
            </div>
        </article>
        <?php
    }
    require __DIR__ . '/template-parts/recent-essays.php';
    require __DIR__ . '/template-parts/subscribe.php';
} else {
    require __DIR__ . '/template-parts/essay-index.php';
}

AP_Theme::getFooter();
