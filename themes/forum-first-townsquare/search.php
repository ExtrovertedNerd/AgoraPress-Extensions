<?php

/**
 * Site search. The header field is the only search form.
 *
 * @package Forum_First_Townsquare
 */

declare(strict_types=1);

AP_Theme::getHeader();

$q = isset($GLOBALS['ap_query']) && $GLOBALS['ap_query'] instanceof AP_Query
    ? $GLOBALS['ap_query']
    : null;
$term = $q instanceof AP_Query ? trim((string) $q->get('s', '')) : '';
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
    <p class="townsquare-kicker">Search</p>
    <h1 class="townsquare-intro__title"><?php echo $term !== '' ? forum_first_townsquare_esc($term) : 'Search'; ?></h1>
</header>
<?php if ($items === []) : ?>
    <p class="townsquare-empty">No discussions matched.</p>
<?php else : ?>
    <?php forum_first_townsquare_the_cards($items, 'talks'); ?>
<?php endif; ?>
<?php
if (function_exists('forum_first_townsquare_the_results_pager')) {
    forum_first_townsquare_the_results_pager();
}
AP_Theme::getFooter();
