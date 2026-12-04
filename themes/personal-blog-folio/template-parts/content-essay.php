<?php

/**
 * One essay in the index or an archive.
 *
 * Expects $folioVariant: feature or item.
 *
 * @package Personal_Blog_Folio
 */

declare(strict_types=1);

$folioVariant = isset($folioVariant) && $folioVariant === 'feature' ? 'feature' : 'item';
$permalink = function_exists('personal_blog_folio_the_permalink') ? personal_blog_folio_the_permalink() : '';
$words = $folioVariant === 'feature' ? 42 : 22;
$excerpt = function_exists('personal_blog_folio_excerpt') ? personal_blog_folio_excerpt($words) : '';
$author = function_exists('ap_get_the_author') ? ap_get_the_author() : '';
$date = function_exists('personal_blog_folio_post_date') ? personal_blog_folio_post_date() : '';
$reading = function_exists('personal_blog_folio_reading_time') ? personal_blog_folio_reading_time() : '';
$heading = $folioVariant === 'feature' ? 'h1' : 'h2';
$esc = static function (string $text): string {
    return function_exists('personal_blog_folio_esc')
        ? personal_blog_folio_esc($text)
        : htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$escUrl = static function (string $url): string {
    return function_exists('personal_blog_folio_esc_url')
        ? personal_blog_folio_esc_url($url)
        : htmlspecialchars($url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};

?>
<article class="folio-essay folio-essay--<?php echo $esc($folioVariant); ?>">
    <?php if ($folioVariant === 'feature') : ?>
        <p class="folio-kicker">Latest</p>
    <?php endif; ?>
    <<?php echo $heading; ?> class="folio-essay__title">
        <?php if ($permalink !== '') : ?>
            <a href="<?php echo $escUrl($permalink); ?>"><?php personal_blog_folio_the_title(); ?></a>
        <?php else : ?>
            <?php personal_blog_folio_the_title(); ?>
        <?php endif; ?>
    </<?php echo $heading; ?>>
    <?php if ($date !== '' || $author !== '' || $reading !== '') : ?>
        <p class="folio-essay__meta">
            <?php if ($date !== '') : ?>
                <time><?php echo $esc($date); ?></time>
            <?php endif; ?>
            <?php if ($author !== '') : ?>
                <span><?php echo $esc($author); ?></span>
            <?php endif; ?>
            <?php if ($reading !== '') : ?>
                <span><?php echo $esc($reading); ?></span>
            <?php endif; ?>
        </p>
    <?php endif; ?>
    <?php if ($excerpt !== '') : ?>
        <p class="folio-essay__dek"><?php echo $esc($excerpt); ?></p>
    <?php endif; ?>
    <?php if ($permalink !== '' && $folioVariant === 'feature') : ?>
        <a class="folio-essay__more" href="<?php echo $escUrl($permalink); ?>">
            Read the essay<span class="screen-reader-text">: <?php personal_blog_folio_the_title(); ?></span>
        </a>
    <?php endif; ?>
</article>
