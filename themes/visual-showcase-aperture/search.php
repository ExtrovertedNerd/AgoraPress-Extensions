<?php

/**
 * Search results as project tiles.
 *
 * @package Visual_Showcase_Aperture
 */

declare(strict_types=1);

AP_Theme::getHeader();

$q = isset($GLOBALS['ap_query']) && $GLOBALS['ap_query'] instanceof AP_Query
    ? $GLOBALS['ap_query']
    : null;
$term = $q instanceof AP_Query ? (string) $q->get('s', '') : '';
$home = function_exists('visual_showcase_aperture_home_url') ? visual_showcase_aperture_home_url('/') : '/';

?>
<header class="aperture-intro">
    <p class="aperture-kicker">Search</p>
    <h1 class="aperture-archive__title"><?php echo $term !== '' ? visual_showcase_aperture_esc($term) : 'Search'; ?></h1>
</header>
<form class="ap-search-form" role="search" method="get" action="<?php echo visual_showcase_aperture_esc_url($home); ?>">
    <label class="screen-reader-text" for="aperture-results-search">Search for:</label>
    <input type="search" id="aperture-results-search" name="s" value="<?php echo visual_showcase_aperture_esc_attr($term); ?>" placeholder="Search projects" required>
    <button type="submit">Search</button>
</form>
<?php
$apertureShowIntro = false;
$apertureHeroTag = 'h2';
require __DIR__ . '/template-parts/gallery.php';
AP_Theme::getFooter();
