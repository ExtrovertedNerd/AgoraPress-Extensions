<?php

/**
 * Article. Code is styled in the prose. Previous and next follow the contents.
 *
 * @package Knowledge_Base_Codex
 */

declare(strict_types=1);

AP_Theme::getHeader();

if (function_exists('ap_have_posts') && ap_have_posts()) {
    while (ap_have_posts()) {
        ap_the_post();
        $post = $GLOBALS['ap_post'] ?? null;
        $postId = $post instanceof AP_Post ? (int) $post->ID : 0;
        $kicker = ($post instanceof AP_Post && function_exists('knowledge_base_codex_primary_category'))
            ? knowledge_base_codex_primary_category($post)
            : '';
        if ($kicker === '') {
            $kicker = 'Article';
        }
        ?>
        <article class="codex-article"<?php echo $postId > 0 ? ' id="post-' . $postId . '"' : ''; ?>>
            <p class="codex-kicker"><?php echo knowledge_base_codex_esc($kicker); ?></p>
            <h1 class="codex-article__title"><?php knowledge_base_codex_the_title(); ?></h1>
            <div class="codex-prose">
                <?php knowledge_base_codex_the_content(); ?>
            </div>
        </article>
        <?php
        if (function_exists('knowledge_base_codex_the_pager')) {
            knowledge_base_codex_the_pager($postId > 0 ? $postId : null);
        }
        if (function_exists('ap_comments_template')) {
            ap_comments_template();
        }
    }
} else {
    echo '<div class="codex-empty" role="status"><p>Article not found.</p></div>';
}

AP_Theme::getFooter();
