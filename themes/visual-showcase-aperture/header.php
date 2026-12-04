<?php

/**
 * Theme header — Visual Showcase: Aperture.
 *
 * @package Visual_Showcase_Aperture
 */

declare(strict_types=1);

$siteName = function_exists('visual_showcase_aperture_site_name')
    ? visual_showcase_aperture_site_name()
    : 'Visual Showcase: Aperture';
$home = function_exists('visual_showcase_aperture_home_url') ? visual_showcase_aperture_home_url('/') : '/';
$apertureBody = function_exists('visual_showcase_aperture_body_class')
    ? visual_showcase_aperture_body_class()
    : 'visual-showcase-aperture-theme visual-showcase-aperture-mode-system';
$bodyClass = function_exists('ap_get_body_class')
    ? implode(' ', ap_get_body_class($apertureBody))
    : $apertureBody;
$colorMode = function_exists('visual_showcase_aperture_get_color_mode')
    ? visual_showcase_aperture_get_color_mode()
    : 'system';
$feedRss = function_exists('ap_get_feed_link') ? ap_get_feed_link('rss2') : '';
$htmlLang = function_exists('ap_get_bloginfo') ? ap_get_bloginfo('language') : 'en';
if ($htmlLang === '') {
    $htmlLang = function_exists('ap_get_html_lang') ? ap_get_html_lang() : 'en';
}
$textDir = function_exists('ap_get_text_direction') ? ap_get_text_direction() : 'ltr';
if ($textDir !== 'rtl') {
    $textDir = 'ltr';
}
$esc = static function (string $text): string {
    return function_exists('visual_showcase_aperture_esc')
        ? visual_showcase_aperture_esc($text)
        : htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$escAttr = static function (string $text): string {
    return function_exists('visual_showcase_aperture_esc_attr')
        ? visual_showcase_aperture_esc_attr($text)
        : htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$escUrl = static function (string $url): string {
    return function_exists('visual_showcase_aperture_esc_url')
        ? visual_showcase_aperture_esc_url($url)
        : htmlspecialchars($url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$boot = function_exists('visual_showcase_aperture_color_mode_boot_script')
    ? visual_showcase_aperture_color_mode_boot_script()
    : '';
$themeColor = $colorMode === 'dark' ? '#0e0e0e' : '#f3f2ef';

?><!DOCTYPE html>
<html lang="<?php echo $escAttr($htmlLang); ?>" dir="<?php echo $escAttr($textDir); ?>" data-theme-pref="<?php echo $escAttr($colorMode); ?>"<?php echo ($colorMode === 'light' || $colorMode === 'dark') ? ' data-theme="' . $escAttr($colorMode) . '"' : ''; ?>>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="<?php echo $escAttr($colorMode === 'system' ? 'light dark' : $colorMode); ?>">
    <meta name="theme-color" content="#0e0e0e" media="(prefers-color-scheme: dark)">
    <meta name="theme-color" content="#f3f2ef" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="<?php echo $escAttr($themeColor); ?>">
    <title><?php echo $esc($siteName); ?></title>
<?php if ($boot !== '') : ?>
    <script><?php echo $boot; ?></script>
<?php endif; ?>
<?php if ($feedRss !== '') : ?>
    <link rel="alternate" type="application/rss+xml" title="<?php echo $escAttr($siteName . ' RSS'); ?>" href="<?php echo $escUrl($feedRss); ?>">
<?php endif; ?>
<?php
if (function_exists('ap_head')) {
    ap_head();
}
?>
</head>
<body class="<?php echo $escAttr($bodyClass); ?>">
<a class="skip-link" href="#main">Skip to content</a>
<header class="aperture-header site-header" role="banner">
    <div class="aperture-header__inner">
        <a class="aperture-brand" href="<?php echo $escUrl($home); ?>" rel="home"><?php echo $esc($siteName); ?></a>
        <div class="aperture-header__tools">
            <button type="button" class="aperture-nav-toggle" data-aperture-nav-toggle aria-expanded="false" aria-controls="aperture-header-panel">
                <span class="aperture-nav-toggle__bars" aria-hidden="true"><span></span><span></span><span></span></span>
                <span class="aperture-nav-toggle__label">Menu</span>
            </button>
            <?php
            if (function_exists('visual_showcase_aperture_the_color_mode_toggle')) {
                visual_showcase_aperture_the_color_mode_toggle();
            }
            ?>
        </div>
        <div class="aperture-header__panel" id="aperture-header-panel">
            <?php
            if (function_exists('ap_nav_menu')) {
                ap_nav_menu([
                    'theme_location' => 'primary',
                    'container' => 'nav',
                    'container_class' => 'ap-nav ap-nav--primary',
                    'container_id' => 'aperture-primary-nav',
                    'menu_class' => 'ap-menu',
                    'echo' => true,
                    'fallback_cb' => static function (array $args, $db = null): string {
                        if (class_exists('AP_Nav_Menu', false)) {
                            return AP_Nav_Menu::fallbackPrimary($args, $db instanceof AP_DB ? $db : null);
                        }

                        return '';
                    },
                ]);
            }
            ?>
            <form class="aperture-search" role="search" method="get" action="<?php echo $escUrl($home); ?>">
                <label class="screen-reader-text" for="aperture-search-field">Search projects</label>
                <input type="search" id="aperture-search-field" name="s" placeholder="Search">
                <button type="submit">Search</button>
            </form>
            <?php
            if (function_exists('visual_showcase_aperture_the_account_indicator')) {
                visual_showcase_aperture_the_account_indicator();
            }
            ?>
        </div>
    </div>
</header>
<main class="site-main" id="main" tabindex="-1" role="main">
<div class="site-content">
<div class="content-area">
