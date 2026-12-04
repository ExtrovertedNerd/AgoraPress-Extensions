<?php

/**
 * Creator hub: episode stage, social links, featured cards, newsletter.
 *
 * Flags (all optional):
 * - $marqueeShowHero defaults to true
 * - $marqueeShowNewsletter defaults to true
 * - $marqueeItems replaces the main loop and skips pagination
 * - $marqueeHeroTag is h1 or h2
 *
 * @package Merch_Hub_Marquee
 */

declare(strict_types=1);

$showHero = !isset($marqueeShowHero) || (bool) $marqueeShowHero;
$showNewsletter = !isset($marqueeShowNewsletter) || (bool) $marqueeShowNewsletter;
$heroTag = (isset($marqueeHeroTag) && $marqueeHeroTag === 'h2') ? 'h2' : 'h1';
$fromLoop = true;

if (isset($marqueeItems) && is_array($marqueeItems)) {
    $items = array_values($marqueeItems);
    $fromLoop = false;
} else {
    $items = function_exists('merch_hub_marquee_collect_items')
        ? merch_hub_marquee_collect_items()
        : [];
}

$cards = $showHero ? array_slice($items, 1) : $items;
$hero = ($showHero && function_exists('merch_hub_marquee_hero'))
    ? merch_hub_marquee_hero($items)
    : null;

?>
<div class="marquee-hub">
<?php if (is_array($hero)) : ?>
    <section class="marquee-hero" id="marquee-hero">
        <div class="marquee-hero__copy">
            <?php if ($hero['kicker'] !== '') : ?>
                <p class="marquee-kicker marquee-hero__kicker"><?php echo merch_hub_marquee_esc($hero['kicker']); ?></p>
            <?php endif; ?>
            <<?php echo $heroTag; ?> class="marquee-hero__title"><?php echo merch_hub_marquee_esc($hero['title']); ?></<?php echo $heroTag; ?>>
            <?php if ($hero['dek'] !== '') : ?>
                <p class="marquee-hero__dek"><?php echo merch_hub_marquee_esc($hero['dek']); ?></p>
            <?php endif; ?>
            <?php if ($hero['date'] !== '') : ?>
                <p class="marquee-hero__date"><time><?php echo merch_hub_marquee_esc($hero['date']); ?></time></p>
            <?php endif; ?>
            <?php if ($hero['button_url'] !== '' && $hero['button_label'] !== '') : ?>
                <p class="marquee-hero__cta">
                    <a class="marquee-button" href="<?php echo merch_hub_marquee_esc_url($hero['button_url']); ?>"><?php echo merch_hub_marquee_esc($hero['button_label']); ?></a>
                </p>
            <?php endif; ?>
        </div>
        <div class="marquee-stage" id="marquee-stage">
            <span class="marquee-stage__bulbs" aria-hidden="true"></span>
            <?php if ($hero['embed_url'] !== '') : ?>
                <iframe
                    src="<?php echo merch_hub_marquee_esc_url($hero['embed_url']); ?>"
                    title="<?php echo merch_hub_marquee_esc_attr($hero['title'] !== '' ? $hero['title'] : 'Episode'); ?>"
                    loading="lazy"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    allowfullscreen
                    referrerpolicy="strict-origin-when-cross-origin"
                ></iframe>
            <?php elseif ($hero['button_url'] !== '') : ?>
                <a class="marquee-stage__poster" href="<?php echo merch_hub_marquee_esc_url($hero['button_url']); ?>">
                    <span class="marquee-stage__play" aria-hidden="true"></span>
                    <span class="screen-reader-text"><?php echo merch_hub_marquee_esc($hero['button_label'] !== '' ? $hero['button_label'] : 'Play'); ?></span>
                </a>
            <?php else : ?>
                <span class="marquee-stage__poster">
                    <span class="marquee-stage__play" aria-hidden="true"></span>
                </span>
            <?php endif; ?>
        </div>
    </section>
    <?php
    if (function_exists('merch_hub_marquee_the_social')) {
        merch_hub_marquee_the_social();
    }
    ?>
<?php endif; ?>

    <section class="marquee-drops" id="marquee-drops" aria-labelledby="marquee-drops-title">
        <header class="marquee-drops__head">
            <h2 id="marquee-drops-title">Featured</h2>
        </header>
        <?php if ($cards === []) : ?>
            <p class="marquee-empty">Episodes and drops will line up here.</p>
        <?php else : ?>
            <div class="marquee-drops__grid">
                <?php
                $marqueeDisplay = 0;
                foreach ($cards as $marqueeCard) {
                    if (!is_array($marqueeCard)) {
                        continue;
                    }
                    $marqueeCard['index'] = $marqueeDisplay;
                    $marqueeDisplay++;
                    require __DIR__ . '/card.php';
                }
                ?>
            </div>
        <?php endif; ?>
    </section>

<?php
if ($fromLoop && function_exists('merch_hub_marquee_the_posts_pagination')) {
    merch_hub_marquee_the_posts_pagination();
}
if ($showNewsletter && function_exists('merch_hub_marquee_the_newsletter')) {
    merch_hub_marquee_the_newsletter();
}
?>
</div>
