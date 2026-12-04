<?php

/**
 * Project page. The frame is full-bleed and opens in the lightbox.
 *
 * @package Visual_Showcase_Aperture
 */

declare(strict_types=1);

AP_Theme::getHeader();

if (function_exists('ap_have_posts') && ap_have_posts()) {
    while (ap_have_posts()) {
        ap_the_post();
        $post = $GLOBALS['ap_post'] ?? null;
        $project = ($post instanceof AP_Post && function_exists('visual_showcase_aperture_project_from_post'))
            ? visual_showcase_aperture_project_from_post($post, 0)
            : null;
        if (!is_array($project)) {
            continue;
        }
        $title = (string) $project['title'];
        $image = (string) $project['image'];
        $alt = (string) $project['alt'];
        $date = (string) $project['date'];
        $plate = (int) $project['plate'];
        $categories = $project['categories'];
        $postId = (int) $project['id'];
        ?>
        <article class="aperture-project"<?php echo $postId > 0 ? ' id="post-' . $postId . '"' : ''; ?>>
            <figure class="aperture-hero aperture-hero--project">
                <span class="aperture-hero__media aperture-plate aperture-plate--<?php echo $plate; ?>">
                    <?php if ($image !== '') : ?>
                        <img src="<?php echo visual_showcase_aperture_esc_url($image); ?>" alt="<?php echo visual_showcase_aperture_esc_attr($alt); ?>">
                    <?php endif; ?>
                </span>
                <?php if ($image !== '') : ?>
                    <a class="aperture-hero__zoom" href="<?php echo visual_showcase_aperture_esc_url($image); ?>" data-aperture-lightbox data-aperture-caption="<?php echo visual_showcase_aperture_esc_attr($title); ?>" data-aperture-alt="<?php echo visual_showcase_aperture_esc_attr($alt); ?>">
                        View frame
                    </a>
                <?php endif; ?>
                <figcaption class="aperture-hero__copy">
                    <?php if ($categories !== [] && is_array($categories[0])) : ?>
                        <span class="aperture-kicker"><?php echo visual_showcase_aperture_esc((string) $categories[0]['name']); ?></span>
                    <?php endif; ?>
                    <h1 class="aperture-hero__title"><?php echo visual_showcase_aperture_esc($title); ?></h1>
                    <?php if ($date !== '') : ?>
                        <span class="aperture-hero__dek"><time><?php echo visual_showcase_aperture_esc($date); ?></time></span>
                    <?php endif; ?>
                </figcaption>
            </figure>
            <div class="aperture-project__body">
                <?php if (count($categories) > 1) : ?>
                    <p class="aperture-project__cats">
                        <?php foreach ($categories as $category) : ?>
                            <span><?php echo visual_showcase_aperture_esc((string) $category['name']); ?></span>
                        <?php endforeach; ?>
                    </p>
                <?php endif; ?>
                <div class="aperture-prose">
                    <?php visual_showcase_aperture_the_content(); ?>
                </div>
            </div>
        </article>
        <?php
        if (function_exists('ap_comments_template')) {
            ap_comments_template();
        }
    }
} else {
    echo '<div class="aperture-empty" role="status"><p>Project not found.</p></div>';
}

AP_Theme::getFooter();
