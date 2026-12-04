<?php

/**
 * Clean archive for sections, tags, authors, and dates.
 *
 * @package Personal_Blog_Folio
 */

declare(strict_types=1);

AP_Theme::getHeader();

$heading = function_exists('personal_blog_folio_archive_heading')
    ? personal_blog_folio_archive_heading()
    : ['kicker' => 'Archive', 'title' => 'Archive'];

?>
<header class="folio-intro" id="folio-archive-head">
    <p class="folio-kicker"><?php echo personal_blog_folio_esc((string) $heading['kicker']); ?></p>
    <h1 class="folio-archive__title"><?php echo personal_blog_folio_esc((string) $heading['title']); ?></h1>
</header>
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
    echo '<div class="folio-empty" role="status"><p>No essays in this archive.</p></div>';
}
?>
</div>
<?php
require __DIR__ . '/template-parts/subscribe.php';
AP_Theme::getFooter();
