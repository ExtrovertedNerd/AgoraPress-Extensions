<?php

/**
 * Theme header — Agency: Pillar.
 *
 * @package Agency_Pillar
 */

declare(strict_types=1);

$siteName = function_exists('agency_pillar_site_name') ? agency_pillar_site_name() : 'Agency: Pillar';
$siteDesc = function_exists('agency_pillar_site_description') ? agency_pillar_site_description() : '';
$home = function_exists('agency_pillar_home_url') ? agency_pillar_home_url('/') : '/';
$pillarBody = function_exists('agency_pillar_body_class')
    ? agency_pillar_body_class()
    : 'agency-pillar-theme agency-pillar-mode-system';
$bodyClass = function_exists('ap_get_body_class')
    ? implode(' ', ap_get_body_class($pillarBody))
    : $pillarBody;
$colorMode = function_exists('agency_pillar_get_color_mode')
    ? agency_pillar_get_color_mode()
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
    return function_exists('agency_pillar_esc')
        ? agency_pillar_esc($text)
        : htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$escAttr = static function (string $text): string {
    return function_exists('agency_pillar_esc_attr')
        ? agency_pillar_esc_attr($text)
        : htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$escUrl = static function (string $url): string {
    return function_exists('agency_pillar_esc_url')
        ? agency_pillar_esc_url($url)
        : htmlspecialchars($url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$boot = function_exists('agency_pillar_color_mode_boot_script')
    ? agency_pillar_color_mode_boot_script()
    : '';
$themeColor = $colorMode === 'dark' ? '#12110f' : '#f3f1ea';

?><!DOCTYPE html>
<html lang="<?php echo $escAttr($htmlLang); ?>" dir="<?php echo $escAttr($textDir); ?>" data-theme-pref="<?php echo $escAttr($colorMode); ?>"<?php echo ($colorMode === 'light' || $colorMode === 'dark') ? ' data-theme="' . $escAttr($colorMode) . '"' : ''; ?>>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="<?php echo $escAttr($colorMode === 'system' ? 'light dark' : $colorMode); ?>">
    <meta name="theme-color" content="#12110f" media="(prefers-color-scheme: dark)">
    <meta name="theme-color" content="#f3f1ea" media="(prefers-color-scheme: light)">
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
<header class="pillar-header site-header" role="banner">
    <div class="pillar-header__inner">
        <a class="pillar-brand" href="<?php echo $escUrl($home); ?>" rel="home">
            <?php
            if (function_exists('agency_pillar_the_mark')) {
                agency_pillar_the_mark();
            }
            ?>
            <span class="pillar-brand__text">
                <span class="pillar-brand__name"><?php echo $esc($siteName); ?></span>
                <?php if ($siteDesc !== '') : ?>
                    <span class="pillar-brand__tag"><?php echo $esc($siteDesc); ?></span>
                <?php endif; ?>
            </span>
        </a>
        <div class="pillar-header__tools">
            <button type="button" class="pillar-nav-toggle" data-pillar-nav-toggle aria-expanded="false" aria-controls="pillar-header-panel">
                <span class="pillar-nav-toggle__bars" aria-hidden="true"><span></span><span></span><span></span></span>
                <span class="pillar-nav-toggle__label">Menu</span>
            </button>
            <?php
            if (function_exists('agency_pillar_the_color_mode_toggle')) {
                agency_pillar_the_color_mode_toggle();
            }
            ?>
        </div>
        <div class="pillar-header__panel" id="pillar-header-panel">
            <?php
            if (function_exists('ap_nav_menu')) {
                ap_nav_menu([
                    'theme_location' => 'primary',
                    'container' => 'nav',
                    'container_class' => 'ap-nav ap-nav--primary',
                    'container_id' => 'pillar-primary-nav',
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
            if (function_exists('agency_pillar_the_account_indicator')) {
                agency_pillar_the_account_indicator();
            }
            ?>
        </div>
    </div>
</header>
<main class="site-main" id="main" tabindex="-1" role="main">
<div class="site-content<?php
echo (function_exists('ap_is_active_sidebar') && ap_is_active_sidebar('sidebar-1'))
    ? ' site-content--has-sidebar'
    : '';
?>">
<div class="content-area">
