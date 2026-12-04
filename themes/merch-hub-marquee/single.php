<?php

/**
 * Episode page. A safe embed fills the stage. Otherwise the picture or a poster.
 *
 * @package Merch_Hub_Marquee
 */

declare(strict_types=1);

AP_Theme::getHeader();

if (function_exists('ap_have_posts') && ap_have_posts()) {
    while (ap_have_posts()) {
        ap_the_post();
        $post = $GLOBALS['ap_post'] ?? null;
        $item = ($post instanceof AP_Post && function_exists('merch_hub_marquee_item_from_post'))
            ? merch_hub_marquee_item_from_post($post, 0)
            : null;
        if (!is_array($item)) {
            continue;
        }
        $title = (string) $item['title'];
        $image = (string) $item['image'];
        $alt = (string) $item['alt'];
        $date = (string) $item['date'];
        $kicker = (string) $item['kicker'];
        $plate = (int) $item['plate'];
        $postId = (int) $item['id'];
        $embed = function_exists('merch_hub_marquee_find_embed')
            ? merch_hub_marquee_find_embed((string) $item['content'])
            : '';
        ?>
        <article class="marquee-episode"<?php echo $postId > 0 ? ' id="post-' . $postId . '"' : ''; ?>>
            <header class="marquee-episode__head">
                <?php if ($kicker !== '') : ?>
                    <p class="marquee-kicker"><?php echo merch_hub_marquee_esc($kicker); ?></p>
                <?php endif; ?>
                <h1 class="marquee-episode__title"><?php echo merch_hub_marquee_esc($title); ?></h1>
                <?php if ($date !== '') : ?>
                    <p class="marquee-episode__date"><time><?php echo merch_hub_marquee_esc($date); ?></time></p>
                <?php endif; ?>
            </header>
            <div class="marquee-stage" id="marquee-stage">
                <span class="marquee-stage__bulbs" aria-hidden="true"></span>
                <?php if ($embed !== '') : ?>
                    <iframe
                        src="<?php echo merch_hub_marquee_esc_url($embed); ?>"
                        title="<?php echo merch_hub_marquee_esc_attr($title !== '' ? $title : 'Episode'); ?>"
                        loading="lazy"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        allowfullscreen
                        referrerpolicy="strict-origin-when-cross-origin"
                    ></iframe>
                <?php elseif ($image !== '') : ?>
                    <span class="marquee-stage__still">
                        <img src="<?php echo merch_hub_marquee_esc_url($image); ?>" alt="<?php echo merch_hub_marquee_esc_attr($alt); ?>">
                    </span>
                <?php else : ?>
                    <span class="marquee-stage__poster marquee-plate marquee-plate--<?php echo $plate; ?>"></span>
                <?php endif; ?>
            </div>
            <div class="marquee-prose">
                <?php merch_hub_marquee_the_content(); ?>
            </div>
        </article>
        <?php
        if (function_exists('merch_hub_marquee_the_newsletter')) {
            merch_hub_marquee_the_newsletter();
        }
        if (function_exists('ap_comments_template')) {
            ap_comments_template();
        }
    }
} else {
    echo '<div class="marquee-empty" role="status"><p>Episode not found.</p></div>';
}

AP_Theme::getFooter();
