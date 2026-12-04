<?php

/**
 * Front page. The posts index is the gallery. A static page keeps its text,
 * then the recent projects.
 *
 * @package Visual_Showcase_Aperture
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
        <article class="aperture-page">
            <h1 class="aperture-page__title"><?php visual_showcase_aperture_the_title(); ?></h1>
            <div class="aperture-prose">
                <?php visual_showcase_aperture_the_content(); ?>
            </div>
        </article>
        <?php
    }
    $posts = function_exists('visual_showcase_aperture_recent_posts')
        ? visual_showcase_aperture_recent_posts(12)
        : [];
    $apertureProjects = function_exists('visual_showcase_aperture_projects_from_posts')
        ? visual_showcase_aperture_projects_from_posts($posts)
        : [];
    $apertureShowIntro = true;
    $apertureHeroTag = 'h2';
    require __DIR__ . '/template-parts/gallery.php';
} else {
    require __DIR__ . '/template-parts/gallery.php';
}

AP_Theme::getFooter();
