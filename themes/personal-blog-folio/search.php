<?php

/**
 * Search results.
 *
 * @package Personal_Blog_Folio
 */

declare(strict_types=1);

AP_Theme::getHeader();

$q = isset($GLOBALS['ap_query']) && $GLOBALS['ap_query'] instanceof AP_Query
    ? $GLOBALS['ap_query']
    : null;
$term = $q instanceof AP_Query ? (string) $q->get('s', '') : '';
$home = function_exists('personal_blog_folio_home_url') ? personal_blog_folio_home_url('/') : '/';

?>
<header class="folio-intro">
    <p class="folio-kicker">Search</p>
    <h1 class="folio-archive__title"><?php echo $term !== '' ? personal_blog_folio_esc($term) : 'Search'; ?></h1>
</header>
<form class="ap-search-form" role="search" method="get" action="<?php echo personal_blog_folio_esc_url($home); ?>">
    <label class="screen-reader-text" for="folio-results-search">Search for:</label>
    <input type="search" id="folio-results-search" name="s" value="<?php echo personal_blog_folio_esc_attr($term); ?>" placeholder="Search essays" required>
    <button type="submit">Search</button>
</form>
<div class="folio-archive" id="folio-index">
<?php
if (function_exists('ap_have_posts') && ap_have_posts()) {
    while (ap_have_posts()) {
        ap_the_post();
        $folioVariant = 'item';
        require __DIR__ . '/template-parts/content-essay.php';
    }
    if (function_exists('personal_blog_folio_the_posts_pagination')) {
        personal_blog_folio_the_posts_pagination();
    }
} else {
    echo '<div class="folio-empty" role="status"><p>No essays matched that search.</p></div>';
}
?>
</div>
<?php
AP_Theme::getFooter();
