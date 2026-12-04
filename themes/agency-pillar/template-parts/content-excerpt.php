<?php

/**
 * Post card for indexes and archives.
 *
 * @package Agency_Pillar
 */

declare(strict_types=1);

$permalink = function_exists('agency_pillar_the_permalink') ? agency_pillar_the_permalink() : '';
$loopPost = $GLOBALS['ap_post'] ?? null;
$protected = $loopPost instanceof AP_Post && $loopPost->isPasswordProtected();
$excerpt = $protected ? '' : (function_exists('agency_pillar_card_excerpt') ? agency_pillar_card_excerpt() : '');
$escUrl = static function (string $url): string {
    return function_exists('agency_pillar_esc_url')
        ? agency_pillar_esc_url($url)
        : htmlspecialchars($url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$esc = static function (string $text): string {
    return function_exists('agency_pillar_esc')
        ? agency_pillar_esc($text)
        : htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
?>
<article class="ap-entry">
    <h2 class="ap-entry__title">
        <?php if ($permalink !== '') : ?>
            <a href="<?php echo $escUrl($permalink); ?>"><?php agency_pillar_the_title(); ?></a>
        <?php else : ?>
            <?php agency_pillar_the_title(); ?>
        <?php endif; ?>
    </h2>
    <?php
    if (function_exists('agency_pillar_the_entry_meta')) {
        agency_pillar_the_entry_meta();
    }
    ?>
    <?php if ($excerpt !== '') : ?>
        <div class="ap-entry__excerpt"><?php echo $esc($excerpt); ?></div>
        <?php if ($permalink !== '') : ?>
            <a class="ap-entry__more" href="<?php echo $escUrl($permalink); ?>">
                Continue reading<span class="screen-reader-text">: <?php agency_pillar_the_title(); ?></span>
            </a>
        <?php endif; ?>
    <?php elseif (!$protected) : ?>
        <div class="ap-entry__content">
            <?php agency_pillar_the_content(); ?>
        </div>
    <?php endif; ?>
</article>
