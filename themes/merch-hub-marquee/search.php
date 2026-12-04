<?php

/**
 * Search results as featured cards.
 *
 * @package Merch_Hub_Marquee
 */

declare(strict_types=1);

AP_Theme::getHeader();

$q = isset($GLOBALS['ap_query']) && $GLOBALS['ap_query'] instanceof AP_Query
    ? $GLOBALS['ap_query']
    : null;
$term = $q instanceof AP_Query ? (string) $q->get('s', '') : '';
$home = function_exists('merch_hub_marquee_home_url') ? merch_hub_marquee_home_url('/') : '/';

?>
<header class="marquee-archive">
    <p class="marquee-kicker">Search</p>
    <h1 class="marquee-archive__title"><?php echo $term !== '' ? merch_hub_marquee_esc($term) : 'Search'; ?></h1>
</header>
<form class="ap-search-form" role="search" method="get" action="<?php echo merch_hub_marquee_esc_url($home); ?>">
    <label class="screen-reader-text" for="marquee-results-search">Search for:</label>
    <input type="search" id="marquee-results-search" name="s" value="<?php echo merch_hub_marquee_esc_attr($term); ?>" placeholder="Search episodes" required>
    <button type="submit">Search</button>
</form>
<?php
$marqueeShowHero = false;
$marqueeShowNewsletter = true;
require __DIR__ . '/template-parts/hub.php';
AP_Theme::getFooter();
