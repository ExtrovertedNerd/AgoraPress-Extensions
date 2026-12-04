<?php

/**
 * Filterable project grid with a full-bleed lead frame.
 *
 * Optional $apertureProjects (list of project arrays) skips the loop.
 * Optional $apertureShowIntro forces the intro line.
 * Optional $apertureHeroTag is h1 or h2.
 *
 * @package Visual_Showcase_Aperture
 */

declare(strict_types=1);

$q = isset($GLOBALS['ap_query']) && $GLOBALS['ap_query'] instanceof AP_Query
    ? $GLOBALS['ap_query']
    : null;
$isFront = $q instanceof AP_Query && (!empty($q->is_front_page) || !empty($q->is_home));
$paged = $q instanceof AP_Query ? max(1, (int) $q->get('paged', 1)) : 1;
$showIntro = array_key_exists('apertureShowIntro', get_defined_vars())
    ? (bool) $apertureShowIntro
    : ($isFront && $paged < 2);
$heroTag = (isset($apertureHeroTag) && $apertureHeroTag === 'h2') ? 'h2' : 'h1';
$projects = (isset($apertureProjects) && is_array($apertureProjects))
    ? $apertureProjects
    : (function_exists('visual_showcase_aperture_collect_projects')
        ? visual_showcase_aperture_collect_projects()
        : []);
$filters = function_exists('visual_showcase_aperture_filter_terms')
    ? visual_showcase_aperture_filter_terms($projects)
    : [];
$intro = $showIntro && function_exists('visual_showcase_aperture_intro')
    ? visual_showcase_aperture_intro()
    : ['kicker' => '', 'dek' => ''];
$useHero = $paged < 2 && $projects !== [];
$hero = $useHero ? $projects[0] : null;
$tiles = $useHero ? array_slice($projects, 1) : $projects;

if ($showIntro && (($intro['kicker'] ?? '') !== '' || ($intro['dek'] ?? '') !== '')) : ?>
<header class="aperture-intro" id="aperture-intro">
    <?php if (($intro['kicker'] ?? '') !== '') : ?>
        <p class="aperture-kicker"><?php echo visual_showcase_aperture_esc((string) $intro['kicker']); ?></p>
    <?php endif; ?>
    <?php if (($intro['dek'] ?? '') !== '') : ?>
        <p class="aperture-intro__dek"><?php echo visual_showcase_aperture_esc((string) $intro['dek']); ?></p>
    <?php endif; ?>
</header>
<?php endif; ?>

<?php if ($projects === []) : ?>
<div class="aperture-empty" id="aperture-index">
    <p class="aperture-kicker">Aperture</p>
    <h1 class="aperture-empty__title">The gallery is open.</h1>
    <p>Publish a project and it fills this frame. For photographers, artists, designers, and indie devs showing screenshots.</p>
</div>
<?php else : ?>
<?php if ($filters !== []) : ?>
<div class="aperture-filters" id="aperture-filters" role="toolbar" aria-label="Filter projects">
    <button type="button" data-aperture-filter="all" aria-pressed="true">All</button>
    <?php foreach ($filters as $filter) : ?>
        <button type="button" data-aperture-filter="<?php echo visual_showcase_aperture_esc_attr((string) $filter['slug']); ?>" aria-pressed="false">
            <?php echo visual_showcase_aperture_esc((string) $filter['name']); ?>
        </button>
    <?php endforeach; ?>
</div>
<?php endif; ?>
<div id="aperture-index">
<?php
if (is_array($hero)) {
    $apertureProject = $hero;
    $apertureHeroTag = $heroTag;
    require __DIR__ . '/hero.php';
}
?>
<div class="aperture-grid" id="aperture-grid">
<?php foreach ($tiles as $tile) : ?>
    <?php
    $apertureProject = $tile;
    require __DIR__ . '/tile.php';
    ?>
<?php endforeach; ?>
</div>
<?php
if (!isset($apertureProjects) && function_exists('visual_showcase_aperture_the_posts_pagination')) {
    visual_showcase_aperture_the_posts_pagination();
}
?>
</div>
<?php endif; ?>
