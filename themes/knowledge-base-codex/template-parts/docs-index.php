<?php

/**
 * Docs home: intro, then the current loop or the top of the contents tree.
 *
 * @package Knowledge_Base_Codex
 */

declare(strict_types=1);

$items = [];
if (function_exists('ap_have_posts') && ap_have_posts()) {
    while (ap_have_posts()) {
        ap_the_post();
        $post = $GLOBALS['ap_post'] ?? null;
        if ($post instanceof AP_Post && function_exists('knowledge_base_codex_item_from_post')) {
            $items[] = knowledge_base_codex_item_from_post($post);
        }
    }
}

if ($items === [] && function_exists('knowledge_base_codex_catalog')) {
    foreach (knowledge_base_codex_catalog()['tree'] as $node) {
        if (!is_array($node)) {
            continue;
        }
        $children = is_array($node['children'] ?? null) ? $node['children'] : [];
        if ((int) ($node['id'] ?? 0) > 0 && trim((string) ($node['url'] ?? '')) !== '') {
            $items[] = $node;
            continue;
        }
        foreach ($children as $child) {
            if (!is_array($child) || (int) ($child['id'] ?? 0) < 1) {
                continue;
            }
            $items[] = $child;
        }
    }
}

$intro = function_exists('knowledge_base_codex_intro')
    ? knowledge_base_codex_intro()
    : ['kicker' => 'Knowledge Base', 'title' => 'The codex is open.', 'dek' => ''];
if ($items !== [] && function_exists('knowledge_base_codex_site_name')) {
    $intro['title'] = knowledge_base_codex_site_name();
}
$heading = $items === [] ? 'Contents' : 'Articles';

?>
<header class="codex-intro" id="codex-intro">
    <?php if ($intro['kicker'] !== '') : ?>
        <p class="codex-kicker"><?php echo knowledge_base_codex_esc($intro['kicker']); ?></p>
    <?php endif; ?>
    <h1 class="codex-intro__title"><?php echo knowledge_base_codex_esc($intro['title']); ?></h1>
    <?php if ($intro['dek'] !== '') : ?>
        <p class="codex-dek"><?php echo knowledge_base_codex_esc($intro['dek']); ?></p>
    <?php endif; ?>
</header>
<section class="codex-contents" id="codex-contents" aria-labelledby="codex-contents-title">
    <h2 id="codex-contents-title"><?php echo knowledge_base_codex_esc($heading); ?></h2>
    <?php if ($items === []) : ?>
        <p class="codex-empty">Articles will be listed here.</p>
    <?php else : ?>
        <ul class="codex-index">
            <?php foreach ($items as $item) : ?>
                <?php
                if (!is_array($item)) {
                    continue;
                }
                $title = trim((string) ($item['title'] ?? ''));
                $url = trim((string) ($item['url'] ?? ''));
                $excerpt = trim((string) ($item['excerpt'] ?? ''));
                if ($title === '' || $url === '') {
                    continue;
                }
                ?>
                <li>
                    <a class="codex-index__link" href="<?php echo knowledge_base_codex_esc_url($url); ?>">
                        <span class="codex-index__title"><?php echo knowledge_base_codex_esc($title); ?></span>
                        <?php if ($excerpt !== '') : ?>
                            <span class="codex-index__excerpt"><?php echo knowledge_base_codex_esc($excerpt); ?></span>
                        <?php endif; ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
