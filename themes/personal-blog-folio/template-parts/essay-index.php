<?php

/**
 * Essay index: optional intro, featured essay, then a clean list.
 *
 * @package Personal_Blog_Folio
 */

declare(strict_types=1);

$q = isset($GLOBALS['ap_query']) && $GLOBALS['ap_query'] instanceof AP_Query
    ? $GLOBALS['ap_query']
    : null;
$isFront = $q instanceof AP_Query && (!empty($q->is_front_page) || !empty($q->is_home));
$paged = $q instanceof AP_Query ? max(1, (int) $q->get('paged', 1)) : 1;
$showIntro = $isFront && $paged < 2;
$intro = $showIntro && function_exists('personal_blog_folio_intro')
    ? personal_blog_folio_intro()
    : ['kicker' => '', 'dek' => ''];

if ($showIntro && (($intro['kicker'] ?? '') !== '' || ($intro['dek'] ?? '') !== '')) : ?>
<header class="folio-intro" id="folio-intro">
    <?php if (($intro['kicker'] ?? '') !== '') : ?>
        <p class="folio-kicker"><?php echo personal_blog_folio_esc((string) $intro['kicker']); ?></p>
    <?php endif; ?>
    <?php if (($intro['dek'] ?? '') !== '') : ?>
        <p class="folio-intro__dek"><?php echo personal_blog_folio_esc((string) $intro['dek']); ?></p>
    <?php endif; ?>
</header>
<?php endif; ?>

<div class="folio-archive" id="folio-index">
<?php
if (function_exists('ap_have_posts') && ap_have_posts()) {
    $feature = $paged < 2 && $isFront;
    while (ap_have_posts()) {
        ap_the_post();
        $folioVariant = $feature ? 'feature' : 'item';
        $feature = false;
        require __DIR__ . '/content-essay.php';
    }
    if (function_exists('personal_blog_folio_the_posts_pagination')) {
        personal_blog_folio_the_posts_pagination();
    }
} else {
    ?>
    <article class="folio-essay folio-essay--empty">
        <p class="folio-kicker">Latest</p>
        <h1 class="folio-essay__title">The folio is open.</h1>
        <p class="folio-essay__dek">Publish an essay and it leads this page. Written for authors, essayists, devs, and newsletters.</p>
    </article>
    <?php
}
?>
</div>
<?php
require __DIR__ . '/subscribe.php';
