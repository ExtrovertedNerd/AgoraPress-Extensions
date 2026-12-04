<?php

/**
 * Theme footer — Visual Showcase: Aperture.
 *
 * @package Visual_Showcase_Aperture
 */

declare(strict_types=1);

$siteName = function_exists('visual_showcase_aperture_site_name')
    ? visual_showcase_aperture_site_name()
    : 'Visual Showcase: Aperture';
$home = function_exists('visual_showcase_aperture_home_url') ? visual_showcase_aperture_home_url('/') : '/';
$esc = static function (string $text): string {
    return function_exists('visual_showcase_aperture_esc')
        ? visual_showcase_aperture_esc($text)
        : htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$escUrl = static function (string $url): string {
    return function_exists('visual_showcase_aperture_esc_url')
        ? visual_showcase_aperture_esc_url($url)
        : htmlspecialchars($url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$feedRss = function_exists('ap_get_feed_link') ? ap_get_feed_link('rss2') : '';

?>
</div><!-- .content-area -->
</div><!-- .site-content -->
</main>
<footer class="site-footer" role="contentinfo">
    <div class="site-footer__inner">
        <?php
        if (function_exists('ap_is_active_sidebar') && ap_is_active_sidebar('footer-1')) :
            ?>
            <div class="widget-area widget-area--footer" role="complementary" aria-label="Footer widgets">
                <?php
                if (function_exists('ap_dynamic_sidebar')) {
                    ap_dynamic_sidebar('footer-1');
                } elseif (class_exists('AP_Widgets', false)) {
                    AP_Widgets::dynamicSidebar('footer-1');
                }
                ?>
            </div>
            <?php
        endif;

        if (function_exists('ap_nav_menu')) {
            ap_nav_menu([
                'theme_location' => 'footer',
                'container' => 'nav',
                'container_class' => 'ap-nav ap-nav--footer',
                'menu_class' => 'ap-menu ap-menu--footer',
                'echo' => true,
                'fallback_cb' => static function (array $args, $db = null): string {
                    if (class_exists('AP_Nav_Menu', false)) {
                        return AP_Nav_Menu::fallbackFooter($args, $db instanceof AP_DB ? $db : null);
                    }

                    return '';
                },
            ]);
        }
        ?>
        <p class="aperture-colophon">
            <a href="<?php echo $escUrl($home); ?>"><?php echo $esc($siteName); ?></a>
            · &copy; <?php echo date('Y'); ?>
            · Powered by <a href="<?php echo $escUrl('https://agorapress.extrovertednerd.com'); ?>">AgoraPress</a>
            <?php if ($feedRss !== '') : ?>
                · <a href="<?php echo $escUrl($feedRss); ?>">RSS</a>
            <?php endif; ?>
        </p>
    </div>
</footer>
<dialog class="aperture-lightbox" id="aperture-lightbox" data-aperture-lightbox-dialog aria-label="Image">
    <form method="dialog">
        <button type="submit" class="aperture-lightbox__close">Close</button>
    </form>
    <figure class="aperture-lightbox__figure">
        <img alt="" data-aperture-lightbox-img>
        <figcaption data-aperture-lightbox-caption></figcaption>
    </figure>
</dialog>
<?php
if (function_exists('ap_footer')) {
    ap_footer();
}
?>
</body>
</html>
