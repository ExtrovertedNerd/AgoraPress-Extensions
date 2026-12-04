<?php

/**
 * Series, tags, creators, and dates as featured cards.
 *
 * @package Merch_Hub_Marquee
 */

declare(strict_types=1);

AP_Theme::getHeader();

$heading = function_exists('merch_hub_marquee_archive_heading')
    ? merch_hub_marquee_archive_heading()
    : ['kicker' => 'Archive', 'title' => 'Archive'];

?>
<header class="marquee-archive">
    <p class="marquee-kicker"><?php echo merch_hub_marquee_esc((string) $heading['kicker']); ?></p>
    <h1 class="marquee-archive__title"><?php echo merch_hub_marquee_esc((string) $heading['title']); ?></h1>
</header>
<?php
$marqueeShowHero = false;
$marqueeShowNewsletter = true;
require __DIR__ . '/template-parts/hub.php';
AP_Theme::getFooter();
