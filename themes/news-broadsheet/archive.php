<?php

/**
 * Section, tag, author, and date archives.
 *
 * @package News_Broadsheet
 */

declare(strict_types=1);

AP_Theme::getHeader();

$heading = function_exists('news_broadsheet_archive_heading')
    ? news_broadsheet_archive_heading()
    : ['kicker' => 'Archive', 'title' => 'Archive'];

?>
<header class="sheet-section__head">
    <p class="sheet-kicker"><?php echo news_broadsheet_esc((string) $heading['kicker']); ?></p>
    <h1><?php echo news_broadsheet_esc((string) $heading['title']); ?></h1>
</header>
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
    echo '<div class="ap-empty" role="status"><p>No stories in this section.</p></div>';
}

AP_Theme::getFooter();
