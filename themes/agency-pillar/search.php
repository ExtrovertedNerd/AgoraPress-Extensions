<?php

/**
 * Search results.
 *
 * @package Agency_Pillar
 */

declare(strict_types=1);

AP_Theme::getHeader();

$q = isset($GLOBALS['ap_query']) && $GLOBALS['ap_query'] instanceof AP_Query
    ? $GLOBALS['ap_query']
    : null;
$term = $q instanceof AP_Query ? (string) $q->get('s', '') : '';
$home = function_exists('agency_pillar_home_url') ? agency_pillar_home_url('/') : '/';

echo '<h1 class="ap-archive-title">Search'
    . ($term !== '' ? ': ' . agency_pillar_esc($term) : '')
    . '</h1>';
?>
<form class="ap-search-form" role="search" method="get" action="<?php echo agency_pillar_esc_url($home); ?>">
    <label class="screen-reader-text" for="pillar-search-field">Search for:</label>
    <input type="search" id="pillar-search-field" name="s" value="<?php echo agency_pillar_esc_attr($term); ?>" placeholder="Search…" required>
    <button type="submit">Search</button>
</form>
<?php
if (function_exists('ap_have_posts') && ap_have_posts()) {
    while (ap_have_posts()) {
        ap_the_post();
        require __DIR__ . '/template-parts/content-excerpt.php';
    }
    if (function_exists('agency_pillar_the_posts_pagination')) {
        agency_pillar_the_posts_pagination();
    }
} else {
    echo '<div class="ap-empty" role="status"><p>No results found.</p></div>';
}

AP_Theme::getFooter();
