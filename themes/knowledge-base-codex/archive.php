<?php

/**
 * Sections, tags, and authors as an article list.
 *
 * @package Knowledge_Base_Codex
 */

declare(strict_types=1);

AP_Theme::getHeader();

$heading = function_exists('knowledge_base_codex_archive_heading')
    ? knowledge_base_codex_archive_heading()
    : ['kicker' => 'Archive', 'title' => 'Archive'];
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
    <p class="codex-kicker"><?php echo knowledge_base_codex_esc((string) $heading['kicker']); ?></p>
    <h1 class="codex-intro__title"><?php echo knowledge_base_codex_esc((string) $heading['title']); ?></h1>
</header>
<?php if ($items === []) : ?>
    <p class="codex-empty">Articles will be listed here.</p>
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
