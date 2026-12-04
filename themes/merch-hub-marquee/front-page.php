<?php

/**
 * Front page. The posts index is the hub. A static page keeps its text,
 * then recent episodes and drops.
 *
 * @package Merch_Hub_Marquee
 */

declare(strict_types=1);

AP_Theme::getHeader();

$q = isset($GLOBALS['ap_query']) && $GLOBALS['ap_query'] instanceof AP_Query
    ? $GLOBALS['ap_query']
    : null;
$static = $q instanceof AP_Query && !empty($q->is_page) && empty($q->is_home);

if ($static && function_exists('ap_have_posts') && ap_have_posts()) {
    $printed = false;
    while (ap_have_posts()) {
        ap_the_post();
        $raw = function_exists('ap_get_the_content') ? trim(ap_get_the_content()) : '';
        if ($raw === '') {
            continue;
        }
        $printed = true;
        ?>
        <article class="marquee-page">
            <h1 class="marquee-page__title"><?php merch_hub_marquee_the_title(); ?></h1>
            <div class="marquee-prose">
                <?php merch_hub_marquee_the_content(); ?>
            </div>
        </article>
        <?php
    }
    $posts = function_exists('merch_hub_marquee_recent_posts')
        ? merch_hub_marquee_recent_posts(7)
        : [];
    $marqueeItems = function_exists('merch_hub_marquee_items_from_posts')
        ? merch_hub_marquee_items_from_posts($posts)
        : [];
    $marqueeShowHero = true;
    $marqueeShowNewsletter = true;
    $marqueeHeroTag = $printed ? 'h2' : 'h1';
    require __DIR__ . '/template-parts/hub.php';
} else {
    require __DIR__ . '/template-parts/hub.php';
}

AP_Theme::getFooter();
