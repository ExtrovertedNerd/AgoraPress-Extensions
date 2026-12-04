<?php

/**
 * Series, tags, artists, and dates as the same gallery.
 *
 * @package Visual_Showcase_Aperture
 */

declare(strict_types=1);

AP_Theme::getHeader();

$heading = function_exists('visual_showcase_aperture_archive_heading')
    ? visual_showcase_aperture_archive_heading()
    : ['kicker' => 'Gallery', 'title' => 'Gallery'];

?>
<header class="aperture-intro" id="aperture-archive-head">
    <p class="aperture-kicker"><?php echo visual_showcase_aperture_esc((string) $heading['kicker']); ?></p>
    <h1 class="aperture-archive__title"><?php echo visual_showcase_aperture_esc((string) $heading['title']); ?></h1>
</header>
<?php
$apertureShowIntro = false;
$apertureHeroTag = 'h2';
require __DIR__ . '/template-parts/gallery.php';
AP_Theme::getFooter();
