<?php

/**
 * One featured drop.
 *
 * Expects $marqueeCard from the hub.
 *
 * @package Merch_Hub_Marquee
 */

declare(strict_types=1);

if (!isset($marqueeCard) || !is_array($marqueeCard)) {
    return;
}

$title = trim((string) ($marqueeCard['title'] ?? ''));
$url = trim((string) ($marqueeCard['url'] ?? ''));
$excerpt = trim((string) ($marqueeCard['excerpt'] ?? ''));
$date = trim((string) ($marqueeCard['date'] ?? ''));
$image = trim((string) ($marqueeCard['image'] ?? ''));
$alt = trim((string) ($marqueeCard['alt'] ?? ''));
$kicker = trim((string) ($marqueeCard['kicker'] ?? 'Featured'));
$plate = (int) ($marqueeCard['plate'] ?? 0);
$index = (int) ($marqueeCard['index'] ?? 0);
$number = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
$postId = (int) ($marqueeCard['id'] ?? 0);

?>
<article class="marquee-card"<?php echo $postId > 0 ? ' id="drop-' . $postId . '"' : ''; ?>>
    <a class="marquee-card__link" href="<?php echo merch_hub_marquee_esc_url($url !== '' ? $url : '#'); ?>">
        <span class="marquee-card__media marquee-plate marquee-plate--<?php echo $plate; ?>">
            <span class="marquee-card__index" aria-hidden="true"><?php echo merch_hub_marquee_esc($number); ?></span>
            <?php if ($image !== '') : ?>
                <img src="<?php echo merch_hub_marquee_esc_url($image); ?>" alt="<?php echo merch_hub_marquee_esc_attr($alt); ?>" loading="lazy">
            <?php endif; ?>
        </span>
        <span class="marquee-card__body">
            <?php if ($kicker !== '') : ?>
                <span class="marquee-card__kicker"><?php echo merch_hub_marquee_esc($kicker); ?></span>
            <?php endif; ?>
            <span class="marquee-card__title"><?php echo merch_hub_marquee_esc($title); ?></span>
            <?php if ($date !== '') : ?>
                <time class="marquee-card__date"><?php echo merch_hub_marquee_esc($date); ?></time>
            <?php endif; ?>
            <?php if ($excerpt !== '') : ?>
                <span class="marquee-card__excerpt"><?php echo merch_hub_marquee_esc($excerpt); ?></span>
            <?php endif; ?>
        </span>
    </a>
</article>
