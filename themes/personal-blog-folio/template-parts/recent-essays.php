<?php

/**
 * Recent essays under a static front page.
 *
 * @package Personal_Blog_Folio
 */

declare(strict_types=1);

$posts = function_exists('personal_blog_folio_recent_posts')
    ? personal_blog_folio_recent_posts(8)
    : [];
$more = function_exists('personal_blog_folio_posts_page_url')
    ? personal_blog_folio_posts_page_url()
    : '';

?>
<section class="folio-archive" id="folio-index" aria-labelledby="folio-recent-title">
    <header class="folio-intro">
        <p class="folio-kicker">Essays</p>
        <h2 id="folio-recent-title">Recent writing</h2>
    </header>
    <?php if ($posts === []) : ?>
        <article class="folio-essay folio-essay--empty">
            <h3 class="folio-essay__title">No essays published yet.</h3>
        </article>
    <?php else : ?>
        <?php foreach ($posts as $index => $post) : ?>
            <?php
            if (!$post instanceof AP_Post) {
                continue;
            }
            $GLOBALS['ap_post'] = $post;
            $folioVariant = $index === 0 ? 'feature' : 'item';
            require __DIR__ . '/content-essay.php';
            ?>
        <?php endforeach; ?>
    <?php endif; ?>
    <?php if ($more !== '') : ?>
        <p class="folio-archive__more"><a href="<?php echo personal_blog_folio_esc_url($more); ?>">All essays</a></p>
    <?php endif; ?>
</section>
