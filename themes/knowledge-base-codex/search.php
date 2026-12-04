<?php

/**
 * Search results. The shell search field already carries the query.
 *
 * @package Knowledge_Base_Codex
 */

declare(strict_types=1);

AP_Theme::getHeader();

$q = isset($GLOBALS['ap_query']) && $GLOBALS['ap_query'] instanceof AP_Query
    ? $GLOBALS['ap_query']
    : null;
$term = $q instanceof AP_Query ? trim((string) $q->get('s', '')) : '';
$items = [];
if (function_exists('ap_have_posts') && ap_have_posts()) {
    while (ap_have_posts()) {
        ap_the_post();
        $post = $GLOBALS['ap_post'] ?? null;
        if ($post instanceof AP_Post) {
            $items[] = knowledge_base_codex_item_from_post($post);
        }
    }
}

?>
<header class="codex-intro">
    <p class="codex-kicker">Search</p>
    <h1 class="codex-intro__title"><?php echo $term !== '' ? knowledge_base_codex_esc($term) : 'Search'; ?></h1>
</header>
<?php if ($items === []) : ?>
    <p class="codex-empty">No articles matched.</p>
<?php else : ?>
    <ul class="codex-index">
        <?php foreach ($items as $item) : ?>
            <li>
                <a class="codex-index__link" href="<?php echo knowledge_base_codex_esc_url((string) $item['url']); ?>">
                    <span class="codex-index__title"><?php echo knowledge_base_codex_esc((string) $item['title']); ?></span>
                    <?php if ($item['excerpt'] !== '') : ?>
                        <span class="codex-index__excerpt"><?php echo knowledge_base_codex_esc((string) $item['excerpt']); ?></span>
                    <?php endif; ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
<?php
if (function_exists('knowledge_base_codex_the_results_pager')) {
    knowledge_base_codex_the_results_pager();
}
AP_Theme::getFooter();
