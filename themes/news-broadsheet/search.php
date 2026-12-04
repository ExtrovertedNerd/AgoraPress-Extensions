<?php

/**
 * Search results.
 *
 * @package News_Broadsheet
 */

declare(strict_types=1);

AP_Theme::getHeader();

$q = isset($GLOBALS['ap_query']) && $GLOBALS['ap_query'] instanceof AP_Query
    ? $GLOBALS['ap_query']
    : null;
$term = $q instanceof AP_Query ? (string) $q->get('s', '') : '';
$home = function_exists('news_broadsheet_home_url') ? news_broadsheet_home_url('/') : '/';

?>
<header class="sheet-section__head">
    <p class="sheet-kicker">Search</p>
    <h1><?php echo $term !== '' ? news_broadsheet_esc($term) : 'Search'; ?></h1>
</header>
<form class="ap-search-form" role="search" method="get" action="<?php echo news_broadsheet_esc_url($home); ?>">
    <label class="screen-reader-text" for="sheet-results-search">Search for:</label>
    <input type="search" id="sheet-results-search" name="s" value="<?php echo news_broadsheet_esc_attr($term); ?>" placeholder="Search the edition" required>
    <button type="submit">Search</button>
</form>
<?php
if (function_exists('ap_have_posts') && ap_have_posts()) {
    echo '<div class="sheet-grid">';
    while (ap_have_posts()) {
        ap_the_post();
        require __DIR__ . '/template-parts/content-card.php';
    }
    echo '</div>';
    if (function_exists('news_broadsheet_the_posts_pagination')) {
        news_broadsheet_the_posts_pagination();
    }
} else {
    echo '<div class="ap-empty" role="status"><p>No stories matched that search.</p></div>';
}

AP_Theme::getFooter();
