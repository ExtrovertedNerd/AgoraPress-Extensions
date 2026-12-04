<?php

/**
 * Sections, tags, and authors as discussion cards.
 *
 * @package Forum_First_Townsquare
 */

declare(strict_types=1);

AP_Theme::getHeader();

$heading = function_exists('forum_first_townsquare_archive_heading')
    ? forum_first_townsquare_archive_heading()
    : ['kicker' => 'Archive', 'title' => 'Discussions'];
$items = [];
if (function_exists('ap_have_posts') && ap_have_posts()) {
    while (ap_have_posts()) {
        ap_the_post();
        $post = $GLOBALS['ap_post'] ?? null;
        if ($post instanceof AP_Post) {
            $items[] = forum_first_townsquare_item_from_post($post);
        }
    }
}

?>
<header class="townsquare-intro">
    <p class="townsquare-kicker"><?php echo forum_first_townsquare_esc((string) $heading['kicker']); ?></p>
    <h1 class="townsquare-intro__title"><?php echo forum_first_townsquare_esc((string) $heading['title']); ?></h1>
</header>
<?php if ($items === []) : ?>
    <p class="townsquare-empty">Topics will gather here.</p>
<?php else : ?>
    <?php forum_first_townsquare_the_cards($items, 'talks'); ?>
<?php endif; ?>
<?php
if (function_exists('forum_first_townsquare_the_results_pager')) {
    forum_first_townsquare_the_results_pager();
}
AP_Theme::getFooter();
