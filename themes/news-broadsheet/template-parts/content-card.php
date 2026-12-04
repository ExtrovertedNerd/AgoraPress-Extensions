<?php

/**
 * Story card for indexes, sections, and search.
 *
 * @package News_Broadsheet
 */

declare(strict_types=1);

$permalink = function_exists('news_broadsheet_the_permalink') ? news_broadsheet_the_permalink() : '';
$excerpt = function_exists('news_broadsheet_card_excerpt') ? news_broadsheet_card_excerpt(null, 28) : '';
$kicker = function_exists('news_broadsheet_kicker_html') ? news_broadsheet_kicker_html() : '';
$author = function_exists('ap_get_the_author') ? ap_get_the_author() : '';
$date = function_exists('ap_get_the_date') ? ap_get_the_date('F j, Y') : '';
$esc = static function (string $text): string {
    return function_exists('news_broadsheet_esc')
        ? news_broadsheet_esc($text)
        : htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$escUrl = static function (string $url): string {
    return function_exists('news_broadsheet_esc_url')
        ? news_broadsheet_esc_url($url)
        : htmlspecialchars($url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$escAttr = static function (string $text): string {
    return function_exists('news_broadsheet_esc_attr')
        ? news_broadsheet_esc_attr($text)
        : htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};

?>
<article class="sheet-story sheet-story--card">
    <?php if ($kicker !== '') : ?>
        <p class="sheet-kicker"><?php echo $kicker; ?></p>
    <?php endif; ?>
    <h2 class="sheet-story__title">
        <?php if ($permalink !== '') : ?>
            <a href="<?php echo $escUrl($permalink); ?>"><?php news_broadsheet_the_title(); ?></a>
        <?php else : ?>
            <?php news_broadsheet_the_title(); ?>
        <?php endif; ?>
    </h2>
    <?php if ($author !== '' || $date !== '') : ?>
        <p class="sheet-story__byline">
            <?php if ($author !== '') : ?>
                <span class="sheet-story__author"><?php echo $esc($author); ?></span>
            <?php endif; ?>
            <?php if ($date !== '') : ?>
                <time datetime="<?php echo $escAttr($date); ?>"><?php echo $esc($date); ?></time>
            <?php endif; ?>
        </p>
    <?php endif; ?>
    <?php if ($excerpt !== '') : ?>
        <p class="sheet-story__dek"><?php echo $esc($excerpt); ?></p>
    <?php endif; ?>
    <?php if ($permalink !== '') : ?>
        <a class="sheet-story__more" href="<?php echo $escUrl($permalink); ?>">
            Read<span class="screen-reader-text">: <?php news_broadsheet_the_title(); ?></span>
        </a>
    <?php endif; ?>
</article>
