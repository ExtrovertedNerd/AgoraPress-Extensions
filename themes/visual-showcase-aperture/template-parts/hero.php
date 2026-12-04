<?php

/**
 * Full-bleed lead frame. Expects $apertureProject and optional $apertureHeroTag.
 *
 * @package Visual_Showcase_Aperture
 */

declare(strict_types=1);

if (!isset($apertureProject) || !is_array($apertureProject)) {
    return;
}

$project = $apertureProject;
$tag = (isset($apertureHeroTag) && $apertureHeroTag === 'h2') ? 'h2' : 'h1';
$title = (string) ($project['title'] ?? '');
$url = (string) ($project['url'] ?? '');
$image = (string) ($project['image'] ?? '');
$alt = (string) ($project['alt'] ?? $title);
$excerpt = (string) ($project['excerpt'] ?? '');
$date = (string) ($project['date'] ?? '');
$cats = (string) ($project['cats'] ?? '');
$plate = (int) ($project['plate'] ?? 0);
$categories = isset($project['categories']) && is_array($project['categories']) ? $project['categories'] : [];
$kicker = '';
if ($categories !== [] && is_array($categories[0])) {
    $kicker = (string) ($categories[0]['name'] ?? '');
}
$esc = static function (string $text): string {
    return function_exists('visual_showcase_aperture_esc')
        ? visual_showcase_aperture_esc($text)
        : htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$escAttr = static function (string $text): string {
    return function_exists('visual_showcase_aperture_esc_attr')
        ? visual_showcase_aperture_esc_attr($text)
        : htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$escUrl = static function (string $href): string {
    return function_exists('visual_showcase_aperture_esc_url')
        ? visual_showcase_aperture_esc_url($href)
        : htmlspecialchars($href, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};

?>
<article class="aperture-hero" id="aperture-hero" data-aperture-piece data-aperture-cats="<?php echo $escAttr($cats); ?>">
    <?php if ($url !== '') : ?>
        <a class="aperture-hero__link" href="<?php echo $escUrl($url); ?>">
    <?php endif; ?>
    <span class="aperture-hero__media aperture-plate aperture-plate--<?php echo $plate; ?>">
        <?php if ($image !== '') : ?>
            <img src="<?php echo $escUrl($image); ?>" alt="<?php echo $escAttr($alt); ?>">
        <?php endif; ?>
    </span>
    <span class="aperture-hero__copy">
        <?php if ($kicker !== '') : ?>
            <span class="aperture-kicker"><?php echo $esc($kicker); ?></span>
        <?php endif; ?>
        <<?php echo $tag; ?> class="aperture-hero__title"><?php echo $esc($title); ?></<?php echo $tag; ?>>
        <?php if ($date !== '' || $excerpt !== '') : ?>
            <span class="aperture-hero__dek">
                <?php if ($date !== '') : ?>
                    <time><?php echo $esc($date); ?></time>
                <?php endif; ?>
                <?php if ($excerpt !== '') : ?>
                    <span><?php echo $esc($excerpt); ?></span>
                <?php endif; ?>
            </span>
        <?php endif; ?>
    </span>
    <?php if ($url !== '') : ?>
        </a>
    <?php endif; ?>
</article>
