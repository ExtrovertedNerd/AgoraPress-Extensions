<?php

/**
 * Theme footer — Knowledge Base: Codex.
 *
 * @package Knowledge_Base_Codex
 */

declare(strict_types=1);

$siteName = function_exists('knowledge_base_codex_site_name')
    ? knowledge_base_codex_site_name()
    : 'Knowledge Base: Codex';
$home = function_exists('knowledge_base_codex_home_url') ? knowledge_base_codex_home_url('/') : '/';
$esc = static function (string $text): string {
    return function_exists('knowledge_base_codex_esc')
        ? knowledge_base_codex_esc($text)
        : htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$escUrl = static function (string $url): string {
    return function_exists('knowledge_base_codex_esc_url')
        ? knowledge_base_codex_esc_url($url)
        : htmlspecialchars($url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$feedRss = function_exists('ap_get_feed_link') ? ap_get_feed_link('rss2') : '';

?>
</main>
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
?>
</div><!-- .codex-column -->
</div><!-- .codex-shell -->
<footer class="site-footer" role="contentinfo">
    <div class="site-footer__inner">
        <?php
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
        <p class="codex-colophon">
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
