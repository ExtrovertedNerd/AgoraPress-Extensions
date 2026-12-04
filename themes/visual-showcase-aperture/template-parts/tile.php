<?php

/**
 * One project in the masonry grid. Expects $apertureProject.
 *
 * @package Visual_Showcase_Aperture
 */

declare(strict_types=1);

if (!isset($apertureProject) || !is_array($apertureProject)) {
    return;
}

$project = $apertureProject;
$title = (string) ($project['title'] ?? '');
$url = (string) ($project['url'] ?? '');
$image = (string) ($project['image'] ?? '');
$alt = (string) ($project['alt'] ?? $title);
$cats = (string) ($project['cats'] ?? '');
$plate = (int) ($project['plate'] ?? 0);
$ratio = (string) ($project['ratio'] ?? 'wide');
if (!in_array($ratio, ['wide', 'tall', 'square', 'portrait'], true)) {
    $ratio = 'wide';
}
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
<a class="aperture-tile aperture-tile--<?php echo $escAttr($ratio); ?>" href="<?php echo $escUrl($url); ?>" data-aperture-piece data-aperture-cats="<?php echo $escAttr($cats); ?>">
    <span class="aperture-tile__media aperture-plate aperture-plate--<?php echo $plate; ?>">
        <?php if ($image !== '') : ?>
            <img src="<?php echo $escUrl($image); ?>" alt="<?php echo $escAttr($alt); ?>">
        <?php else : ?>
            <span class="screen-reader-text"><?php echo $esc($title); ?></span>
        <?php endif; ?>
    </span>
    <span class="aperture-tile__caption">
        <?php if ($kicker !== '') : ?>
            <span class="aperture-kicker"><?php echo $esc($kicker); ?></span>
        <?php endif; ?>
        <span class="aperture-tile__title"><?php echo $esc($title); ?></span>
    </span>
</a>
