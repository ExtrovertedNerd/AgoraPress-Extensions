<?php

/**
 * Front page. The posts index is the docs home. A static page is an article.
 *
 * @package Knowledge_Base_Codex
 */

declare(strict_types=1);

AP_Theme::getHeader();

$q = isset($GLOBALS['ap_query']) && $GLOBALS['ap_query'] instanceof AP_Query
    ? $GLOBALS['ap_query']
    : null;
$static = $q instanceof AP_Query && !empty($q->is_page) && empty($q->is_home);

if ($static && function_exists('ap_have_posts') && ap_have_posts()) {
    while (ap_have_posts()) {
        ap_the_post();
        $post = $GLOBALS['ap_post'] ?? null;
        $postId = $post instanceof AP_Post ? (int) $post->ID : 0;
        ?>
        <article class="codex-article"<?php echo $postId > 0 ? ' id="post-' . $postId . '"' : ''; ?>>
            <h1 class="codex-article__title"><?php knowledge_base_codex_the_title(); ?></h1>
            <div class="codex-prose">
                <?php knowledge_base_codex_the_content(); ?>
            </div>
        </article>
        <?php
        if (function_exists('knowledge_base_codex_the_pager')) {
            knowledge_base_codex_the_pager($postId > 0 ? $postId : null);
        }
    }
} else {
    require __DIR__ . '/template-parts/docs-index.php';
}

AP_Theme::getFooter();
