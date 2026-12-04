<?php

/**
 * Theme footer — Forum-First: Townsquare.
 *
 * @package Forum_First_Townsquare
 */

declare(strict_types=1);

$siteName = function_exists('forum_first_townsquare_site_name')
    ? forum_first_townsquare_site_name()
    : 'Forum-First: Townsquare';
$home = function_exists('forum_first_townsquare_home_url') ? forum_first_townsquare_home_url('/') : '/';
$esc = static function (string $text): string {
    return function_exists('forum_first_townsquare_esc')
        ? forum_first_townsquare_esc($text)
        : htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$escUrl = static function (string $url): string {
    return function_exists('forum_first_townsquare_esc_url')
        ? forum_first_townsquare_esc_url($url)
        : htmlspecialchars($url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$feedRss = function_exists('ap_get_feed_link') ? ap_get_feed_link('rss2') : '';

?>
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
                'fallback_cb' => static function (): string {
                    return '';
                },
            ]);
        }
        ?>
        <p class="townsquare-colophon">
            <a href="<?php echo $escUrl($home); ?>"><?php echo $esc($siteName); ?></a>
            · &copy; <?php echo date('Y'); ?>
            · Powered by <a href="<?php echo $escUrl('https://agorapress.extrovertednerd.com'); ?>">AgoraPress</a>
            <?php if ($feedRss !== '') : ?>
                · <a href="<?php echo $escUrl($feedRss); ?>">RSS</a>
            <?php endif; ?>
        </p>
    </div>
</footer>
<?php
if (function_exists('ap_footer')) {
    ap_footer();
}
?>
</body>
</html>
