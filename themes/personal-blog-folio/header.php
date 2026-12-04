<?php

/**
 * Theme header — Personal Blog: Folio.
 *
 * @package Personal_Blog_Folio
 */

declare(strict_types=1);

$siteName = function_exists('personal_blog_folio_site_name') ? personal_blog_folio_site_name() : 'Personal Blog: Folio';
$home = function_exists('personal_blog_folio_home_url') ? personal_blog_folio_home_url('/') : '/';
$folioBody = function_exists('personal_blog_folio_body_class')
    ? personal_blog_folio_body_class()
    : 'personal-blog-folio-theme personal-blog-folio-mode-system';
$bodyClass = function_exists('ap_get_body_class')
    ? implode(' ', ap_get_body_class($folioBody))
    : $folioBody;
$colorMode = function_exists('personal_blog_folio_get_color_mode')
    ? personal_blog_folio_get_color_mode()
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
    return function_exists('personal_blog_folio_esc')
        ? personal_blog_folio_esc($text)
        : htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$escAttr = static function (string $text): string {
    return function_exists('personal_blog_folio_esc_attr')
        ? personal_blog_folio_esc_attr($text)
        : htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$escUrl = static function (string $url): string {
    return function_exists('personal_blog_folio_esc_url')
        ? personal_blog_folio_esc_url($url)
        : htmlspecialchars($url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$boot = function_exists('personal_blog_folio_color_mode_boot_script')
    ? personal_blog_folio_color_mode_boot_script()
    : '';
$themeColor = $colorMode === 'dark' ? '#141516' : '#faf8f5';

?><!DOCTYPE html>
<html lang="<?php echo $escAttr($htmlLang); ?>" dir="<?php echo $escAttr($textDir); ?>" data-theme-pref="<?php echo $escAttr($colorMode); ?>"<?php echo ($colorMode === 'light' || $colorMode === 'dark') ? ' data-theme="' . $escAttr($colorMode) . '"' : ''; ?>>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="<?php echo $escAttr($colorMode === 'system' ? 'light dark' : $colorMode); ?>">
    <meta name="theme-color" content="#141516" media="(prefers-color-scheme: dark)">
    <meta name="theme-color" content="#faf8f5" media="(prefers-color-scheme: light)">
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
<header class="folio-header site-header" role="banner">
    <div class="folio-header__inner">
        <a class="folio-brand" href="<?php echo $escUrl($home); ?>" rel="home"><?php echo $esc($siteName); ?></a>
        <div class="folio-header__tools">
            <button type="button" class="folio-nav-toggle" data-folio-nav-toggle aria-expanded="false" aria-controls="folio-header-panel">
                <span class="folio-nav-toggle__bars" aria-hidden="true"><span></span><span></span><span></span></span>
                <span class="folio-nav-toggle__label">Menu</span>
            </button>
            <?php
            if (function_exists('personal_blog_folio_the_color_mode_toggle')) {
                personal_blog_folio_the_color_mode_toggle();
            }
            ?>
        </div>
        <div class="folio-header__panel" id="folio-header-panel">
            <?php
            if (function_exists('ap_nav_menu')) {
                ap_nav_menu([
                    'theme_location' => 'primary',
                    'container' => 'nav',
                    'container_class' => 'ap-nav ap-nav--primary',
                    'container_id' => 'folio-primary-nav',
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
            <form class="folio-search" role="search" method="get" action="<?php echo $escUrl($home); ?>">
                <label class="screen-reader-text" for="folio-search-field">Search essays</label>
                <input type="search" id="folio-search-field" name="s" placeholder="Search">
                <button type="submit">Search</button>
            </form>
            <?php
            if (function_exists('personal_blog_folio_the_account_indicator')) {
                personal_blog_folio_the_account_indicator();
            }
            ?>
        </div>
    </div>
</header>
<main class="site-main" id="main" tabindex="-1" role="main">
<div class="site-content">
<div class="content-area">
